<?php

use App\Http\Controllers\Admin;
use App\Http\Controllers\Front;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Front-office
|--------------------------------------------------------------------------
*/
Route::get('/', [Front\HomeController::class, 'index'])->name('home');

Route::redirect('/a-propos', '/pages/a-propos', 301)->name('about.index');
Route::redirect('/a-propos/notre-histoire', '/pages/notre-histoire', 301)->name('about.history');
Route::redirect('/a-propos/mission-vision-valeurs', '/pages/a-propos#mission', 301)->name('about.mission');
Route::redirect('/a-propos/organisation', '/pages/a-propos#organisation', 301)->name('about.organisation');

Route::get('/formations', [Front\FormationController::class, 'index'])->name('formations.index');
Route::post('/formations/{formation}/inscription', [Front\FormationRegistrationController::class, 'store'])->name('formations.registration.store')->middleware('throttle:10,1');
Route::get('/formations/{formation}', [Front\FormationController::class, 'show'])->name('formations.show');

Route::get('/programmes', [Front\ProgramController::class, 'index'])->name('programs.index');
Route::redirect('/programmes/concours-deloquence', '/programmes/concours-idees-entrepreneuriales', 301);
Route::redirect('/programmes/dictee-pgl-benin', '/dictee-pgl', 301);
Route::get('/programmes/{program}', [Front\ProgramController::class, 'show'])->name('programs.show');
Route::post('/dictee-pgl/inscription', [Front\DicteeController::class, 'store'])->name('dictee.registration.store')->middleware('throttle:10,1');
Route::get('/dictee-pgl', [Front\ProgramController::class, 'dictee'])->name('dictee');

Route::get('/realisations', [Front\ProjectController::class, 'index'])->name('projects.index');
Route::get('/realisations/{project}', [Front\ProjectController::class, 'show'])->name('projects.show');

Route::get('/actualites', [Front\PostController::class, 'index'])->name('posts.index');
Route::get('/actualites/{post}', [Front\PostController::class, 'show'])->name('posts.show');

Route::get('/evenements', [Front\EventController::class, 'index'])->name('events.index');
Route::get('/evenements/{event}', [Front\EventController::class, 'show'])->name('events.show');

Route::get('/mediatheque', [Front\MediaController::class, 'index'])->name('media.index');
Route::get('/mediatheque/albums/{album}', [Front\MediaController::class, 'album'])->name('media.album');
Route::get('/documents/{media}/telecharger', [Front\ProjectController::class, 'download'])->name('media.download');

Route::redirect('/nous-soutenir', '/pages/nous-soutenir', 301)->name('support');
Route::get('/nous-rejoindre', [Front\SupportController::class, 'join'])->name('join');
Route::get('/bibliographie', [Front\PageController::class, 'bibliography'])->name('bibliography');
Route::redirect('/bibliographie-du-president', '/bibliographie', 301);
Route::get('/test', [Front\TestController::class, 'show'])->name('test.show');
Route::post('/test', [Front\TestController::class, 'store'])->name('test.store')->middleware('throttle:10,1');
Route::get('/anciens-laureats-test-tauf', [Front\TestController::class, 'alumni'])->name('test.alumni');
Route::post('/anciens-laureats-test-tauf', [Front\TestController::class, 'storeAlumni'])->name('test.alumni.store')->middleware('throttle:10,1');

Route::get('/contact', [Front\ContactController::class, 'show'])->name('contact');
Route::post('/contact', [Front\ContactController::class, 'store'])->name('contact.store')->middleware('throttle:10,1');
Route::post('/newsletter', [Front\NewsletterController::class, 'store'])->name('newsletter.store')->middleware('throttle:10,1');

Route::redirect('/mentions-legales', '/pages/mentions-legales', 301)->name('legal');
Route::redirect('/politique-de-confidentialite', '/pages/politique-de-confidentialite', 301)->name('privacy');
Route::redirect('/faq', '/pages/faq', 301)->name('faq');

Route::get('/sitemap.xml', [Front\SitemapController::class, 'index'])->name('sitemap');
Route::get('/robots.txt', [Front\SitemapController::class, 'robots'])->name('robots');

Route::get('/pages/a-propos', [Front\AboutController::class, 'index'])->name('pages.about');
Route::get('/pages/nous-soutenir', [Front\SupportController::class, 'index'])->name('pages.support');
Route::redirect('/pages/nous-rejoindre', '/nous-rejoindre', 301)->name('pages.join');
Route::get('/pages/faq', [Front\PageController::class, 'faq'])->name('pages.faq');
Route::redirect('/pages/mission-vision-valeurs', '/pages/a-propos#mission', 301)->name('pages.mission');
Route::redirect('/pages/bibliographie-du-president', '/bibliographie', 301)->name('pages.bibliography-legacy');

Route::get('/pages/{page}', [Front\PageController::class, 'show'])->name('pages.show');

