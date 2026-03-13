<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;

class ShortUrl extends Authenticatable
{

    protected $fillable = [
    'original_url',
    'code',
    'company_id',
    'user_id'
];

public function company()
{
    return $this->belongsTo(Company::class);
}

public function user()
{
    return $this->belongsTo(User::class);
}


public function redirect($code)
{
    $url = ShortUrl::where('code',$code)->first();

    if(!$url){
        abort(404);
    }

    return redirect()->to($url->original_url);
}


}
