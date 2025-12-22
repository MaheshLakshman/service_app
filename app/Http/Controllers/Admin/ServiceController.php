<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Service;
use App\Models\Organization;
use App\Models\Unit;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ServiceController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        if ($request->ajax()) {
            $query = Service::with(['organization', 'defaultUnit']);

            if ($request->has('search_term') && $request->search_term != '') {
                $search = $request->search_term;
                $locale = app()->getLocale();
                $query->where(function ($q) use ($search, $locale) {
                    $q->where('name->'.$locale, 'like', "%{$search}%")
                      ->orWhereHas('organization', function ($subQ) use ($search, $locale) {
                          $subQ->where('name->'.$locale, 'like', "%{$search}%");
                      });
                });
            }

            if ($request->has('organization_id') && $request->organization_id != '') {
                $query->where('organization_id', $request->organization_id);
            }

            if ($request->has('status') && $request->status != '') {
                if ($request->status == 'active') {
                    $query->where('is_active', true);
                } elseif ($request->status == 'inactive') {
                    $query->where('is_active', false);
                }
            }

            return \Yajra\DataTables\Facades\DataTables::of($query)
                ->addIndexColumn()
                ->editColumn('name', function ($row) {
                    return $row->name;
                })
                ->editColumn('organization_id', function ($row) {
                    return $row->organization->name ?? '-';
                })
                ->editColumn('billing_model', function ($row) {
                    return ucfirst($row->billing_model);
                })
                ->editColumn('default_unit_id', function ($row) {
                    return $row->defaultUnit->code ?? '-';
                })
                ->editColumn('is_active', function ($row) {
                    return $row->is_active 
                        ? '<span class="badge bg-success">Active</span>' 
                        : '<span class="badge bg-secondary">Inactive</span>';
                })
                ->addColumn('action', function ($row) {
                    $btn = '<button data-id="'.$row->id.'" class="btn btn-sm btn-primary edit-btn" title="Edit"><i class="bi bi-pencil"></i></button>';
                    $btn .= ' <button data-id="'.$row->id.'" class="btn btn-sm btn-danger delete-btn" title="Delete"><i class="bi bi-trash"></i></button>';
                    return $btn;
                })
                ->rawColumns(['is_active', 'action'])
                ->make(true);
        }

        $organizations = Organization::orderBy('name')->get();
        // Since we need units for the modal, we can pass them here or load via AJAX. 
        // Passing them is easier for now as the list is likely small.
        $units = Unit::orderBy('code')->get();

        return view('admin.services.index', compact('organizations', 'units'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('admin.services.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'organization_id' => 'required|exists:organizations,id',
            'name' => 'required|array',
            'name.*' => 'required|string|max:255',
            'billing_model' => 'required|in:subscription,usage,hybrid',
            'default_unit_id' => 'required|exists:units,id',
            'is_active' => 'required|boolean',
        ]);

        $service = Service::create($validated);

        return response()->json(['success' => 'Service created successfully.', 'data' => $service]);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Service $service)
    {
        $data = $service->toArray();
        $data['name'] = $service->getTranslations('name');
        return response()->json($data);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Service $service)
    {
        $validated = $request->validate([
            'organization_id' => 'required|exists:organizations,id',
            'name' => 'required|array',
            'name.*' => 'required|string|max:255',
            'billing_model' => 'required|in:subscription,usage,hybrid',
            'default_unit_id' => 'required|exists:units,id',
            'is_active' => 'required|boolean',
        ]);

        $service->update($validated);

        return response()->json(['success' => 'Service updated successfully.', 'data' => $service]);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Service $service)
    {
        $service->delete();

        return response()->json(['success' => 'Service deleted successfully.']);
    }
}
