<?php

use App\Http\Controllers\AccountController;
use App\Http\Controllers\ArchiveController;
use App\Http\Controllers\Auth\AuthPageController;
use App\Http\Controllers\Auth\LogoutController;
use App\Http\Controllers\EventController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\RegistrationController;
use App\Http\Controllers\SitemapController;
use App\Http\Controllers\SpeakerController;
use Illuminate\Support\Facades\Route;

Route::get('/', HomeController::class)->name('home');

// Программа: ведёт на ближайший митап
Route::get('/program', [EventController::class, 'next'])->name('program');
Route::get('/events/{event:slug}', [EventController::class, 'show'])->name('events.show');

Route::get('/speakers', [SpeakerController::class, 'index'])->name('speakers.index');
Route::get('/speakers/{speaker:slug}', [SpeakerController::class, 'show'])->name('speakers.show');

Route::get('/archive', ArchiveController::class)->name('archive');

Route::get('/rules', fn () => view('pages.rules'))->name('rules');

Route::get('/sitemap.xml', SitemapController::class)->name('sitemap');

Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthPageController::class, 'login'])->name('login');
    Route::get('/register', [AuthPageController::class, 'register'])->name('register');
});

Route::middleware('auth')->group(function () {
    Route::get('/register-for-meetup', [RegistrationController::class, 'next'])->name('registration.next');
    Route::get('/events/{event:slug}/register', [RegistrationController::class, 'create'])->name('registration.create');
    Route::get('/account', AccountController::class)->name('account');
    Route::post('/logout', LogoutController::class)->name('logout');
});
