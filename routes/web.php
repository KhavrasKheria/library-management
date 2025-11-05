<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});
Route::get('/test', function () {
    try {
        // Lấy dữ liệu bảng sách
        $sachs = DB::table('Sach')->get();
        return view('test', compact('sachs'));
    } catch (Exception $e) {
        return "Lỗi kết nối CSDL: " . $e->getMessage();
    }
});
Auth::routes();

Route::get('/home', [App\Http\Controllers\HomeController::class, 'index'])->name('home');
