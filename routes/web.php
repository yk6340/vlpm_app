<?php

use Illuminate\Support\Facades\Route;
use Laravel\Fortify\Features;
use Livewire\Volt\Volt;

Route::view('/', 'welcome')
    ->middleware('guest')
    ->name('home');

Route::view('/dashboard', 'dashboard')
    ->middleware(['auth', 'verified'])
    ->name('dashboard');

Route::middleware(['auth'])->group(function () {
    Route::redirect('/settings', '/settings/profile');

    Volt::route('/settings/profile', 'settings.profile')->name('profile.edit');
    Volt::route('/settings/password', 'settings.password')->name('user-password.edit');
    Volt::route('/settings/appearance', 'settings.appearance')->name('appearance.edit');

    Volt::route('/settings/two-factor', 'settings.two-factor')
        ->middleware(
            when(
                Features::canManageTwoFactorAuthentication()
                    && Features::optionEnabled(Features::twoFactorAuthentication(), 'confirmPassword'),
                ['password.confirm'],
                [],
            ),
        )
        ->name('two-factor.show');

    // dev
    Volt::route('/dev/facilities/select', 'dev.facilities.select')->name('dev.facilities.select');
    Volt::route('/dev/users/select', 'dev.users.select')->name('dev.users.select');
    Volt::route('/dev/facility-settings/edit', 'dev.facility-settings.edit')->name('dev.facility-settings.edit');
    Volt::route('/dev/daily-summaries/preview', 'dev.daily-summaries.preview')->name('dev.daily-summaries.preview');

    // learner
    Volt::route('/learning/videos', 'learning.videos.index')->name('learning.videos.index');
    Volt::route('/learning/videos/{video}', 'learning.videos.show')->name('learning.videos.show');

    // staff
    Volt::route('/staff/results', 'staff.results.index')->name('staff.results.index');
});
