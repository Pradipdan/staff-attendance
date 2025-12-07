<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\User;
use App\Models\Branch;
use App\Models\StaffAttendance;
use Spatie\Permission\Models\Role;

class DashboardController extends Controller
{
    /**
     * Display dashboard
     */
    public function index()
    {
        $totalUsers = User::count();
        $totalRoles = Role::count();
        $totalBranches = Branch::count();
        $totalStaffAttendance = StaffAttendance::count();
        $activeUsers = User::whereNotNull('email_verified_at')->count();

        return view('content.dashboard.index', compact('totalUsers', 'totalRoles', 'totalBranches', 'totalStaffAttendance', 'activeUsers'));
    }
}
