<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;
use App\Http\Controllers\{
    RegisterController,
    LoginController,
    ProfileController,
    ProductController,
    HomeController,
    PlatformController,
    PriceController,
    SearchController,
    DynamicPricingController,
    updateProfilePicture
};

// Authentication Routes
Auth::routes();

// Public Routes
Route::get('/', [ProductController::class, 'index'])->name('home');
Route::get('/contactUs', function () { return view('contactUs'); });
Route::get('/home', [HomeController::class, 'index']);


// Authentication Custom Routes
Route::middleware('guest')->group(function () {
    Route::get('/login', [LoginController::class, 'show'])->name('login');
    Route::post('/login', [LoginController::class, 'login']);
    Route::get('/register', [RegisterController::class, 'show'])->name('register');
    Route::post('/register', [RegisterController::class, 'store']);
});

// Authenticated Routes
Route::middleware('auth')->group(function () {
    Route::post('/logout', function () {
        Auth::logout();
        return redirect('/');
    })->name('logout');
    
});

// Product Routes
Route::get('/search', [ProductController::class, 'search'])->name('search');
Route::get('/platform/{platform}', [ProductController::class, 'platformProducts'])->name('platform.products');


Route::post('/track-price', [SearchController::class, 'trackPrice'])->name('track.price');

// Profile routes
Route::middleware(['auth'])->group(function () {
    Route::get('/MyAccount/profile', [ProfileController::class, 'show'])->name('profile.show');
    Route::get('/MyAccount/editProfile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::put('/MyAccount/updateProfile', [ProfileController::class, 'update'])->name('profile.update');
});

// Dynamic Pricing Prediction Routes
// Route::get('/dynamic-pricing', [DynamicPricingController::class, 'index'])->name('dynamic-pricing');
// Route::post('/calculate-price', [DynamicPricingController::class, 'calculate'])->name('calculate-price');

Route::post('/MyAccount/updateProfilePicture', [ProfileController::class, 'updateProfilePicture']);