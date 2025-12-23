<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Location;
use App\Models\Organization;
use Illuminate\Http\Request;

class LocationController extends Controller
{
    public function index(Request $request)
    {
        if ($request->ajax()) {
            $query = Location::with(['organization', 'parent']);

            if ($request->has('organization_id') && $request->organization_id != '') {
                $query->where('organization_id', $request->organization_id);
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
                ->editColumn('organization_id', function ($row) {
                    return $row->organization->name ?? '-';
                })
                ->addColumn('parent_name', function ($row) {
                    return $row->parent ? $row->parent->name : '-';
                })
                ->editColumn('type', function ($row) {
                    return ucfirst($row->type);
                })
                ->addColumn('action', function ($row) {
                    $btn = '<button data-id="'.$row->id.'" class="btn btn-sm btn-primary edit-btn" title="Edit"><i class="bi bi-pencil"></i></button>';
                    $btn .= ' <button data-id="'.$row->id.'" class="btn btn-sm btn-danger delete-btn" title="Delete"><i class="bi bi-trash"></i></button>';
                    return $btn;
                })
                ->rawColumns(['action'])
                ->make(true);
        }

        $organizations = Organization::orderBy('name')->get();
        return view('admin.locations.index', compact('organizations'));
    }

    public function create()
    {
        // View not used in modal implementation but kept for fallback if needed.
        // Actually, let's keep it minimal or remove logic if we rely purely on AJAX.
        // I will return empty view or just keep it simple.
        return view('admin.locations.create'); 
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'organization_id' => 'required|exists:organizations,id',
            'name' => 'required|array',
            'name.*' => 'required|string|max:255',
            'type' => 'required|string|max:50',
            'parent_id' => 'nullable|exists:locations,id',
        ]);

        $location = Location::create($validated);

        return response()->json(['success' => 'Location created successfully.', 'data' => $location]);
    }

    public function edit(Location $location)
    {
        $data = $location->toArray();
        $data['name'] = $location->getTranslations('name');
        return response()->json($data);
    }

    public function update(Request $request, Location $location)
    {
        $validated = $request->validate([
            'organization_id' => 'required|exists:organizations,id',
            'name' => 'required|array',
            'name.*' => 'required|string|max:255',
            'type' => 'required|string|max:50',
            'parent_id' => 'nullable|exists:locations,id|different:id',
        ]);

        $location->update($validated);

        return response()->json(['success' => 'Location updated successfully.', 'data' => $location]);
    }

    public function destroy(Location $location)
    {
        $location->delete();

        return response()->json(['success' => 'Location deleted successfully.']);
    }

    // Helper to get parents for a specific organization (excluding self if editing)
    public function getParents(Request $request, $organizationId) {
        $query = Location::where('organization_id', $organizationId);
        if($request->has('exclude_id')) {
            $query->where('id', '!=', $request->exclude_id);
        }
        $locations = $query->orderBy('name')->get();

        return response()->json($locations->map(function($loc) {
            return [
                'id' => $loc->id,
                'name' => $loc->name
            ];
        }));
    }
}
