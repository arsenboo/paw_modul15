<?php

use App\Http\Controllers\EmployeeController;
use App\Http\Controllers\LoginController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\HomeController;
use Illuminate\Support\Facades\Route;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

Route::redirect('/', '/employees');

Route::middleware('guest')->group(function () {
    Route::get('login', [LoginController::class, 'showLoginForm'])->name('login');
    Route::post('login', [LoginController::class, 'authenticate'])->middleware('throttle:5,1');
});

Route::middleware('auth')->group(function () {
    Route::get('home', [HomeController::class, 'index'])->name('home');
    Route::get('profile', ProfileController::class)->name('profile');
    Route::get('getEmployees', [EmployeeController::class, 'getData'])->name('employees.getData');
    Route::resource('employees', EmployeeController::class);
    Route::get('exportExcel', [EmployeeController::class, 'exportExcel'])->name('employees.exportExcel');
    Route::get('exportPdf', [EmployeeController::class, 'exportPdf'])->name('employees.exportPdf');
    Route::get('download-file/{employeeId}', [EmployeeController::class, 'downloadFile'])->name('employees.downloadFile');
    Route::post('logout', [LoginController::class, 'logout'])->name('logout');

    Route::get('/local-disk', function () {
        Storage::disk('local')->put('local-example.txt', 'This is local example content');

        return Storage::disk('local')->path('local-example.txt');
    });

    Route::get('/public-disk', function () {
        Storage::disk('public')->put('public-example.txt', 'This is public example content');

        return Storage::disk('public')->url('public-example.txt');
    });

    Route::get('/file-exists', function () {
        if (Storage::disk('local')->exists('local-example.txt')) {
            return 'File exists';
        }

        return 'File does not exist';
    });

    Route::get('/file-content', function () {
        return Storage::disk('local')->get('local-example.txt');
    });

    Route::get('/file-download', function () {
        return Storage::disk('local')->download('local-example.txt', 'downloaded-example.txt');
    });

    Route::get('/file-delete', function () {
        Storage::disk('local')->delete('local-example.txt');

        return 'File deleted';
    });

    Route::get('/upload-example', function () {
        return view('upload_example', ['pageTitle' => 'Upload Example']);
    });

    Route::post('/upload-example', function (Request $request) {
        $path = $request->file('avatar')->store('avatars', 'public');

        return Storage::disk('public')->url($path);
    })->name('upload-example');

    Route::get('/delete-local-file', function () {
        Storage::disk('local')->delete('local-example.txt');

        return 'Deleted';
    });

    Route::get('/delete-public-file', function () {
        Storage::disk('public')->delete('public-example.txt');

        return 'Deleted';
    });
});