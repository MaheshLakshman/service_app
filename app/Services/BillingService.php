<?php

namespace App\Services;

use App\Models\BillingRun;
use App\Models\Bill;
use App\Models\Charge;
use App\Models\Subscription;
use App\Models\Usage;
use App\Models\Tax;
use App\Models\Discount;
use App\Models\Adjustment;
use App\Models\ServiceRule;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

class BillingService
{
    public function generate(BillingRun $billingRun)
    {
        DB::beginTransaction();
        try {
            $startDate = Carbon::parse($billingRun->start_date);
            $endDate = Carbon::parse($billingRun->end_date);
            $organizationId = $billingRun->organization_id;

            // 1. Find Accounts with Active Subscriptions in this organization covering the period
            $subscriptions = Subscription::whereHas('account', function($q) use ($organizationId) {
                    $q->where('organization_id', $organizationId);
                })
                ->where('status', 'active')
                ->where(function($q) use ($startDate, $endDate) {
                    $q->where('start_date', '<=', $endDate)
                      ->where(function($qq) use ($startDate) {
                          $qq->whereNull('end_date')
                             ->orWhere('end_date', '>=', $startDate);
                      });
                })
                ->with(['account', 'plan.service', 'plan.unit'])
                ->get();

            // Group by Account
            $accountSubscriptions = $subscriptions->groupBy('account_id');

            foreach ($accountSubscriptions as $accountId => $subs) {
                $this->createBillForAccount($billingRun, $accountId, $subs, $startDate, $endDate);
            }
            
            // Also check for Usages that might not have active subscription at that moment but have unbilled usage (Hybrid/Pay-as-you-go)
            // For simplicity, we assume usage must be linked to a known account.
            // ... (Skipping complex usage-only logic for now, focusing on Subscription driven billing as per common patterns)

            $billingRun->update(['status' => 'completed']);
            DB::commit();
        } catch (\Exception $e) {
            DB::rollBack();
            $billingRun->update(['status' => 'failed']); // Add failed status enum needed
            throw $e;
        }
    }

