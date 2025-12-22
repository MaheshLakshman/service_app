<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Bill;
use Illuminate\Http\Request;

class BillController extends Controller
{
    public function show(Bill $bill)
    {
        $bill->load(['account', 'billingRun.organization', 'charges.unit']);
        return view('admin.billing.bills.show', compact('bill'));
    }
}
