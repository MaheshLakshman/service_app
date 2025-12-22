<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Adjustment;
use App\Models\Account;
use Illuminate\Http\Request;
use Yajra\DataTables\Facades\DataTables;

class AdjustmentController extends Controller
{
    public function index(Request $request)
    {
        if ($request->ajax()) {
            $query = Adjustment::with('account');

            if ($request->has('account_id') && $request->account_id != '') {
                $query->where('account_id', $request->account_id);
            }

            return DataTables::of($query)
                ->addIndexColumn()
                ->editColumn('reason', function ($row) {
                    return $row->reason;
                })
                ->editColumn('account_id', function ($row) {
                    return $row->account->name ?? '-';
                })
                ->editColumn('amount', function ($row) {
                    return number_format($row->amount, 2);
                })
                ->addColumn('created_at', function ($row) {
                    return \Carbon\Carbon::parse($row->created_at)->format('Y-m-d H:i');
                })
                ->addColumn('action', function ($row) {
                    // Adjustments typically aren't edited for audit reasons, usually deleted or offset.
                    // But for this CRUD request, we can allow delete.
                     $btn = ' <button data-id="'.$row->id.'" class="btn btn-sm btn-danger delete-btn" title="Delete"><i class="bi bi-trash"></i></button>';
                    return $btn;
                })
                ->make(true);
        }

        $accounts = Account::orderBy('name')->get();
        return view('admin.adjustments.index', compact('accounts'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'account_id' => 'required|exists:accounts,id',
            'amount' => 'required|numeric',
            'reason' => 'required|array',
            'reason.*' => 'required|string|max:255',
        ]);

        $adjustment = Adjustment::create($validated);

        return response()->json(['success' => 'Adjustment recorded successfully.', 'data' => $adjustment]);
    }

    public function destroy(Adjustment $adjustment)
    {
        $adjustment->delete();
        return response()->json(['success' => 'Adjustment deleted successfully.']);
    }
}
