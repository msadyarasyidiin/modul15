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

    Route::get('login', [LoginController::class, 'showLoginForm'])
        ->name('login');

    Route::post('login', [LoginController::class, 'authenticate'])
        ->middleware('throttle:5,1');

});

Route::middleware('auth')->group(function () {

    Route::get('home', [HomeController::class, 'index'])
        ->name('home');

    Route::get('profile', ProfileController::class)
        ->name('profile');

    // DOWNLOAD CV EMPLOYEE
    Route::get('/employees/{id}/cv', [EmployeeController::class, 'downloadCv'])
        ->name('employees.downloadCv');

    Route::get('getEmployees', [EmployeeController::class, 'getData'])
        ->name('employees.getData');

    Route::get('exportExcel', [EmployeeController::class, 'exportExcel'])
        ->name('employees.exportExcel');

    Route::get('exportPdf', [EmployeeController::class, 'exportPdf'])
        ->name('employees.exportPdf');

    Route::resource('employees', EmployeeController::class);

    Route::view('/welcome', 'welcome', [
        'pageTitle' => 'Welcome'
    ])->name('welcome');

    Route::post('logout', [LoginController::class, 'logout'])
        ->name('logout');

    // DISK LOCAL
    Route::get('/local-disk', function () {
        Storage::disk('local')->put(
            'local-example.txt',
            'This is local example content'
        );

        return Storage::disk('local')->path('local-example.txt');
    });

    // DISK PUBLIC
    Route::get('/public-disk', function () {
        Storage::disk('public')->put(
            'public-example.txt',
            'This is public example content'
        );

        return Storage::disk('public')->url('public-example.txt');
    });

    // RETRIEVE LOCAL FILE
    Route::get('/retrieve-local-file', function () {
        if (Storage::disk('local')->exists('local-example.txt')) {
            $contents = Storage::disk('local')->get('local-example.txt');
        } else {
            $contents = 'File does not exist';
        }

        return $contents;
    });

    // RETRIEVE PUBLIC FILE
    Route::get('/retrieve-public-file', function () {
        if (Storage::disk('public')->exists('public-example.txt')) {
            $contents = Storage::disk('public')->get('public-example.txt');
        } else {
            $contents = 'File does not exist';
        }

        return $contents;
    });

    // DOWNLOAD LOCAL FILE
    Route::get('/download-local-file', function () {
        return Storage::disk('local')->download(
            'local-example.txt',
            'local-file.txt'
        );
    });

    // DOWNLOAD PUBLIC FILE
    Route::get('/download-public-file', function () {
        return Storage::disk('public')->download(
            'public-example.txt',
            'public-file.txt'
        );
    });

    // FILE URL
    Route::get('/file-url', function () {
        return Storage::disk('public')->url('public-example.txt');
    });

    // FILE SIZE
    Route::get('/file-size', function () {
        return Storage::disk('local')->size('local-example.txt');
    });

    // FILE PATH
    Route::get('/file-path', function () {
        return Storage::disk('local')->path('local-example.txt');
    });

    // UPLOAD FORM
    Route::get('/upload-file', function () {
        return view('upload-file', [
            'pageTitle' => 'Upload File'
        ]);
    });

    // UPLOAD FILE
    Route::post('/upload-file', function (Request $request) {

        $request->validate([
            'file' => 'required|file|mimes:txt|max:2048',
            'disk' => 'required|in:local,public',
        ]);

        $disk = $request->input('disk');

        $path = $request->file('file')->storeAs(
            'uploads',
            'upload-example.txt',
            $disk
        );

        if ($path === false) {
            return back()->withErrors([
                'file' => 'File failed to upload.'
            ]);
        }

        return back()->with(
            'success',
            'File uploaded successfully to ' . $disk . ': ' . $path
        );

    })->name('upload.file');

    // DELETE FILE
    Route::post('/delete-file', function (Request $request) {

        $request->validate([
            'disk' => 'required|in:local,public',
        ]);

        $disk = $request->input('disk');
        $path = 'uploads/upload-example.txt';

        if (Storage::disk($disk)->exists($path)) {

            if (Storage::disk($disk)->delete($path)) {
                return back()->with(
                    'success',
                    'File deleted successfully from ' . $disk
                );
            }

            return back()->withErrors([
                'file' => 'File failed to delete.'
            ]);
        }

        return back()->withErrors([
            'file' => 'File does not exist.'
        ]);

    })->name('delete.file');

});
