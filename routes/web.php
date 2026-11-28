<?php

use App\Http\Controllers\AdminController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\BikeReviewController;
use App\Http\Controllers\CompareController;
use App\Http\Controllers\FavoriteController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\NewsletterController;
use App\Http\Controllers\RecommendationController;
use App\Http\Controllers\StoryController;
use App\Http\Middleware\EnsureAdmin;
use Illuminate\Support\Facades\Route;

Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/bikes', [BikeReviewController::class, 'index'])->name('bikes.index');
Route::get('/reviews', [BikeReviewController::class, 'index'])->name('reviews.index');
Route::get('/reviews/{slug}', [BikeReviewController::class, 'show'])->name('reviews.show');
Route::get('/recommend', [RecommendationController::class, 'index'])->name('recommendations.index');
Route::get('/compare', [CompareController::class, 'index'])->name('compare.index');
Route::get('/compare/add/{review}', [CompareController::class, 'add'])->name('compare.add');
Route::post('/compare/clear', [CompareController::class, 'clear'])->name('compare.clear');
Route::get('/stories', [StoryController::class, 'index'])->name('stories.index');
Route::post('/newsletter', [NewsletterController::class, 'store'])->name('newsletter.store');

Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login']);
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register']);
});

Route::middleware('auth')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
    Route::get('/account', [BikeReviewController::class, 'account'])->name('account');
    Route::get('/favorites', [FavoriteController::class, 'index'])->name('favorites.index');
    Route::post('/favorites/{review}', [FavoriteController::class, 'toggle'])->name('favorites.toggle');
    Route::get('/stories/create', [StoryController::class, 'create'])->name('stories.create');
    Route::post('/stories', [StoryController::class, 'store'])->name('stories.store');
    Route::get('/post-bike', [BikeReviewController::class, 'create'])->name('reviews.create');
    Route::post('/post-bike', [BikeReviewController::class, 'store'])->name('reviews.store');
});

Route::get('/stories/{slug}', [StoryController::class, 'show'])->name('stories.show');

Route::middleware(['auth', EnsureAdmin::class])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/', [AdminController::class, 'index'])->name('index');
    Route::get('/moderation', [AdminController::class, 'moderation'])->name('moderation');
    Route::get('/reviews', [AdminController::class, 'reviews'])->name('reviews');
    Route::patch('/reviews/{review}/status', [AdminController::class, 'updateStatus'])->name('reviews.status');
    Route::get('/stories', [AdminController::class, 'stories'])->name('stories');
    Route::patch('/stories/{story}/status', [AdminController::class, 'updateStoryStatus'])->name('stories.status');
    Route::get('/accounts', [AdminController::class, 'accounts'])->name('accounts');
    Route::get('/accounts/create', [AdminController::class, 'createAccount'])->name('accounts.create');
    Route::post('/accounts', [AdminController::class, 'storeAccount'])->name('accounts.store');
    Route::patch('/accounts/{account}/role', [AdminController::class, 'updateRole'])->name('accounts.role');
    Route::get('/newsletter', [AdminController::class, 'newsletter'])->name('newsletter');
});
