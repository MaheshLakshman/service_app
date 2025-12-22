<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Subscription;
use App\Models\Account;
use App\Models\Location;
use App\Models\Plan;
use Illuminate\Http\Request;

class SubscriptionController extends Controller
{
    public function index(Request $request)
    {
        if ($request->ajax()) {
            $query = Subscription::with(['account', 'location', 'plan.service']);

            if ($request->has('account_id') && $request->account_id != '') {
                $query->where('account_id', $request->account_id);
            }

            if ($request->has('status') && $request->status != '') {
                $query->where('status', $request->status);
            }

            return \Yajra\DataTables\Facades\DataTables::of($query)
                ->addIndexColumn()
                ->addColumn('account_name', function ($row) {
                    return $row->account->name ?? '-';
                })
                 ->addColumn('location_name', function ($row) {
                    return $row->location->name ?? '-';
                })
                 ->addColumn('plan_name', function ($row) {
                    $planName = $row->plan->name ?? '-';
                    $serviceName = $row->plan->service->name ?? '-';
                    return $planName . ' (' . $serviceName . ')';
                })
                ->editColumn('status', function ($row) {
                    return $row->status == 'active' 
                        ? '<span class="badge bg-success">Active</span>' 
                        : ($row->status == 'cancelled' ? '<span class="badge bg-danger">Cancelled</span>' : '<span class="badge bg-warning text-dark">'.ucfirst($row->status).'</span>');
                })
                ->editColumn('start_date', function ($row) {
                    return \Carbon\Carbon::parse($row->start_date)->format('Y-m-d');
                })
                ->addColumn('action', function ($row) {
                    $btn = '<button data-id="'.$row->id.'" class="btn btn-sm btn-primary edit-btn" title="Edit"><i class="bi bi-pencil"></i></button>';
                    $btn .= ' <button data-id="'.$row->id.'" class="btn btn-sm btn-danger delete-btn" title="Delete"><i class="bi bi-trash"></i></button>';
                    return $btn;
                })
                ->rawColumns(['status', 'action'])
                ->make(true);
        }

        $accounts = Account::orderBy('name')->get();
        // Plans for modal
        $plans = Plan::with('service')->orderBy('name')->get();
        return view('admin.subscriptions.index', compact('accounts', 'plans'));
    }

    public function create()
    {
        return view('admin.subscriptions.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'account_id' => 'required|exists:accounts,id',
            'location_id' => 'required|exists:locations,id',
            'plan_id' => 'required|exists:plans,id',
            'start_date' => 'required|date',
            'end_date' => 'nullable|date|after_or_equal:start_date',
            'status' => 'required|in:active,paused,cancelled',
        ]);

        // Verify location belongs to account (Optional but good practice)
        $account = Account::find($validated['account_id']);
        if (!$account->locations()->where('locations.id', $validated['location_id'])->exists()) {
             return response()->json(['errors' => ['location_id' => ['The selected location is not assigned to this account.']]], 422);
        }

        $subscription = Subscription::create($validated);

        return response()->json(['success' => 'Subscription created successfully.', 'data' => $subscription]);
    }

    public function edit(Subscription $subscription)
    {
        $subscription->load(['account', 'location', 'plan']);
        return response()->json($subscription);
    }

    public function update(Request $request, Subscription $subscription)
    {
        $validated = $request->validate([
            'account_id' => 'required|exists:accounts,id',
            'location_id' => 'required|exists:locations,id',
            'plan_id' => 'required|exists:plans,id',
            'start_date' => 'required|date',
            'end_date' => 'nullable|date|after_or_equal:start_date',
            'status' => 'required|in:active,paused,cancelled',
        ]);

         // Verify location belongs to account (Optional but good practice)
        $account = Account::find($validated['account_id']);
         if (!$account->locations()->where('locations.id', $validated['location_id'])->exists()) {
             return response()->json(['errors' => ['location_id' => ['The selected location is not assigned to this account.']]], 422);
        }

        $subscription->update($validated);

        return response()->json(['success' => 'Subscription updated successfully.', 'data' => $subscription]);
    }

    public function destroy(Subscription $subscription)
    {
        $subscription->delete();

        return response()->json(['success' => 'Subscription deleted successfully.']);
    }
}
