<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        $stats = [
            'organizations' => \App\Models\Organization::count(),
            'accounts' => \App\Models\Account::count(),
            'locations' => \App\Models\Location::count(),
            'services' => \App\Models\Service::count(),
            'plans' => \App\Models\Plan::count(),
            'subscriptions' => \App\Models\Subscription::count(),
            'usages' => \App\Models\Usage::count(),
            'units' => \App\Models\Unit::count(),
        ];
        
        return view('admin.dashboard', compact('stats'));
    }
}
