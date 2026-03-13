<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\LoginController;

use App\Http\Controllers\SuperAdmin\DashboardController as SuperAdminDashboard;
use App\Http\Controllers\Admin\DashboardController as AdminDashboard;
use App\Http\Controllers\Member\DashboardController as MemberDashboard;
use App\Http\Controllers\SuperAdmin\CompanyController;
use App\Http\Controllers\ShortUrlController;
use App\Http\Controllers\Admin\MemberController;



/*
|--------------------------------------------------------------------------
| Guest Routes (Login)
|--------------------------------------------------------------------------
*/



Route::get('/s/{code}', [ShortUrlController::class,'redirect'])
    ->name('shorturl.redirect');


Route::middleware('guest')->group(function(){

    Route::get('/login',[LoginController::class,'showLogin'])->name('login');

    Route::post('/login',[LoginController::class,'login'])->name('login.post');

});


/*
|--------------------------------------------------------------------------
| Logout Route
|--------------------------------------------------------------------------
*/

Route::post('/logout',[LoginController::class,'logout'])
    ->middleware('auth')
    ->name('logout');


/*
|--------------------------------------------------------------------------
| SuperAdmin Routes
|--------------------------------------------------------------------------
*/

Route::prefix('superadmin')
    ->name('superadmin.')
    ->middleware(['auth','role:superadmin'])
    ->group(function(){

        Route::get('/dashboard',[SuperAdminDashboard::class,'index'])
            ->name('dashboard');

});


/*
|--------------------------------------------------------------------------
| Admin Routes
|--------------------------------------------------------------------------
*/

Route::prefix('admin')
    ->name('admin.')
    ->middleware(['auth','role:admin'])
    ->group(function(){

        Route::get('/dashboard',[AdminDashboard::class,'index'])
            ->name('dashboard');

});


/*
|--------------------------------------------------------------------------
| Member Routes
|--------------------------------------------------------------------------
*/

Route::prefix('member')
    ->name('member.')
    ->middleware(['auth','role:member'])
    ->group(function(){

        Route::get('/dashboard',[MemberDashboard::class,'index'])
            ->name('dashboard');

});

/*
|--------------------------------------------------------------------------
| Default Redirect
|--------------------------------------------------------------------------
*/

Route::get('/', function () {

    if(auth()->check()){

        if(auth()->user()->role == 'superadmin'){
            return redirect()->route('superadmin.dashboard');
        }

        if(auth()->user()->role == 'admin'){
            return redirect()->route('admin.dashboard');
        }

        return redirect()->route('member.dashboard');
    }
    return redirect()->route('login');

});


// routes/web.php

Route::middleware(['auth','role:superadmin'])
    ->prefix('superadmin')
    ->group(function () {

        Route::resource('admins', App\Http\Controllers\SuperAdmin\AdminController::class);
    });

Route::middleware(['auth','role:admin'])
    ->prefix('admin')
    ->group(function () {

        Route::resource('members', App\Http\Controllers\Admin\MemberController::class);
});


Route::prefix('superadmin')
    ->name('superadmin.')
    ->middleware(['auth','role:superadmin'])
    ->group(function () {

        Route::resource('companies', CompanyController::class);
});



Route::middleware('auth')->group(function () {

    Route::get('/short-urls',
        [ShortUrlController::class,'index']
    )->name('shorturls.index');


        Route::get('short-urls/create',[ShortUrlController::class,'create'])
            ->name('shorturls.create');

        Route::post('short-urls/store',[ShortUrlController::class,'store'])
            ->name('shorturls.store');

});


Route::prefix('admin')
    ->name('admin.')
    ->middleware(['auth','role:admin'])
    ->group(function () {

        Route::resource('members', MemberController::class);
});

