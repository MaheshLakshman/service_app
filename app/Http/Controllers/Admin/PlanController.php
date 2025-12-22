<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Plan;
use App\Models\Service;
use App\Models\Unit;
use Illuminate\Http\Request;

class PlanController extends Controller
{
    public function index(Request $request)
    {
        if ($request->ajax()) {
            $query = Plan::with(['service.organization', 'unit']);

            if ($request->has('service_id') && $request->service_id != '') {
                $query->where('service_id', $request->service_id);
            }

             if ($request->has('search_term') && $request->search_term != '') {
                $locale = app()->getLocale();
                $query->where('name->' . $locale, 'like', '%' . $request->search_term . '%');
            }

            return \Yajra\DataTables\Facades\DataTables::of($query)
                ->addIndexColumn()
                ->editColumn('name', function ($row) {
                    return $row->name;
                })
                ->addColumn('service_name', function ($row) {
                    return $row->service->name ?? '-';
                })
                ->addColumn('organization_name', function ($row) {
                    return $row->service->organization->name ?? '-';
                })
                ->editColumn('pricing_type', function ($row) {
                    return ucfirst($row->pricing_type);
                })
                ->editColumn('rate', function ($row) {
                    $currency = $row->service->organization->currency ?? '';
                    $unit = $row->unit->code ?? '';
                    return $currency . ' ' . number_format($row->rate, 2) . ' / ' . $unit;
                })
                 ->editColumn('billing_cycle', function ($row) {
                    return ucfirst($row->billing_cycle);
                })
                ->addColumn('action', function ($row) {
                    $btn = '<button data-id="'.$row->id.'" class="btn btn-sm btn-primary edit-btn" title="Edit"><i class="bi bi-pencil"></i></button>';
                    $btn .= ' <button data-id="'.$row->id.'" class="btn btn-sm btn-danger delete-btn" title="Delete"><i class="bi bi-trash"></i></button>';
                    return $btn;
                })
                ->rawColumns(['action'])
                ->make(true);
        }

        $services = Service::where('is_active', true)->orderBy('name')->get();
        $units = Unit::orderBy('code')->get();

        return view('admin.plans.index', compact('services', 'units'));
    }

    public function create()
    {
        return view('admin.plans.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'service_id' => 'required|exists:services,id',
            'name' => 'required|array',
            'name.*' => 'required|string|max:255',
            'pricing_type' => 'required|string|max:50',
            'rate' => 'required|numeric|min:0',
            'unit_id' => 'required|exists:units,id',
            'billing_cycle' => 'required|string|max:50',
            'min_quantity' => 'nullable|integer|min:0',
            'max_quantity' => 'nullable|integer|min:0|gte:min_quantity',
        ]);

        $plan = Plan::create($validated);

        return response()->json(['success' => 'Plan created successfully.', 'data' => $plan]);
    }

    public function edit(Plan $plan)
    {
        $data = $plan->toArray();
        $data['name'] = $plan->getTranslations('name');
        return response()->json($data);
    }

    public function update(Request $request, Plan $plan)
    {
        $validated = $request->validate([
            'service_id' => 'required|exists:services,id',
            'name' => 'required|array',
            'name.*' => 'required|string|max:255',
            'pricing_type' => 'required|string|max:50',
            'rate' => 'required|numeric|min:0',
            'unit_id' => 'required|exists:units,id',
            'billing_cycle' => 'required|string|max:50',
            'min_quantity' => 'nullable|integer|min:0',
            'max_quantity' => 'nullable|integer|min:0|gte:min_quantity',
        ]);

        $plan->update($validated);

        return response()->json(['success' => 'Plan updated successfully.', 'data' => $plan]);
    }

    public function destroy(Plan $plan)
    {
        $plan->delete();

        return response()->json(['success' => 'Plan deleted successfully.']);
    }
}
