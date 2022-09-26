<?php

use App\Http\Controllers\AboutUsController;
use App\Http\Controllers\Admin\AgentController;
use App\Http\Controllers\HelpCenterController;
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

Route::get('/', function () {
    return redirect()->route('adminDashboard');
});

Route::get('login', function () {
    return redirect()->route('adminLogin');
})->name('login');


Route::match(['get', 'post'], 'logout', [\App\Http\Controllers\Admin\AdminAuthController::class, 'logout'])->name('logout');


Route::get('/clear', function () {
    \Artisan::call('dump-autoload');
    \Artisan::call('cache:clear');
    \Artisan::call('view:clear');
    \Artisan::call('config:clear');
    \Artisan::call('route:clear');
    \Artisan::call('optimize:clear');
    return 'cleared';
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

                Route::get('service-list', [\App\Http\Controllers\Admin\AgentController::class, 'serviceList'])->name('serviceList');
                Route::get('service-detail/{id}', [\App\Http\Controllers\Admin\AgentController::class, 'serviceDetail'])->name('serviceDetail');
                Route::post('update-service/{id}', [\App\Http\Controllers\Admin\AgentController::class, 'updateService'])->name('updateService');

                Route::resource('agent', AgentController::class);
                Route::resource('about-us', AboutUsController::class);
                Route::resource('help-center', HelpCenterController::class);




                Route::match(['post', 'get'], '/change-password', [\App\Http\Controllers\Admin\AdminAuthController::class, 'adminChangePassword'])->name('adminChangePassword');
                // Route::controller(ServiceController::class)->group(function () {
                //     Route::post('service', 'servicePost');
                //     Route::post('view-service-status/{code}', 'viewService');
                // });

            }
        );
    }
);