    protected function createBillForAccount($billingRun, $accountId, $subscriptions, $startDate, $endDate)
    {
        $bill = Bill::create([
            'billing_run_id' => $billingRun->id,
            'account_id' => $accountId,
            'subtotal' => 0,
            'discount_total' => 0,
            'tax_total' => 0,
            'grand_total' => 0,
            'status' => 'unpaid'
        ]);

        $subtotal = 0;
        $discountTotal = 0;
        $taxTotal = 0;

        foreach ($subscriptions as $sub) {
            $plan = $sub->plan;
            $service = $plan->service;

            // A. Calculate Subscription Cost (Flat Fee)
            // Check for Service Rules (Holidays/Absence/Blackouts)
            $blockedDays = $this->calculateBlockedDays($sub, $startDate, $endDate);
            
            // Calculate Billable Days
            // Overlap of (Sub Start -> Sub End) AND (Bill Start -> Bill End)
            $effectiveStart = $sub->start_date > $startDate ? Carbon::parse($sub->start_date) : $startDate;
            $effectiveEnd = ($sub->end_date && $sub->end_date < $endDate) ? Carbon::parse($sub->end_date) : $endDate;
            
            $totalDays = $effectiveStart->diffInDays($effectiveEnd) + 1;
            $billableDays = max(0, $totalDays - $blockedDays);

            $subscriptionAmount = 0;
            if ($plan->billing_cycle == 'month') {
                // simple proration: rate / 30 * billableDays
                // For accurate billing, should use actual days in month
                $subscriptionAmount = ($plan->rate / 30) * $billableDays;
            } else {
                // assume flat rate for period if not monthly logic specified roughly
                $subscriptionAmount = $plan->rate; 
            }
            
            if ($subscriptionAmount > 0) {
                $this->createCharge($bill, "Subscription: {$plan->name} ({$billableDays} days)", 1, $plan->unit_id, $subscriptionAmount, 'service', $plan->service_id);
                $subtotal += $subscriptionAmount;
            }

            // B. Usage Based Cost
            $usages = Usage::with('unit')->where('account_id', $accountId)
                ->where('service_id', $service->id)
                ->whereBetween('usage_start', [$startDate, $endDate])
                ->get();
            
            foreach ($usages as $usage) {
                // Pricing for usage: Look at Plan (tiered/flat per unit)
                // Simplified: Plan rate * quantity
                $usageCost = $usage->quantity * $plan->rate; 
                $this->createCharge($bill, "Usage: {$service->name} ({$usage->quantity} {$usage->unit->code})", $usage->quantity, $usage->unit_id, $usageCost / max(1, $usage->quantity), 'usage', $usage->id);
                $subtotal += $usageCost;
            }
        }

        // C. Adjustments (Account Level)
        $adjustments = Adjustment::where('account_id', $accountId)
            ->whereBetween('created_at', [$startDate, $endDate])
            ->get();
        
        foreach ($adjustments as $adj) {
            // Negative adjustment = Credit (Discount), Positive = Charge
            // Storing as charge but with type adjustment
            // We need a dummy unit for adjustment
            $unitId = 1; // Fallback to ID 1 or fetch default
            $this->createCharge($bill, "Adjustment: {$adj->reason}", 1, $unitId, $adj->amount, 'adjustment', $adj->id);
            $subtotal += $adj->amount;
        }

        // D. Discounts (Global / Bill Scope)
        // Find applicable discounts
        $discounts = Discount::where('scope', 'bill')
             ->where('valid_from', '<=', $endDate)
             ->where('valid_to', '>=', $startDate)
             ->get();

        foreach ($discounts as $discount) {
            $discAmount = 0;
            if ($discount->type == 'flat') {
                $discAmount = $discount->value;
            } else {
                $discAmount = ($subtotal * $discount->value) / 100;
            }
            $discountTotal += $discAmount;
            // Create negative charge for visual representation
            $this->createCharge($bill, "Discount: Rule #{$discount->id}", 1, 1, -$discAmount, 'discount', $discount->id);
        }

        // E. Taxes
        // Simple Tax Logic: Sum of all applicable tax rates on the (Subtotal - Discount)
        $taxableAmount = max(0, $subtotal - $discountTotal);
        
        // Global Taxes (applies_to = bill)
        $taxes = Tax::where('applies_to', 'bill')->get();
        foreach ($taxes as $tax) {
            $taxAmount = ($taxableAmount * $tax->rate) / 100;
            $taxTotal += $taxAmount;
            $this->createCharge($bill, "Tax: {$tax->name} ({$tax->rate}%)", 1, 1, $taxAmount, 'tax', $tax->id);
        }

        // Finalize Bill
        $bill->update([
            'subtotal' => $subtotal,
            'discount_total' => $discountTotal,
            'tax_total' => $taxTotal,
            'grand_total' => $subtotal - $discountTotal + $taxTotal
        ]);
    }

    protected function createCharge($bill, $desc, $qty, $unitId, $amount, $sourceType, $sourceId)
    {
        Charge::create([
            'bill_id' => $bill->id,
            'description' => $desc,
            'quantity' => $qty,
            'unit_id' => $unitId,
            'rate' => $amount / max(1, $qty), // imputed rate
            'amount' => $amount,
            'source_type' => $sourceType,
            'source_id' => $sourceId
        ]);
    }

    protected function calculateBlockedDays($subscription, $start, $end)
    {
        // Fetch Service Rules for Blackouts/Holidays
        // Scope: Global or Account specific
        // Type: blackout or skip
        
        $rules = ServiceRule::where('service_id', $subscription->plan->service_id)
            ->where(function($q) use ($subscription) {
                $q->where('scope_type', 'global')
                  ->orWhere(function($qq) use ($subscription) {
                      $qq->where('scope_type', 'account')
                         ->where('scope_id', $subscription->account_id);
                  });
            })
            ->whereIn('rule_type', ['skip', 'blackout'])
            ->whereBetween('rule_date', [$start, $end])
            ->count();

        return $rules;
    }
}
