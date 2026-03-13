<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\ShortUrl;
use Illuminate\Support\Str;

class ShortUrlController extends Controller
{
    public function index()
    {
        $user = auth()->user();

        // SUPERADMIN
        if($user->role == 'superadmin')
        {
            // cannot see ALL urls → show nothing or limited logic
           $urls = ShortUrl::
                    latest()
                    ->get();

        }

        // ADMIN
        elseif($user->role == 'admin')
        {
            // can see urls  created in their company
            $urls = ShortUrl::where('company_id','=',$user->company_id)
                    ->latest()
                    ->get();
        }

        // MEMBER
        else
        {
            // can see urls  created by themselves
            $urls = ShortUrl::where('user_id','=',$user->id)
                    ->latest()
                    ->get();
        }

        return view('shorturls.index', compact('urls'));
    }



    // CREATE FORM
    public function create()
    {
        if(auth()->user()->role == 'superadmin'){
            abort(403);
        }

        return view('shorturls.create');
    }


     // STORE
    public function store(Request $request)
    {
        $user = auth()->user();

        if($user->role == 'superadmin'){
            abort(403);
        }

        $request->validate([
            'original_url' => 'required|url'
        ]);

        ShortUrl::create([
            'original_url' => $request->original_url,
            'code' => Str::random(6),
            'company_id' => $user->company_id,
            'user_id' => $user->id
        ]);

        return redirect()
            ->route('shorturls.index')
            ->with('success','Short URL Created');
    }


public function redirect($code)
{
    $user = auth()->user();

    if($user->role == 'superadmin'){
        abort(403);
    }

    $url = ShortUrl::where('code',$code)
            ->where('company_id',$user->company_id)
            ->firstOrFail();

    // analytics save later

    return redirect()->away($url->original_url);
}



}