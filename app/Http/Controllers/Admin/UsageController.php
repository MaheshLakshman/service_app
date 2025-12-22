<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Usage;
use App\Models\Subscription;
use Illuminate\Http\Request;

class UsageController extends Controller
{
    public function index(Request $request)
    {
        if ($request->ajax()) {
            $query = Usage::with(['account', 'service', 'location']);

            if ($request->has('account_id') && $request->account_id != '') {
                $query->where('account_id', $request->account_id);
            }

            return \Yajra\DataTables\Facades\DataTables::of($query)
                ->addIndexColumn()
                ->editColumn('account_id', function ($row) {
                    return $row->account->name ?? '-';
                })
                ->editColumn('service_id', function ($row) {
                    return $row->service->name ?? '-';
                })
                ->addColumn('location_name', function ($row) {
                    return $row->location->name ?? '-';
                })
                ->editColumn('quantity', function ($row) {
                    return '<strong>'.$row->quantity.'</strong> ' . ($row->unit->code ?? '');
                })
                 ->addColumn('period', function ($row) {
                    return \Carbon\Carbon::parse($row->usage_start)->format('M d') . ' - ' . \Carbon\Carbon::parse($row->usage_end)->format('M d, Y');
                })
                ->addColumn('action', function ($row) {
                    // Usage editing might be tricky if tied to billing. For now, allow delete. 
                    // Edit could be allowed if not billed. Assuming always editable for now or just delete/re-add.
                    // Let's allow delete only for safety/simplicity as manual usage often handled that way, or minimal edit.
                    // Returning delete only as per original code structure which seemed to lack specific edit logic or I might have missed it. 
                    // Wait, original had destroy but no edit method shown in provided file content (create, store, index, destroy). 
                    // So I will stick to Delete only for now.
                    $btn = ' <button data-id="'.$row->id.'" class="btn btn-sm btn-danger delete-btn" title="Delete"><i class="bi bi-trash"></i></button>';
                    return $btn;
                })
                ->rawColumns(['quantity', 'action'])
                ->make(true);
        }

        $accounts = \App\Models\Account::orderBy('name')->get();
        // For creation, we need subscriptions. We can pass them or load via AJAX in the modal.
        // Given the potentially large number of subscriptions, AJAX search for subscription (by account) is better.
        // But for simplicity in this prompt, passing all active might be heavy. 
        // Let's pass empty and let the modal handle account selection -> load subscriptions.
        
        return view('admin.usages.index', compact('accounts'));
    }

    public function create()
    {
        return view('admin.usages.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'subscription_id' => 'required|exists:subscriptions,id',
            'period_start' => 'required|date',
            'period_end' => 'required|date|after_or_equal:period_start',
            'quantity' => 'required|numeric|min:0',
        ]);

        $subscription = Subscription::with(['plan.service', 'plan.unit'])->findOrFail($validated['subscription_id']);

        $usage = Usage::create([
            'account_id' => $subscription->account_id,
            'location_id' => $subscription->location_id,
            'service_id' => $subscription->plan->service_id,
            'unit_id' => $subscription->plan->unit_id,
            'quantity' => $validated['quantity'],
            'usage_start' => $validated['period_start'],
            'usage_end' => $validated['period_end'],
            'source' => 'manual',
        ]);

        return response()->json(['success' => 'Usage recorded successfully.', 'data' => $usage]);
    }

    public function destroy(Usage $usage)
    {
        $usage->delete();
        return response()->json(['success' => 'Usage record deleted successfully.']);
    }

    // Helper to get active subscriptions for an account (for the modal)
    public function getAccountSubscriptions(Request $request, $accountId) {
        $subs = Subscription::where('account_id', $accountId)
            ->where('status', 'active')
            ->with(['plan.service', 'location'])
            ->get();
        
        // Transform for frontend
        return response()->json($subs->map(function($sub) {
            return [
                'id' => $sub->id,
                'name' => $sub->plan->service->name . ' - ' . $sub->plan->name . ' (' . $sub->location->name . ')'
            ];
        }));
    }
}
