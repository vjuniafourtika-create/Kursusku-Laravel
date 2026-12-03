<?php

use App\Http\Controllers\CourseController;
use App\Http\Controllers\EnrollmentController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\UserManagementController;
use App\Http\Controllers\PublicRegistrationController;
use App\Http\Controllers\ParticipantController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Halaman Beranda
|--------------------------------------------------------------------------
*/

Route::get('/', function () {
    $siteName = 'KursusKu';

    $featured = [
        [
            'code' => 'WEB-01',
            'name' => 'Web Dasar',
            'description' => 'Belajar HTML, CSS, dan dasar pembuatan halaman web.',
        ],
        [
            'code' => 'PHP-01',
            'name' => 'PHP Dasar',
            'description' => 'Belajar PHP untuk membuat aplikasi web dinamis.',
        ],
        [
            'code' => 'LAR-01',
            'name' => 'Laravel Fundamental',
            'description' => 'Mengenal Laravel untuk membangun aplikasi web.',
        ],
    ];

    return view('home', compact('siteName', 'featured'));
})->name('home');


/*
|--------------------------------------------------------------------------
| Sistem Login
|--------------------------------------------------------------------------
*/

Route::middleware('guest')->group(function () {

    Route::get('/login', [AuthController::class, 'showLogin'])
        ->name('login');

    Route::post('/login', [AuthController::class, 'login'])
        ->name('login.store');

    Route::get('/forgot-password', function () {
        return view('auth.forgot-password');
    })->name('password.request');

    Route::post('/forgot-password', [AuthController::class, 'sendResetLinkEmail'])
        ->name('password.email');

    Route::get('/reset-password/{token}', [AuthController::class, 'showResetForm'])
        ->name('password.reset');

    Route::post('/reset-password', [AuthController::class, 'resetPassword'])
        ->name('password.update');
});


/*
|--------------------------------------------------------------------------
| Pendaftaran Pengunjung Tanpa Login
|--------------------------------------------------------------------------
*/

Route::get('/pendaftaran', [PublicRegistrationController::class, 'create'])
    ->name('public-registration.create');

Route::post('/pendaftaran', [PublicRegistrationController::class, 'store'])
    ->name('public-registration.store');


/*
|--------------------------------------------------------------------------
| Ketersediaan Kursus
|--------------------------------------------------------------------------
*/

Route::get('/courses/{course}/availability', function (int $course) {

    $availability = [
        1 => ['course' => 'Web Dasar', 'remaining' => 12],
        2 => ['course' => 'PHP Dasar', 'remaining' => 8],
        3 => ['course' => 'Laravel Dasar', 'remaining' => 4],
    ];

    abort_unless(isset($availability[$course]), 404);

    return response()->json($availability[$course]);

})->name('courses.availability');


/*
|--------------------------------------------------------------------------
| Route Admin dan Operator
|--------------------------------------------------------------------------
*/

Route::middleware(['auth', 'role:admin,operator'])->group(function () {

    Route::post('/logout', [AuthController::class, 'logout'])
        ->name('logout');

    Route::get('/profile', function () {
        return view('profile');
    })->name('profile');

    // Manajemen kursus
    Route::resource('courses', CourseController::class)
        ->except(['destroy']);

    // Manajemen pendaftaran staf
    Route::resource('enrollments', EnrollmentController::class)
        ->only(['index', 'store', 'create']);

    // Daftar peserta
    Route::get('/participants', [ParticipantController::class, 'index'])
        ->name('participants.index');
});


/*
|--------------------------------------------------------------------------
| Route Khusus Admin
|--------------------------------------------------------------------------
*/

Route::middleware(['auth', 'role:admin'])->group(function () {

    Route::delete('/courses/{course}', [CourseController::class, 'destroy'])
        ->name('courses.destroy');

    Route::resource('users', UserManagementController::class)
        ->except(['show']);
});
