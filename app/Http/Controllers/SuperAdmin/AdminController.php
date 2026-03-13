<?php
namespace App\Http\Controllers\SuperAdmin;

use App\Http\Controllers\Controller;
use App\Models\Company;
use Illuminate\Http\Request;
use App\Models\User;
use Hash;

class AdminController extends Controller
{
    public function index()
    {
        $admins = User::where('role','admin')->latest()->get();
        return view('superadmin.admins.index', compact('admins'));
    }

    public function create()
    {
         $companies = Company::orderBy('name')->get();
        return view('superadmin.admins.create', compact('companies'));

    }


public function store(Request $request)
{
    $request->validate([
        'name' => 'required',
        'email' => 'required|email|unique:users',
        'password' => 'required|min:6',
        'company_id' => 'required|exists:companies,id'
    ]);

    User::create([
        'name' => $request->name,
        'email' => $request->email,
        'password' => Hash::make($request->password),
        'role' => 'admin',
        'company_id' => $request->company_id
    ]);

    return redirect()
        ->route('admins.index')
        ->with('success','Admin Created Successfully');
}


    public function edit($id)
    {
        $admin = User::findOrFail($id);
        return view('superadmin.admins.edit', compact('admin'));
    }

    public function update(Request $request,$id)
    {
        $admin = User::findOrFail($id);

        $admin->update([
            'name'=>$request->name,
            'email'=>$request->email
        ]);

        return back()->with('success','Updated');
    }

    public function destroy($id)
    {
        User::where('id',$id)->delete();
        return back()->with('success','Deleted');
    }
}