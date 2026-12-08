<?php

use App\Http\Controllers\Admin;
use App\Http\Controllers\Public as Site;
use App\Http\Middleware\EnsureStaff;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Public website
|--------------------------------------------------------------------------
*/
Route::get('/', Site\HomeController::class)->name('home');
Route::get('/about-us', Site\AboutController::class)->name('about');

Route::get('/services', [Site\ServiceController::class, 'index'])->name('services.index');
Route::get('/services/{slug}', [Site\ServiceController::class, 'show'])->name('services.show');

Route::get('/faqs', [Site\FaqController::class, 'index'])->name('faqs.index');
Route::get('/legal/{page}', [Site\LegalPageController::class, 'show'])->whereIn('page', ['privacy', 'terms', 'cookies'])->name('legal.show');
Route::get('/privacy-policy', fn () => redirect()->route('legal.show', 'privacy'));
Route::get('/terms-and-conditions', fn () => redirect()->route('legal.show', 'terms'));
Route::get('/cookie-policy', fn () => redirect()->route('legal.show', 'cookies'));

// Search engine files. NOTE: delete public/robots.txt (Laravel ships one) so this route is used.
Route::get('/sitemap.xml', Site\SitemapController::class)->name('sitemap');
Route::get('/robots.txt', Site\RobotsController::class)->name('robots');

Route::get('/microsoldering-training/apply', [Site\TrainingApplicationController::class, 'create'])->name('training.apply');
Route::post('/microsoldering-training/apply', [Site\TrainingApplicationController::class, 'store'])->middleware('throttle:5,1')->name('training.apply.store');
Route::get('/microsoldering-training/thank-you', [Site\TrainingApplicationController::class, 'thanks'])->name('training.apply.thanks');

Route::get('/book-a-repair', [Site\BookingController::class, 'create'])->name('booking.create');
Route::post('/book-a-repair', [Site\BookingController::class, 'store'])
    ->middleware('throttle:5,1')
    ->name('booking.store');
Route::get('/book-a-repair/thank-you', [Site\BookingController::class, 'thanks'])->name('booking.thanks');

Route::get('/contact', [Site\ContactController::class, 'create'])->name('contact.create');
Route::post('/contact', [Site\ContactController::class, 'store'])
    ->middleware('throttle:5,1')
    ->name('contact.store');

/*
|--------------------------------------------------------------------------
| Admin area
|--------------------------------------------------------------------------
| Separate boundary: everything except login requires an active user holding a role.
| Individual routes are further gated by permission through the `can:` middleware.
*/
Route::prefix('admin')->name('admin.')->group(function () {
    Route::get('login', [Admin\LoginController::class, 'show'])->name('login');
    Route::post('login', [Admin\LoginController::class, 'login'])->name('login.attempt');

    Route::middleware(EnsureStaff::class)->group(function () {
        Route::post('logout', [Admin\LoginController::class, 'logout'])->name('logout');
        Route::get('/', Admin\DashboardController::class)->name('dashboard');

        // Services
        Route::get('services', [Admin\ServiceController::class, 'index'])->middleware('can:view services')->name('services.index');
        Route::get('services/create', [Admin\ServiceController::class, 'create'])->middleware('can:create services')->name('services.create');
        Route::post('services', [Admin\ServiceController::class, 'store'])->middleware('can:create services')->name('services.store');
        Route::get('services/{service}/edit', [Admin\ServiceController::class, 'edit'])->middleware('can:edit services')->name('services.edit');
        Route::put('services/{service}', [Admin\ServiceController::class, 'update'])->middleware('can:edit services')->name('services.update');
        Route::delete('services/{service}', [Admin\ServiceController::class, 'destroy'])->middleware('can:delete services')->name('services.destroy');

        // FAQs
        Route::get('faqs', [Admin\FaqController::class, 'index'])->middleware('can:view faqs')->name('faqs.index');
        Route::get('faqs/create', [Admin\FaqController::class, 'create'])->middleware('can:create faqs')->name('faqs.create');
        Route::post('faqs', [Admin\FaqController::class, 'store'])->middleware('can:create faqs')->name('faqs.store');
        Route::get('faqs/{faq}/edit', [Admin\FaqController::class, 'edit'])->middleware('can:edit faqs')->name('faqs.edit');
        Route::put('faqs/{faq}', [Admin\FaqController::class, 'update'])->middleware('can:edit faqs')->name('faqs.update');
        Route::delete('faqs/{faq}', [Admin\FaqController::class, 'destroy'])->middleware('can:delete faqs')->name('faqs.destroy');

        // Microsoldering training applications
        Route::get('training-applications', [Admin\TrainingApplicationController::class, 'index'])->middleware('can:view training applications')->name('training-applications.index');
        Route::get('training-applications/{trainingApplication}', [Admin\TrainingApplicationController::class, 'show'])->middleware('can:view training applications')->name('training-applications.show');
        Route::put('training-applications/{trainingApplication}', [Admin\TrainingApplicationController::class, 'update'])->middleware('can:manage training applications')->name('training-applications.update');

        // Team members
        Route::get('team-members', [Admin\TeamMemberController::class, 'index'])->middleware('can:manage team')->name('team-members.index');
        Route::get('team-members/create', [Admin\TeamMemberController::class, 'create'])->middleware('can:manage team')->name('team-members.create');
        Route::post('team-members', [Admin\TeamMemberController::class, 'store'])->middleware('can:manage team')->name('team-members.store');
        Route::get('team-members/{teamMember}/edit', [Admin\TeamMemberController::class, 'edit'])->middleware('can:manage team')->name('team-members.edit');
        Route::put('team-members/{teamMember}', [Admin\TeamMemberController::class, 'update'])->middleware('can:manage team')->name('team-members.update');
        Route::delete('team-members/{teamMember}', [Admin\TeamMemberController::class, 'destroy'])->middleware('can:manage team')->name('team-members.destroy');

        // Legal pages
        Route::get('legal-pages', [Admin\LegalPageController::class, 'index'])->middleware('can:manage legal pages')->name('legal-pages.index');
        Route::get('legal-pages/{page}/edit', [Admin\LegalPageController::class, 'edit'])->middleware('can:manage legal pages')->name('legal-pages.edit');
        Route::put('legal-pages/{page}', [Admin\LegalPageController::class, 'update'])->middleware('can:manage legal pages')->name('legal-pages.update');

        // Website settings
        Route::get('settings', [Admin\SettingsController::class, 'edit'])->middleware('can:manage settings')->name('settings.edit');
        Route::put('settings', [Admin\SettingsController::class, 'update'])->middleware('can:manage settings')->name('settings.update');

        // Bookings
        Route::get('bookings', [Admin\BookingController::class, 'index'])->middleware('can:view bookings')->name('bookings.index');
        Route::get('bookings/{booking}', [Admin\BookingController::class, 'show'])->middleware('can:view bookings')->name('bookings.show');
        Route::post('bookings/{booking}/status', [Admin\BookingController::class, 'updateStatus'])->middleware('can:update bookings')->name('bookings.status');
        Route::post('bookings/{booking}/notes', [Admin\BookingController::class, 'addNote'])->middleware('can:update bookings')->name('bookings.notes');
        Route::post('bookings/{booking}/assign', [Admin\BookingController::class, 'assign'])->middleware('can:assign bookings')->name('bookings.assign');
    });
});
