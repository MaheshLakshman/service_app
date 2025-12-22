<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Charge;
use Illuminate\Http\Request;
use Yajra\DataTables\Facades\DataTables;

class ChargeController extends Controller
{
    public function index(Request $request)
    {
        if ($request->ajax()) {
            return DataTables::of(Charge::with(['bill.account', 'unit']))
                ->addIndexColumn()
                ->editColumn('description', function ($row) {
                    return $row->description;
                })
                ->editColumn('bill_id', function ($row) {
                    return $row->bill_id . (isset($row->bill->account) ? ' ('.$row->bill->account->name.')' : '');
                })
                ->editColumn('amount', function ($row) {
                    return number_format($row->amount, 2);
                })
                 ->editColumn('rate', function ($row) {
                    return number_format($row->rate, 2);
                })
                 ->editColumn('quantity', function ($row) {
                    return number_format($row->quantity, 4) . ' ' . ($row->unit->code ?? '');
                })
                 ->editColumn('source_type', function ($row) {
                    return ucfirst($row->source_type);
                })
                ->make(true);
        }

        return view('admin.charges.index');
    }
}
