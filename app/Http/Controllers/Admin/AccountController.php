<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Account;
use App\Models\Organization;
use Illuminate\Http\Request;

class AccountController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        if ($request->ajax()) {
            $query = Account::with(['organization', 'locations']);

            if ($request->has('organization_id') && $request->organization_id != '') {
                $query->where('organization_id', $request->organization_id);
            }

            if ($request->has('type') && $request->type != '') {
                $query->where('type', $request->type);
            }

            if ($request->has('status') && $request->status != '') {
                $query->where('status', $request->status);
            }

            return \Yajra\DataTables\Facades\DataTables::of($query)
                ->addIndexColumn()
                ->editColumn('name', function ($row) {
                    return $row->name;
                })
                ->editColumn('organization_id', function ($row) {
                    return $row->organization->name ?? '-';
                })
                ->editColumn('type', function ($row) {
                    return ucfirst($row->type);
                })
                ->editColumn('status', function ($row) {
                    return $row->status == 'active' 
                        ? '<span class="badge bg-success">Active</span>' 
                        : '<span class="badge bg-secondary">'.ucfirst($row->status).'</span>';
                })
                ->addColumn('locations', function ($row) {
                    $badges = '';
                    foreach($row->locations->take(2) as $loc) {
                        $badges .= '<span class="badge bg-info text-dark me-1">'.$loc->name.'</span>';
                    }
                    if($row->locations->count() > 2) {
                        $badges .= '<span class="badge bg-secondary">+'.$row->locations->count() - 2 .'</span>';
                    }
                    return $badges ?: '<span class="text-muted small">None</span>';
                })
                ->addColumn('action', function ($row) {
                    $btn = '<button data-id="'.$row->id.'" class="btn btn-sm btn-primary edit-btn" title="Edit"><i class="bi bi-pencil"></i></button>';
                    $btn .= ' <button data-id="'.$row->id.'" class="btn btn-sm btn-danger delete-btn" title="Delete"><i class="bi bi-trash"></i></button>';
                    return $btn;
                })
                ->rawColumns(['status', 'locations', 'action'])
                ->make(true);
        }

        $organizations = Organization::orderBy('name')->get();
        // Load locations for the modal dropdown (potentially all locations, or filtered later via JS if needed)
        // For simplicity, we might load all or let the JS fetch locations based on selected organization?
        // Let's pass empty/all for now or better, use AJAX to fetch locations for filtering if needed. 
        // But for "Add Account", we need locations. We can fetch via existing AJAX endpoints.
        
        return view('admin.accounts.index', compact('organizations'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'organization_id' => 'required|exists:organizations,id',
            'name' => 'required|array',
            'name.*' => 'required|string|max:255',
            'type' => 'required|in:individual,company',
            'status' => 'required|in:active,inactive,suspended',
            'locations' => 'nullable|array',
            'locations.*' => 'exists:locations,id',
        ]);

        $account = Account::create(\Illuminate\Support\Arr::except($validated, ['locations']));

        if (!empty($validated['locations'])) {
            $account->locations()->attach($validated['locations']);
        }

        return response()->json(['success' => 'Account created successfully.', 'data' => $account]);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Account $account)
    {
        $account->load('locations');
        $data = $account->toArray();
        $data['name'] = $account->getTranslations('name');
        return response()->json($data);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Account $account)
    {
        $validated = $request->validate([
            'organization_id' => 'required|exists:organizations,id',
            'name' => 'required|array',
            'name.*' => 'required|string|max:255',
            'type' => 'required|in:individual,company',
            'status' => 'required|in:active,inactive,suspended',
            'locations' => 'nullable|array',
            'locations.*' => 'exists:locations,id',
        ]);

        $account->update(\Illuminate\Support\Arr::except($validated, ['locations']));
        
        if (isset($validated['locations'])) {
             $account->locations()->sync($validated['locations']);
        } else {
            $account->locations()->detach();
        }

    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Account $account)
    {
        $account->delete();

        return response()->json(['success' => 'Account deleted successfully.']);
    }
}
