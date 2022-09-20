<?php

use App\Http\Controllers\Admin\AgentController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/

Route::get('login', function () {
    return redirect()->route('adminLogin');
})->name('login');


Route::match(['get', 'post'], 'logout', [\App\Http\Controllers\Admin\AdminAuthController::class, 'logout'])->name('logout');

Route::get('/', function () {
    \Artisan::call('cache:clear');
    \Artisan::call('view:clear');
    \Artisan::call('config:clear');
    \Artisan::call('route:clear');
    \Artisan::call('optimize:clear');

    return redirect()->route('adminDashboard');
});
Route::get('form', function () {
    return view('admin.form');
});


Route::group(
    ['prefix' => 'admin'],
    function () {
        Route::get('/', function () {
            return redirect()->route('adminDashboard');
        });

        Route::group(['middleware' => 'guest'], function () {
            Route::match(['get', 'post'], 'login', [\App\Http\Controllers\Admin\AdminAuthController::class, 'login'])->name('adminLogin');
            Route::match(['get', 'post'], 'registration', [\App\Http\Controllers\Admin\AdminAuthController::class, 'registration'])->name('adminRegister');

            Route::get('/forget-password', [\App\Http\Controllers\Admin\AdminAuthController::class, 'forgetPassword'])->name('admin.forgetPassword');
            Route::post('/forget-password', [\App\Http\Controllers\Admin\AdminAuthController::class, 'forgetPasswordAction'])->name('admin.forgetPassword.action');


            Route::get('/reset-password/{token}', [\App\Http\Controllers\Admin\AdminAuthController::class, 'resetPassword'])->name('admin.resetPassword');
            Route::post('/reset-password', [\App\Http\Controllers\Admin\AdminAuthController::class, 'resetPasswordAction'])->name('admin.resetPassword.action');
        });

        Route::group(
            ['middleware' => 'auth'],
            function () {
                Route::get('dashboard', [\App\Http\Controllers\Admin\AdminDashboardController::class, 'index'])->name('adminDashboard');

                Route::resource('agent', AgentController::class);
            }
        );
    }
);
