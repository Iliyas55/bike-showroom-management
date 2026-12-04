<?php

use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\RegisterController;
use App\Http\Controllers\BikeController;
use App\Http\Controllers\EnquiryController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\WishlistController;
use Illuminate\Support\Facades\Route;
use Illuminate\Http\Request;

// ========== Public Routes ==========
Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/bikes', [BikeController::class, 'index'])->name('bikes.index');
Route::get('/bikes/{id}', [BikeController::class, 'show'])->name('bikes.show');

// API route for Forgot Password Security Question
Route::get('/api/get-security-question', function (Request $request) {
    $user = \App\Models\User::where('email', $request->email)->first();
    if ($user) {
        return response()->json(['question' => $user->security_question]);
    }
    return response()->json(['question' => null]);
});

// ========== Guest Routes ==========
Route::middleware('guest')->group(function () {
    Route::get('/register', [RegisterController::class, 'showRegisterForm'])->name('register');
    Route::post('/register', [RegisterController::class, 'register']);

    Route::get('/login', [LoginController::class, 'showLoginForm'])->name('login');
    Route::post('/login', [LoginController::class, 'login']);

    Route::get('/forgot-password', [\App\Http\Controllers\Auth\ForgotPasswordController::class, 'showForm'])->name('password.request');
    Route::post('/forgot-password', [\App\Http\Controllers\Auth\ForgotPasswordController::class, 'resetPassword'])->name('password.reset.submit');
});

// ========== Authenticated Routes (Customer) ==========
Route::middleware('auth')->group(function () {
    Route::post('/logout', [LoginController::class, 'logout'])->name('logout');
    
    // Customer Enquiry Route (Ab login zaroori hai)
    Route::post('/enquiries', [EnquiryController::class, 'store'])->name('enquiries.store');

    // Wishlist Routes
    Route::get('/wishlist', [WishlistController::class, 'index'])->name('wishlist.index');
    Route::post('/wishlist/toggle/{bikeId}', [WishlistController::class, 'toggle'])->name('wishlist.toggle');

     // Sell Your Bike Route
    Route::get('/sell-bike', function () {
        return view('customer.sell-bike');
    })->name('sell-bike.index');

    // Customer Enquiries List
    Route::get('/my-enquiries', [EnquiryController::class, 'index'])->name('enquiries.index');
    Route::get('/my-enquiries/{id}', [EnquiryController::class, 'show'])->name('enquiries.show');
    Route::post('/my-enquiries/{id}/reply', [EnquiryController::class, 'reply'])->name('enquiries.reply');
    Route::delete('/my-enquiries/{id}', [EnquiryController::class, 'destroy'])->name('enquiries.destroy');

    // Sell Requests (Customer)
    Route::get('/my-sell-requests', [\App\Http\Controllers\SellRequestController::class, 'index'])->name('sell-requests.index');
    Route::post('/my-sell-requests', [\App\Http\Controllers\SellRequestController::class, 'store'])->name('sell-requests.store');
    Route::delete('/my-sell-requests/{id}', [\App\Http\Controllers\SellRequestController::class, 'destroy'])->name('sell-requests.destroy');

     // Profile Routes
    Route::get('/profile', [\App\Http\Controllers\ProfileController::class, 'index'])->name('profile.index');
    Route::put('/profile', [\App\Http\Controllers\ProfileController::class, 'update'])->name('profile.update');
});

// ========== ADMIN ROUTES ==========
Route::prefix('admin')->name('admin.')->middleware(['auth', 'admin'])->group(function () {
    // Dashboard
    Route::get('/', [\App\Http\Controllers\Admin\DashboardController::class, 'index'])->name('dashboard');

    // BIKE ROUTES
    Route::resource('bikes', \App\Http\Controllers\Admin\BikeController::class);
    Route::delete('bikes/image/{imageId}', [\App\Http\Controllers\Admin\BikeController::class, 'deleteImage'])->name('bikes.image.delete');
        
    // BRAND ROUTES
    Route::get('/brands', [\App\Http\Controllers\Admin\BrandController::class, 'index'])->name('brands.index');
    Route::post('/brands', [\App\Http\Controllers\Admin\BrandController::class, 'store'])->name('brands.store');
    Route::put('/brands/{id}', [\App\Http\Controllers\Admin\BrandController::class, 'update'])->name('brands.update');
    Route::delete('/brands/{id}', [\App\Http\Controllers\Admin\BrandController::class, 'destroy'])->name('brands.destroy');

    // CATEGORY ROUTES
    Route::get('/categories', [\App\Http\Controllers\Admin\CategoryController::class, 'index'])->name('categories.index');
    Route::post('/categories', [\App\Http\Controllers\Admin\CategoryController::class, 'store'])->name('categories.store');
    Route::put('/categories/{id}', [\App\Http\Controllers\Admin\CategoryController::class, 'update'])->name('categories.update');
    Route::delete('/categories/{id}', [\App\Http\Controllers\Admin\CategoryController::class, 'destroy'])->name('categories.destroy');

    // ENQUIRY ROUTES (Admin)
    Route::get('/enquiries', [\App\Http\Controllers\Admin\EnquiryController::class, 'index'])->name('enquiries.index');
    Route::put('/enquiries/{id}', [\App\Http\Controllers\Admin\EnquiryController::class, 'update'])->name('enquiries.update');
    Route::get('/enquiries/{id}/chat', [\App\Http\Controllers\Admin\EnquiryController::class, 'show'])->name('enquiries.show');
    Route::post('/enquiries/{id}/chat', [\App\Http\Controllers\Admin\EnquiryController::class, 'reply'])->name('enquiries.reply');

    // Sell Requests (Admin)
    Route::get('/sell-requests', [\App\Http\Controllers\Admin\SellRequestController::class, 'index'])->name('sell-requests.index');
    Route::put('/sell-requests/{id}', [\App\Http\Controllers\Admin\SellRequestController::class, 'update'])->name('sell-requests.update');
    Route::get('/sell-requests/{id}', [\App\Http\Controllers\Admin\SellRequestController::class, 'show'])->name('sell-requests.show');

    // ========== USER ROUTES ==========
    Route::get('/users', [\App\Http\Controllers\Admin\UserController::class, 'index'])->name('users.index');
    Route::patch('/users/{id}/toggle', [\App\Http\Controllers\Admin\UserController::class, 'toggleStatus'])->name('users.toggle');
    Route::get('/users/active-count', [\App\Http\Controllers\Admin\UserController::class, 'getActiveCount'])->name('users.active-count');

    // ========== SETTINGS ROUTES ==========
    Route::get('/settings', [\App\Http\Controllers\Admin\SettingController::class, 'index'])->name('settings.index');
    Route::put('/settings', [\App\Http\Controllers\Admin\SettingController::class, 'update'])->name('settings.update');
});