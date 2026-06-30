<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Services\Admin\DashboardService;

class AdminDashboardController extends Controller
{
    public function index(
        DashboardService $dashboardService
    )
    {
        return view(
            'admin.dashboard',
            $dashboardService
                ->getDashboardData()
        );
    }
}