<?php

use App\Http\Controllers\BlogController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\ServiceController;
use App\Http\Controllers\AppointmentController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\AccountController;
use App\Http\Controllers\AccountServiceContractController;
use App\Http\Controllers\Admin\PostController;
use App\Http\Controllers\Admin\ServiceController as AdminServiceController;
use App\Http\Controllers\Admin\AppointmentController as AdminAppointmentController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Middleware\EnsureAdmin;
use App\Http\Controllers\MercadoPagoController;

Route::get('/', [HomeController::class, 'index'])
    ->name('home');

Route::get('/servicios', [ServiceController::class, 'index'])
    ->name('services.index');

Route::get('/servicios/{id}', [ServiceController::class, 'show'])
    ->name('services.show');

Route::get('/blog', [BlogController::class, 'index'])
    ->name('blog.index');

Route::get('/blog/categoria/{category:slug}', [BlogController::class, 'category'])
    ->name('blog.category');

Route::get('/blog/{post:slug}', [BlogController::class, 'show'])
    ->name('blog.show');

Route::get('/turnos/solicitar', [AppointmentController::class, 'create'])
    ->name('appointments.create');

Route::post('/turnos', [AppointmentController::class, 'store'])
    ->name('appointments.store');

Route::get('/admin/login', [AuthController::class, 'loginForm'])
    ->name('admin.login');

Route::get('/login', [AuthController::class, 'loginForm'])
    ->name('login');

Route::post('/login', [AuthController::class, 'loginProcess'])
    ->name('login.process');

Route::get('/registro', [AuthController::class, 'registerForm'])
    ->name('register');

Route::post('/registro', [AuthController::class, 'register'])
    ->name('register.store');

Route::post('/admin/logout', [AuthController::class, 'logout'])->middleware('auth')
    ->name('admin.logout');

Route::post('/admin/login', [AuthController::class, 'loginProcess'])
    ->name('admin.login.process');

Route::middleware('auth')->group(function () {
    Route::get('/cuenta', [AccountController::class, 'edit'])
        ->name('account.profile.edit');
    Route::put('/cuenta', [AccountController::class, 'update'])
        ->name('account.profile.update');
    Route::delete('/cuenta', [AccountController::class, 'destroy'])
        ->name('account.destroy');
    Route::get('/cuenta/contratos', [AccountServiceContractController::class, 'index'])
        ->name('account.contracts.index');
    Route::delete('/cuenta/contratos/{serviceContract}', [AccountServiceContractController::class, 'cancel'])
        ->name('account.contracts.cancel');
    Route::post('/servicios/{service}/contratar', [MercadoPagoController::class, 'checkout'])
        ->name('mp.checkout');
    Route::post('/cuenta/contratos/reservar', [AccountServiceContractController::class, 'reserve'])
        ->name('account.contracts.reserve');
    Route::post('/cuenta/contratos/{serviceContract}/pagar', [MercadoPagoController::class, 'payContract'])
        ->name('account.contracts.pay');
});

Route::get('/pagos/{payment}/success', [MercadoPagoController::class, 'success'])
    ->name('mp.success');
Route::get('/pagos/{payment}/pending', [MercadoPagoController::class, 'pending'])
    ->name('mp.pending');
Route::get('/pagos/{payment}/failure', [MercadoPagoController::class, 'failure'])
    ->name('mp.failure');

Route::post('/mp/webhook', [MercadoPagoController::class, 'webhook'])
    ->name('mp.webhook');

Route::middleware(['auth', EnsureAdmin::class])
    ->prefix('admin')
    ->name('admin.')
    ->group(function () {
        Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

        Route::resource('posts', PostController::class)->except('show');
        Route::resource('services', AdminServiceController::class)->except('show');
        Route::resource('users', UserController::class)->only(['index', 'show']);
        Route::resource('appointments', AdminAppointmentController::class)
            ->only(['index', 'show', 'update', 'destroy']);
    });
