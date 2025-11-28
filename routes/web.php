<?php

use App\Http\Controllers\InviteController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\CMSController;
use App\Http\Controllers\BlogController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\EventController;
use App\Http\Controllers\VenueController;
use App\Http\Controllers\ContactController;
use App\Http\Controllers\NewsletterController;
use App\Http\Controllers\UserAccountController;
use App\Http\Controllers\Auth\RegisterController;
use App\Http\Controllers\User\CalendarController;
use App\Http\Controllers\Auth\MemberAuthController;
use App\Http\Controllers\Auth\ForgotPasswordController;
use App\Http\Controllers\Member\EventController as MemberEventController;

// Public Routes
Route::get('/', [HomeController::class, 'index'])->name('home');

// Venues
Route::prefix('venues')->name('venues.')->group(function () {
    Route::get('/', [VenueController::class, 'index'])->name('index');
    Route::get('/{id}', [VenueController::class, 'show'])->name('show');
    Route::get('/location/{location}', [VenueController::class, 'byLocation'])->name('location');
});

// Events
// Route::prefix('events')->name('events.')->group(function () {
// Route::get('/', [EventController::class, 'index'])->name('index');
// Route::get('/category/{category}', [EventController::class, 'byCategory'])->name('category');
// Route::get('/{event:slug}', [EventController::class, 'show'])->name('show');
// });


// Blog
Route::prefix('blog')->name('blog.')->group(function () {
    Route::get('/', [BlogController::class, 'index'])->name('index');
    Route::get('/{slug}', [BlogController::class, 'show'])->name('show');
});

// Newsletter
Route::post('/newsletter/subscribe', [NewsletterController::class, 'subscribe'])->name('newsletter.subscribe');

// Contact Routes
Route::get('/contact', function () {
    return view('pages.contact');
})->name('contact');
Route::post('/contact/submit', [ContactController::class, 'submit'])->name('contact.submit');


// Static Pages
// Route::view('/about', 'pages.about')->name('about');
// Route::view('/contact', 'pages.contact')->name('contact');
// Route::view('/faq', 'pages.faq')->name('faq');
// Route::view('/how-it-works', 'pages.how-it-works')->name('how-it-works');
// Route::get('/terms', function () {
//     return view('pages.terms');
// })->name('terms');

// Route::get('/privacy', function () {
//     return view('pages.privacy');
// })->name('privacy');

// Forgot Password Routes
Route::prefix('password')->name('password.')->group(function () {
    Route::get('/forgot', [ForgotPasswordController::class, 'showForgotPasswordForm'])->name('request');
    Route::post('/forgot', [ForgotPasswordController::class, 'sendOtp'])->name('email');

    Route::get('/verify-otp', [ForgotPasswordController::class, 'showVerifyOtpForm'])->name('verify-otp');
    Route::post('/verify-otp', [ForgotPasswordController::class, 'verifyOtp'])->name('verify-otp.submit');
    Route::post('/resend-otp', [ForgotPasswordController::class, 'resendOtp'])->name('resend-otp');

    Route::get('/reset', [ForgotPasswordController::class, 'showResetForm'])->name('reset');
    Route::post('/reset', [ForgotPasswordController::class, 'resetPassword'])->name('update');

    Route::get('/success', [ForgotPasswordController::class, 'showSuccessPage'])->name('success');
});


// Public Event Routes
Route::prefix('events')->name('events.')->group(function () {
    Route::get('/', [EventController::class, 'index'])->name('index');
    Route::get('/search', [EventController::class, 'search'])->name('search');
    Route::get('/category/{categorySlug}', [EventController::class, 'byCategory'])->name('category');
    Route::get('/upcoming', [EventController::class, 'upcoming'])->name('upcoming');
    Route::get('/featured', [EventController::class, 'featured'])->name('featured');
});

// Event details (can be slug or ID)
Route::get('/event-details/{identifier}', [EventController::class, 'show'])->name('event.details');

// Also add this alias for 'events.show' to avoid breaking existing links
Route::get('/events/{identifier}', [EventController::class, 'show'])->name('events.show');

// Protected Event Routes
Route::middleware(['node.auth'])->group(function () {
    Route::post('/events/{id}/apply', [EventController::class, 'apply'])->name('events.apply');
    Route::post('/events/{id}/apply-with-guests', [EventController::class, 'applyWithGuests'])->name('events.apply-with-guests');
    Route::post('/events/{id}/unregister', [EventController::class, 'unregister'])->name('events.unregister');
});


Route::middleware(['node.auth'])->prefix('events')->name('events.')->group(function () {
    //Events
    Route::post('/events/{id}/apply', [EventController::class, 'apply'])->name('apply');
});

