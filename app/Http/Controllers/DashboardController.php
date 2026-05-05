<?php

namespace App\Http\Controllers;

use App\Models\ActivityLog;
use App\Models\Driver;

class DashboardController extends Controller
{
    public function index()
    {
        $totalDrivers     = Driver::count();
        $activeDrivers    = Driver::where('status', 'active')->count();
        $expiredDrivers   = Driver::where('status', 'expired')->count();
        $suspendedDrivers = Driver::where('status', 'suspended')->count();

        $activityLogs = ActivityLog::with('user')
                                   ->latest()
                                   ->take(10)
                                   ->get();

        return view('dashboard', compact(
            'totalDrivers',
            'activeDrivers',
            'expiredDrivers',
            'suspendedDrivers',
            'activityLogs'
        ));
    }
}