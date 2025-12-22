<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Tax;
use App\Models\Service;
use Illuminate\Http\Request;
use Yajra\DataTables\Facades\DataTables;

class TaxController extends Controller
{
    public function index(Request $request)
    {
        if ($request->ajax()) {
            $query = Tax::with('service');

            return DataTables::of($query)
                ->addIndexColumn()
                ->editColumn('name', function ($row) {
                    return $row->name;
                })
                ->editColumn('rate', function ($row) {
                    return number_format($row->rate, 2) . '%';
                })
                ->editColumn('applies_to', function ($row) {
                    return ucfirst($row->applies_to);
                })
                ->addColumn('service_name', function ($row) {
                    return $row->service ? $row->service->name : ($row->applies_to == 'bill' ? 'On Total Bill' : '-');
                })
                ->addColumn('created_at', function ($row) {
                    return \Carbon\Carbon::parse($row->created_at)->format('Y-m-d H:i');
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
        return view('admin.taxes.index', compact('services'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|array',
            'name.*' => 'required|string|max:255',
            'rate' => 'required|numeric|min:0|max:100',
            'applies_to' => 'required|in:bill,service',
            'service_id' => 'required_if:applies_to,service|nullable|exists:services,id',
        ]);

        if ($validated['applies_to'] == 'bill') {
            $validated['service_id'] = null;
        }

        $tax = Tax::create($validated);

        return response()->json(['success' => 'Tax details created successfully.', 'data' => $tax]);
    }

    public function edit(Tax $tax)
    {
        $data = $tax->toArray();
        $data['name'] = $tax->getTranslations('name');
        return response()->json($data);
    }

    public function update(Request $request, Tax $tax)
    {
        $validated = $request->validate([
            'name' => 'required|array',
            'name.*' => 'required|string|max:255',
            'rate' => 'required|numeric|min:0|max:100',
            'applies_to' => 'required|in:bill,service',
            'service_id' => 'required_if:applies_to,service|nullable|exists:services,id',
        ]);

        if ($validated['applies_to'] == 'bill') {
            $validated['service_id'] = null;
        }

        $tax->update($validated);

        return response()->json(['success' => 'Tax details updated successfully.', 'data' => $tax]);
    }

    public function destroy(Tax $tax)
    {
        $tax->delete();
        return response()->json(['success' => 'Tax deleted successfully.']);
    }
}
