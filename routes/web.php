<?php
use App\Http\Controllers\app_start;
use Illuminate\Support\Facades\Route;
use App\Models\Transaction;
Route::get('/status',[app_start::class,'status'])->name('status');
Route::get('/home',[app_start::class,'auth_front'])->name('auth');
Route::GET('/student',[app_start::class,'login_student'])->name('login_student');
Route::GET('/service',[app_start::class,'service'])->name('service');
Route::POST('/login',[app_start::class,'authority'])->name('authority');
Route::POST('/send',[app_start::class,'send_data'])->name('send_data');
Route::POST('/student',[app_start::class,'auth_stu'])->name('auth_stu');
Route::POST('/select_request',[app_start::class,'select_request'])->name('select_request');
Route::get('/pay{payment}',[app_start::class,'start_pay'])->name('start_pay');
Route::get('/pay/callback',[app_start::class,'callback'])->name('callback_pay')->middleware('auth');
Route::get('/fault',[app_start::class,'fault'])->name('fault');
Route::get('/paid',[app_start::class,'paid'])->name('paid');
Route::get('/pos_pay',[app_start::class,'pos_pay'])->name('pos_pay');
Route::POST('/logout',[app_start::class,'log_out'])->name('log_out');
Route::post('/handle-payment', [app_start::class, 'handle_Payment'])->name('handle_payment');
Route::POST('/pos_paid',[app_start::class,'pos_paid'])->name('pos_paid');
Route::get('/manager',[app_start::class,'manager'])->name('manager');








