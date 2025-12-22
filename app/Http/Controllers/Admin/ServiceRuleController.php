<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ServiceRule;
use App\Models\Service;
use App\Models\Account;
use Illuminate\Http\Request;
use Yajra\DataTables\Facades\DataTables;

class ServiceRuleController extends Controller
{
    public function index(Request $request)
    {
        if ($request->ajax()) {
            $query = ServiceRule::with('service')->orderBy('rule_date', 'desc');
            return DataTables::of($query)
                ->addIndexColumn()
                ->editColumn('reason', function ($row) {
                    return $row->reason;
                })
                ->editColumn('service_name', function ($row) {
                    return $row->service->name ?? 'All';
                })
                ->editColumn('rule_type', function ($row) {
                    return ucfirst($row->rule_type); // Skip, Blackout
                })
                ->editColumn('scope_type', function ($row) {
                    return ucfirst($row->scope_type);
                })
                ->editColumn('rule_date', function ($row) {
                    return \Carbon\Carbon::parse($row->rule_date)->format('Y-m-d');
                })
                ->addColumn('action', function ($row) {
                     $btn = ' <button data-id="'.$row->id.'" class="btn btn-sm btn-danger delete-btn" title="Delete"><i class="bi bi-trash"></i></button>';
                    return $btn;
                })
                ->make(true);
        }

        $services = Service::where('is_active', true)->orderBy('name')->get();
        $accounts = Account::orderBy('name')->take(100)->get(); // Limiting for simple dropdown
        return view('admin.service_rules.index', compact('services', 'accounts'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'service_id' => 'required|exists:services,id',
            'scope_type' => 'required|in:global,account',
            'scope_id' => 'nullable|required_if:scope_type,account|integer',
            'rule_type' => 'required|in:skip,blackout,discount,surcharge',
            'rule_date' => 'required|date',
            'reason' => 'required|array',
            'reason.*' => 'required|string|max:255',
        ]);

        ServiceRule::create($validated);

        return response()->json(['success' => 'Service Rule created successfully.']);
    }

    public function destroy(ServiceRule $serviceRule)
    {
        $serviceRule->delete();
        return response()->json(['success' => 'Rule deleted successfully.']);
    }
}
