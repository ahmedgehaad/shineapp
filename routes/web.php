<?php

use App\Http\Controllers\HomeController;
use App\Http\Controllers\ServiceController;
use App\Http\Controllers\ExpertController;
use App\Http\Controllers\BridalPackageController;
use App\Http\Controllers\OfferController;
use App\Http\Controllers\PageController;
use App\Http\Controllers\HelpController;
use App\Http\Controllers\ContactController;
use App\Http\Controllers\BookingController;
use App\Http\Controllers\AccountBookingController;
use App\Http\Controllers\AccountController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\RegisterController;
use App\Http\Controllers\ExpertApplicationController;
use App\Http\Controllers\FavoriteController;
use App\Http\Controllers\ReviewController;
use App\Http\Controllers\CompareController;
use Illuminate\Support\Facades\Route;

// Public pages
Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/services', [ServiceController::class, 'index'])->name('services.index');
Route::get('/services/{service:slug}', [ServiceController::class, 'show'])->name('services.show');
Route::get('/experts', [ExpertController::class, 'index'])->name('experts.index');
Route::get('/experts/compare', [CompareController::class, 'index'])->name('experts.compare');
Route::get('/experts/{expert:slug}', [ExpertController::class, 'show'])->name('experts.show');
Route::get('/bridal-packages', [BridalPackageController::class, 'index'])->name('bridal-packages.index');
Route::get('/bridal-packages/{bridalPackage:slug}', [BridalPackageController::class, 'show'])->name('bridal-packages.show');
Route::get('/offers', [OfferController::class, 'index'])->name('offers.index');
Route::get('/offers/{offer:slug}', [OfferController::class, 'show'])->name('offers.show');
Route::get('/how-it-works', [PageController::class, 'howItWorks'])->name('how-it-works');
Route::get('/help', [HelpController::class, 'index'])->name('help');
Route::get('/contact', [ContactController::class, 'show'])->name('contact');
Route::post('/contact', [ContactController::class, 'store'])->name('contact.store');
Route::get('/become-expert', [ExpertApplicationController::class, 'show'])->name('become-expert');
Route::post('/become-expert', [ExpertApplicationController::class, 'store'])->name('become-expert.store');

// Auth
Route::get('/login', [LoginController::class, 'showLoginForm'])->name('login');
Route::post('/login', [LoginController::class, 'login']);
Route::post('/logout', [LoginController::class, 'logout'])->name('logout');
Route::get('/register', [RegisterController::class, 'showRegistrationForm'])->name('register');
Route::post('/register', [RegisterController::class, 'register']);

// Booking flow
Route::prefix('booking')->name('booking.')->group(function () {
    Route::get('/service', [BookingController::class, 'service'])->name('service');
    Route::post('/service', [BookingController::class, 'storeService'])->name('service.store');
    Route::get('/time', [BookingController::class, 'time'])->name('time');
    Route::post('/time', [BookingController::class, 'storeTime'])->name('time.store');
    Route::get('/location', [BookingController::class, 'location'])->name('location');
    Route::post('/location', [BookingController::class, 'storeLocation'])->name('location.store');
    Route::get('/summary', [BookingController::class, 'summary'])->name('summary');
    Route::post('/confirm', [BookingController::class, 'confirm'])->name('confirm');
    Route::get('/success/{booking}', [BookingController::class, 'success'])->name('success');
    Route::get('/lookup', [BookingController::class, 'lookup'])->name('lookup');
    Route::post('/lookup', [BookingController::class, 'findGuestBooking'])->name('lookup.find');
    Route::get('/lookup/{booking}', [BookingController::class, 'guestShow'])->name('guest.show');
    Route::post('/lookup/{booking}/cancel', [BookingController::class, 'guestCancel'])->name('guest.cancel');
    Route::post('/lookup/{booking}/reschedule', [BookingController::class, 'guestReschedule'])->name('guest.reschedule');
});

// Account (auth required)
Route::middleware('auth')->group(function () {
    Route::get('/account', [AccountController::class, 'show'])->name('account.show');
    Route::patch('/account', [AccountController::class, 'update'])->name('account.update');
    Route::get('/my-bookings', [AccountBookingController::class, 'index'])->name('account.bookings');
    Route::get('/bookings/{booking}', [AccountBookingController::class, 'show'])->name('account.bookings.show');
    Route::post('/bookings/{booking}/rebook', [AccountBookingController::class, 'rebook'])->name('account.bookings.rebook');
    Route::post('/bookings/{booking}/cancel', [AccountBookingController::class, 'cancel'])->name('account.bookings.cancel');
    Route::post('/bookings/{booking}/reschedule', [AccountBookingController::class, 'reschedule'])->name('account.bookings.reschedule');
    Route::post('/bookings/{booking}/review', [ReviewController::class, 'store'])->name('account.bookings.review');
    Route::get('/favorites', [FavoriteController::class, 'index'])->name('account.favorites');
    Route::post('/favorites/{expert}', [FavoriteController::class, 'toggle'])->name('favorites.toggle');
});
