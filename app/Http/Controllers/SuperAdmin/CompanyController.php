<?php

namespace App\Http\Controllers\SuperAdmin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Company;

class CompanyController extends Controller
{
    public function index()
    {
        $companies = Company::latest()->get();
        return view('superadmin.companies.index', compact('companies'));
    }

    public function create()
    {
        return view('superadmin.companies.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|unique:companies,name'
        ]);

        Company::create([
            'name' => $request->name
        ]);

        return redirect()
            ->route('superadmin.companies.index')
            ->with('success','Company Created Successfully');
    }

    public function destroy($id)
    {
        Company::findOrFail($id)->delete();
        return back()->with('success','Company Deleted');
    }
}