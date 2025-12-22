<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\BillingRun;
use App\Models\Organization;
use Illuminate\Http\Request;


use App\Services\BillingService;

class BillingRunController extends Controller
{
    protected $billingService;

    public function __construct(BillingService $billingService)
    {
        $this->billingService = $billingService;
    }

    public function index(Request $request)
    {
        $query = BillingRun::with('organization')->withCount('bills');

        if ($request->has('organization_id') && $request->organization_id != '') {
            $query->where('organization_id', $request->organization_id);
        }

        $billingRuns = $query->latest()->paginate(10)->withQueryString();
        $organizations = Organization::orderBy('name')->get();

        return view('admin.billing.runs.index', compact('billingRuns', 'organizations'));
    }

    public function create()
    {
        // This method might be obsolete if we use modal, but keeping for now or redirecting
        return redirect()->route('admin.billing-runs.index');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'organization_id' => 'required|exists:organizations,id',
            'start_date' => 'required|date',
            'end_date' => 'required|date|after_or_equal:start_date',
        ]);

        $billingRun = BillingRun::create([
            'organization_id' => $validated['organization_id'],
            'start_date' => $validated['start_date'],
            'end_date' => $validated['end_date'],
            'status' => 'processing',
        ]);

        // Trigger Service
        try {
            $this->billingService->generate($billingRun);
             return redirect()->route('admin.billing-runs.show', $billingRun)
                ->with('success', 'Billing Run generated successfully.');
        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'Billing Run failed: ' . $e->getMessage());
        }
    }

    public function show(BillingRun $billingRun)
    {
        $billingRun->load('organization', 'bills.account');
        return view('admin.billing.runs.show', compact('billingRun'));
    }
}