/*
|--------------------------------------------------------------------------
| Back-office (CMS)
|--------------------------------------------------------------------------
*/
Route::prefix('admin')->name('admin.')->group(function () {
    Route::get('login', [Admin\AuthController::class, 'showLogin'])->name('login');
    Route::post('login', [Admin\AuthController::class, 'login'])->name('login.post');
    Route::post('logout', [Admin\AuthController::class, 'logout'])->name('logout');

    Route::middleware('admin')->group(function () {
        Route::get('/', [Admin\DashboardController::class, 'index'])->name('dashboard');

        Route::resource('posts', Admin\PostController::class)->except('show');
        Route::resource('categories', Admin\CategoryController::class)->except('show');
        Route::resource('programs', Admin\ProgramController::class)->except('show');
        Route::resource('formations', Admin\FormationController::class)->except('show');
        Route::resource('projects', Admin\ProjectController::class)->except('show');
        Route::resource('events', Admin\EventController::class)->except('show');
        Route::resource('albums', Admin\AlbumController::class)->except('show');
        Route::get('media/library', [Admin\MediaController::class, 'library'])->name('media.library');
        Route::resource('media', Admin\MediaController::class)->except('show');
        Route::resource('partners', Admin\PartnerController::class)->except('show');
        Route::resource('testimonials', Admin\TestimonialController::class)->except('show');
        Route::resource('slides', Admin\SlideController::class)->except('show');
        Route::resource('team', Admin\TeamController::class)->except('show');
        Route::resource('stats', Admin\StatController::class)->except('show');
        Route::resource('pages', Admin\PageController::class)->except('show');

        Route::get('messages', [Admin\MessageController::class, 'index'])->name('messages.index');
        Route::get('messages/{message}', [Admin\MessageController::class, 'show'])->name('messages.show');
        Route::delete('messages/{message}', [Admin\MessageController::class, 'destroy'])->name('messages.destroy');

        Route::get('subscribers', [Admin\SubscriberController::class, 'index'])->name('subscribers.index');
        Route::delete('subscribers/{subscriber}', [Admin\SubscriberController::class, 'destroy'])->name('subscribers.destroy');
        Route::get('subscribers/export', [Admin\SubscriberController::class, 'export'])->name('subscribers.export');

        Route::get('test-registrations', [Admin\TestRegistrationController::class, 'index'])->name('test-registrations.index');
        Route::get('test-registrations/export', [Admin\TestRegistrationController::class, 'export'])->name('test-registrations.export');
        Route::get('test-registrations/{testRegistration}', [Admin\TestRegistrationController::class, 'show'])->name('test-registrations.show');
        Route::patch('test-registrations/{testRegistration}/payment', [Admin\TestRegistrationController::class, 'updatePayment'])->name('test-registrations.payment');
        Route::delete('test-registrations/{testRegistration}', [Admin\TestRegistrationController::class, 'destroy'])->name('test-registrations.destroy');

        Route::get('dictee-registrations', [Admin\DicteeRegistrationController::class, 'index'])->name('dictee-registrations.index');
        Route::get('dictee-registrations/export', [Admin\DicteeRegistrationController::class, 'export'])->name('dictee-registrations.export');
        Route::get('dictee-registrations/{dicteeRegistration}', [Admin\DicteeRegistrationController::class, 'show'])->name('dictee-registrations.show');
        Route::patch('dictee-registrations/{dicteeRegistration}/payment', [Admin\DicteeRegistrationController::class, 'updatePayment'])->name('dictee-registrations.payment');
        Route::delete('dictee-registrations/{dicteeRegistration}', [Admin\DicteeRegistrationController::class, 'destroy'])->name('dictee-registrations.destroy');

        Route::get('formation-registrations', [Admin\FormationRegistrationController::class, 'index'])->name('formation-registrations.index');
        Route::get('formation-registrations/export', [Admin\FormationRegistrationController::class, 'export'])->name('formation-registrations.export');
        Route::get('formation-registrations/{formationRegistration}', [Admin\FormationRegistrationController::class, 'show'])->name('formation-registrations.show');
        Route::patch('formation-registrations/{formationRegistration}/payment', [Admin\FormationRegistrationController::class, 'updatePayment'])->name('formation-registrations.payment');
        Route::delete('formation-registrations/{formationRegistration}', [Admin\FormationRegistrationController::class, 'destroy'])->name('formation-registrations.destroy');

        Route::get('settings', [Admin\SettingController::class, 'index'])->name('settings.index');
        Route::put('settings', [Admin\SettingController::class, 'update'])->name('settings.update');

        Route::get('profile', [Admin\ProfileController::class, 'edit'])->name('profile.edit');
        Route::put('profile', [Admin\ProfileController::class, 'update'])->name('profile.update');

        Route::middleware('superadmin')->group(function () {
            Route::resource('users', Admin\UserController::class)->except('show');
        });
    });
});
