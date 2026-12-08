<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\AuthController;
use App\Http\Controllers\Auth\ForgotPasswordController;
use App\Http\Controllers\DashboardController;

use App\Http\Controllers\UserController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\PropertyController;
use App\Http\Controllers\ClientController;
use App\Http\Controllers\PublicController;
use App\Http\Controllers\TransactionController;
use App\Http\Controllers\ProfileController;

// --- Vistas Públicas ---
Route::get('/', [PublicController::class, 'index'])->name('public.home');
Route::get('propiedades/{property}', [PublicController::class, 'show'])->name('public.properties.show');

    //Rutas de autenticación (fuera de auth para que cualquiera pueda entrar)
    Route::get('login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('login', [AuthController::class, 'login']);

    // Rutas de recuperación (fuera de auth para que cualquiera pueda entrar)
    Route::get('forgot-password', [ForgotPasswordController::class, 'showEmailForm'])->name('password.request');
    Route::post('forgot-password', [ForgotPasswordController::class, 'sendCode'])->name('password.email');

    Route::get('verify-code/{email}', [ForgotPasswordController::class, 'showVerifyForm'])->name('password.verify');
    Route::post('verify-code', [ForgotPasswordController::class, 'verifyCode'])->name('password.confirm');

    Route::get('reset-password/{email}/{code}', [ForgotPasswordController::class, 'showResetForm'])->name('password.reset');
    Route::post('reset-password', [ForgotPasswordController::class, 'resetPassword'])->name('password.update');



            // --- Rutas Protegidas (Solo para usuarios autenticados) --- Rutas Privadas
            Route::middleware(['auth'])->prefix('my')->group(function () {
                
                Route::get('dashboard', [DashboardController::class, 'index'])->name('dashboard');
                
                Route::post('logout', [AuthController::class, 'logout'])->name('logout');

                // CRUD de Usuarios
                Route::resource('users', UserController::class);
                Route::patch('users/{user}/status', [UserController::class, 'toggleStatus'])->name('users.status');

                // CRUD de Categorías
                Route::resource('categories', CategoryController::class)->except(['show']);
                Route::patch('categories/{category}/status', [CategoryController::class, 'toggleStatus'])->name('categories.status');

                // CRUD de Propiedades
                Route::resource('properties', PropertyController::class);
                Route::patch('properties/{property}/status', [PropertyController::class, 'toggleStatus'])->name('properties.status');
                Route::patch('properties/{property}/images/{image}/main', [PropertyController::class, 'setMainImage'])->name('properties.images.main');
                Route::delete('properties/{property}/images/{image}', [PropertyController::class, 'destroyImage'])->name('properties.images.destroy');

                // CRUD de Clientes 
                Route::resource('clients', ClientController::class);

                // CRUD de Transacciones
                Route::get('transactions', [TransactionController::class, 'index'])->name('transactions.index');
                // Esta es la ruta que recibe la propiedad para cerrar el trato
                Route::get('transactions/create/{property}', [TransactionController::class, 'create'])->name('transactions.create');
                Route::post('transactions', [TransactionController::class, 'store'])->name('transactions.store');
                Route::get('transactions/{transaction}', [TransactionController::class, 'show'])->name('transactions.show');
                // Opcionales para gestión de transacciones
                Route::get('transactions/{transaction}/edit', [TransactionController::class, 'edit'])->name('transactions.edit');
                Route::put('transactions/{transaction}', [TransactionController::class, 'update'])->name('transactions.update');
                Route::delete('transactions/{transaction}', [TransactionController::class, 'destroy'])->name('transactions.destroy');

                // Rutas de Perfil (Mi Cuenta)
                Route::get('profile', [ProfileController::class, 'show'])->name('profile.show');
                Route::get('profile/edit', [ProfileController::class, 'edit'])->name('profile.edit');
                Route::put('profile', [ProfileController::class, 'update'])->name('profile.update');

            }); 