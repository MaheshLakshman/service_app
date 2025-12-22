<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Discount;
use Illuminate\Http\Request;
use Yajra\DataTables\Facades\DataTables;

class DiscountController extends Controller
{
    public function index(Request $request)
    {
        if ($request->ajax()) {
            return DataTables::of(Discount::query())
                ->addIndexColumn()
                ->editColumn('type', function ($row) {
                    return ucfirst($row->type);
                })
                ->editColumn('value', function ($row) {
                    return number_format($row->value, 2);
                })
                ->editColumn('scope', function ($row) {
                    return ucfirst($row->scope);
                })
                ->editColumn('valid_from', function ($row) {
                    return \Carbon\Carbon::parse($row->valid_from)->format('Y-m-d');
                })
                ->editColumn('valid_to', function ($row) {
                    return \Carbon\Carbon::parse($row->valid_to)->format('Y-m-d');
                })
                ->addColumn('action', function ($row) {
                    $btn = '<button data-id="'.$row->id.'" class="btn btn-sm btn-primary edit-btn" title="Edit"><i class="bi bi-pencil"></i></button>';
                    $btn .= ' <button data-id="'.$row->id.'" class="btn btn-sm btn-danger delete-btn" title="Delete"><i class="bi bi-trash"></i></button>';
                    return $btn;
                })
                ->rawColumns(['action'])
                ->make(true);
        }

        return view('admin.discounts.index');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'type' => 'required|in:flat,percentage',
            'value' => 'required|numeric|min:0',
            'scope' => 'required|in:bill,service,plan',
            'reference_id' => 'required|integer', // Usually this would be dynamic validation but keeping simple for now
            'valid_from' => 'required|date',
            'valid_to' => 'required|date|after_or_equal:valid_from',
        ]);

        $discount = Discount::create($validated);

        return response()->json(['success' => 'Discount created successfully.', 'data' => $discount]);
    }

    public function edit(Discount $discount)
    {
        return response()->json($discount);
    }

    public function update(Request $request, Discount $discount)
    {
        $validated = $request->validate([
            'type' => 'required|in:flat,percentage',
            'value' => 'required|numeric|min:0',
            'scope' => 'required|in:bill,service,plan',
             'reference_id' => 'required|integer',
            'valid_from' => 'required|date',
            'valid_to' => 'required|date|after_or_equal:valid_from',
        ]);

        $discount->update($validated);

        return response()->json(['success' => 'Discount updated successfully.', 'data' => $discount]);
    }

    public function destroy(Discount $discount)
    {
        $discount->delete();
        return response()->json(['success' => 'Discount deleted successfully.']);
    }
}