// Member Authentication
Route::prefix('member')->name('member.')->group(function () {

    // Show Login and Registration Forms
    Route::get('/login', [MemberAuthController::class, 'showLoginForm'])->name('login');
    //Route::get('/register', [MemberAuthController::class, 'showRegistrationForm'])->name('register');
    // Registration Routes (Multi-Step)
    Route::prefix('register')->name('register.')->group(function () {
        Route::get('/authentication', [RegisterController::class, 'showAuthenticationForm'])->name('authentication');
        Route::post('/send-otp', [RegisterController::class, 'sendOtp'])->name('send-otp');
        Route::get('/verify-otp', [RegisterController::class, 'showOtpForm'])->name('verify-otp');
        Route::post('/verify-otp', [RegisterController::class, 'verifyOtp'])->name('verify-otp.submit');
        Route::post('/resend-otp', [RegisterController::class, 'resendOtp'])->name('resend-otp');
        Route::get('/details', [RegisterController::class, 'showDetailsForm'])->name('details');
        Route::post('/complete', [RegisterController::class, 'completeRegistration'])->name('complete');
        Route::get('/sub-occupations/{mainOccupationId}', [RegisterController::class, 'getSubOccupations'])->name('sub-occupations');
        Route::get('/success', [RegisterController::class, 'showSuccessPage'])->name('success');
    });
    // Handle Authentication
    Route::post('/login', [MemberAuthController::class, 'login'])->name('login.submit');
    // Route::post('/register', [MemberAuthController::class, 'register'])->name('register.submit');
    Route::post('/logout', [MemberAuthController::class, 'logout'])->name('logout');
});


// User Account Routes (Protected)
Route::middleware(['node.auth'])->prefix('user')->name('user.')->group(function () {
    // Dashboard
    Route::get('/account', [UserAccountController::class, 'index'])->name('account');

    // Profile Management
    Route::get('/profile', [UserAccountController::class, 'profile'])->name('profile');
    Route::put('/profile', [UserAccountController::class, 'updateProfile'])->name('profile.update');

    // Password Management
    Route::get('/change-password', [UserAccountController::class, 'changePassword'])->name('change-password');
    Route::put('/password/update', [UserAccountController::class, 'updatePassword'])->name('password.update');

    // Notifications
    Route::get('/notifications', [UserAccountController::class, 'notifications'])->name('notifications');
    Route::post('/notifications/{id}/mark-read', [UserAccountController::class, 'markNotificationRead'])->name('notifications.mark-read');

    // Calendar Routes
    Route::get('/calendar', [CalendarController::class, 'index'])->name('calendar');
    Route::post('/calendar/events', [CalendarController::class, 'fetchEvents'])->name('calendar.events');
    // Route::get('/calendar', [UserAccountController::class, 'calendar'])->name('calendar');

    //Bookings
    Route::get('/bookings', [UserAccountController::class, 'bookings'])->name('bookings');
});

// Member Routes (require authentication)
Route::middleware(['node.auth'])->prefix('member')->name('member.')->group(function () {

    // Events Routes
    Route::prefix('events')->name('events.')->group(function () {
        Route::get('/', [MemberEventController::class, 'index'])->name('index');
        Route::get('/{eventId}', [MemberEventController::class, 'show'])->name('show');
    });
    // Invites Routes
    Route::prefix('invites')->name('invites.')->group(function () {
        Route::get('/', [InviteController::class, 'index'])->name('index');
        Route::get('/{eventId}', [InviteController::class, 'show'])->name('show');
        Route::post('/cancel', [InviteController::class, 'cancel'])->name('cancel');
        Route::post('/mark-opened', [InviteController::class, 'markAsOpened'])->name('mark-opened');
    });
});
// Static Pages
Route::get('/privacy-policy', function () {
    return view('pages.privacy-policy');
})->name('privacy-policy');

Route::get('/terms-conditions', function () {
    return view('pages.terms-conditions');
})->name('terms-conditions');

// Bookings (Future Implementation)

// Route::get('/bookings', [UserAccountController::class, 'bookings'])->name('bookings');
// Route::get('/bookings/{booking}', [UserAccountController::class, 'bookingDetails'])->name('bookings.show');
// Route::put('/bookings/{booking}/cancel', [UserAccountController::class, 'cancelBooking'])->name('bookings.cancel');
Route::post('/bookings/{event_id?}', [UserAccountController::class, 'createBooking'])->name('booking.create');
Route::post('/bookings', [UserAccountController::class, 'storeBooking'])->name('booking.store');

// ========================================
// FALLBACK ROUTE (404)
// ========================================

// Route::fallback(function () {
//     return view('errors.404');
// });

Route::get('/api/sub-occupations/{mainOccupationId}', [UserAccountController::class, 'getSubOccupations'])->name('api.sub-occupations');


// CMS Pages Routes
Route::get('/about-us', [CMSController::class, 'show'])->defaults('slug', 'about-us')->name('about');
Route::get('/contact-us', [CMSController::class, 'show'])->defaults('slug', 'contact-us')->name('contact-us');
Route::post('/contact-us', [CMSController::class, 'submitContactForm'])->name('cms.contact.submit');
Route::get('/faqs', [CMSController::class, 'show'])->defaults('slug', 'faqs')->name('faqs');
Route::get('/privacy-policy', [CMSController::class, 'show'])->defaults('slug', 'privacy-policy')->name('privacy');
Route::get('/terms-conditions', [CMSController::class, 'show'])->defaults('slug', 'terms-conditions')->name('terms');

// Dynamic CMS pages
Route::get('/page/{slug}', [CMSController::class, 'show'])->name('cms.page');
