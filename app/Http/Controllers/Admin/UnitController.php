<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Unit;
use Illuminate\Http\Request;

class UnitController extends Controller
{
    public function index(Request $request)
    {
        if ($request->ajax()) {
            $query = Unit::query();

             if ($request->has('search_term') && $request->search_term != '') {
                $locale = app()->getLocale();
                $query->where('code->' . $locale, 'like', '%' . $request->search_term . '%')
                      ->orWhere('category', 'like', '%' . $request->search_term . '%');
            }

            return \Yajra\DataTables\Facades\DataTables::of($query)
                ->addIndexColumn()
                ->editColumn('code', function ($row) {
                    return $row->code;
                })
                ->editColumn('category', function ($row) {
                    return '<span class="badge bg-secondary">'.$row->category.'</span>';
                })
                ->addColumn('action', function ($row) {
                    $btn = '<button data-id="'.$row->id.'" class="btn btn-sm btn-primary edit-btn" title="Edit"><i class="bi bi-pencil"></i></button>';
                    $btn .= ' <button data-id="'.$row->id.'" class="btn btn-sm btn-danger delete-btn" title="Delete"><i class="bi bi-trash"></i></button>';
                    return $btn;
                })
                ->rawColumns(['category', 'action'])
                ->make(true);
        }

        return view('admin.units.index');
    }

    public function create()
    {
        return view('admin.units.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'code' => 'required|array',
            'code.*' => 'required|string|max:50',
            'category' => 'required|string|max:50',
        ]);

        $unit = Unit::create($validated);

        return response()->json(['success' => 'Unit created successfully.', 'data' => $unit]);
    }

    public function edit(Unit $unit)
    {
        $data = $unit->toArray();
        $data['code'] = $unit->getTranslations('code');
        return response()->json($data);
    }

    public function update(Request $request, Unit $unit)
    {
        $validated = $request->validate([
            'code' => 'required|array',
            'code.*' => 'required|string|max:50',
            'category' => 'required|string|max:50',
        ]);

        $unit->update($validated);

        return response()->json(['success' => 'Unit updated successfully.', 'data' => $unit]);
    }

    public function destroy(Unit $unit)
    {
        $unit->delete();

        return response()->json(['success' => 'Unit deleted successfully.']);
    }
}
