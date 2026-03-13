<?php

namespace App\Http\Controllers\SuperAdmin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        
        $data = [
            'title' => 'SuperAdmin Dashboard',
            'totalUsers' => \App\Models\User::count(),
            'totalAdmins' => \App\Models\User::where('role','admin')->count(),
            'totalMembers' => \App\Models\User::where('role','member')->count(),
        ];

        return view('superadmin.dashboard', $data);
    }
}