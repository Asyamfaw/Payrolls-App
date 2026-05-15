<?php

use App\Http\Controllers\auth\AuthController;
use App\Http\Controllers\DashboardController;
use Illuminate\Support\Facades\Route;
use App\Http\Middleware\RoleMiddleware;

Route::get('/', [AuthController::class, 'login'])->name('login');
Route::post('/action/login', [AuthController::class, 'actionLogin'])->name('action.login');
Route::get('/logout',[AuthController::class, 'logout'])->name('logout');
// Routing admin
Route::middleware(['role:admin'])->group(function() {

Route::get('/admin', [DashboardController::class, 'index']);
Route::get('/position', function () {
    return view('admin.position');
}); 
Route::get('/employee', function () {
    return view('admin.pegawai');
}); 
Route::get('/user',function(){
    return view('admin.pengguna');
});
Route::get('/payroll',function(){
    return view('admin.payroll');
});
Route::get('/admin/Attendance',function(){
    return view('admin.hadir');
});

});
// END ROUTING ADMIN

Route::middleware(['role:user'])->group(function(){
    Route::get('/attendance', function(){
    return view('user.kehadiran');
});
});
