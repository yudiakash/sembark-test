<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\User;
use Hash;

class MemberController extends Controller
{
    public function index()
    {
        $members = User::where('role','member')->latest()->get();
        return view('member.index', compact('members'));
    }

    public function create()
    {
        return view('member.create');
    }

    public function store(Request $request)
    {
        $admin = auth()->user();   // logged in admin

        $request->validate([
            'name'=>'required',
            'email'=>'required|email|unique:users',
            'password'=>'required|min:6'
        ]);

        User::create([
            'name'=>$request->name,
            'email'=>$request->email,
            'password'=>Hash::make($request->password),
            'role'=>'member',
            'company_id' => $admin->company_id 
        ]);

        return redirect()->route('admin.members.index')->with('success','Member Created');
    }

    public function destroy($id)
    {
        User::where('id',$id)->delete();
        return back()->with('success','Deleted');
    }
}