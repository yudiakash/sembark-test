<?php

namespace App\Http\Controllers\Member;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        $data = [
            'title' => 'Member Dashboard',
            'myProfile' => auth()->user()
        ];

        return view('member.dashboard', $data);
    }
}