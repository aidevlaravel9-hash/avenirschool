<?php

use App\Http\Controllers\Admin\AuthController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\EducationDetailController;
use App\Http\Controllers\Admin\FaqController;
use App\Http\Controllers\Admin\FacultyStaffController;
use App\Http\Controllers\Admin\GalleryImageController;
use App\Http\Controllers\Admin\NewsEventController;
use App\Http\Controllers\Admin\PhotoGalleryController;
use App\Http\Controllers\Admin\PrincipalMessageController;
use App\Http\Controllers\Admin\ProfileController;
use App\Http\Controllers\Admin\SliderController;
use App\Http\Controllers\Admin\TestimonialController;
use App\Http\Controllers\Admin\VideoGalleryController;
use App\Http\Controllers\Admin\AlumniController;
use App\Http\Controllers\Admin\BlogController;
use App\Http\Controllers\Admin\CampusController;
use App\Http\Controllers\Admin\CbseDisclosureController;
use App\Http\Controllers\Admin\InquiryController;
use App\Http\Controllers\Admin\MailSettingController;
use App\Http\Controllers\Admin\PageMetaController;
use App\Http\Controllers\Admin\SignatureProgramController;
use App\Http\Controllers\Frontend\FormController;
use App\Http\Controllers\Frontend\PageController;
use Illuminate\Support\Facades\Route;


/*
|--------------------------------------------------------------------------
| FRONT WEBSITE
|--------------------------------------------------------------------------
| Views: resources/views/frontend/pages/*.blade.php
| Assets: public/assets/*
*/

Route::get('/clear-cache', function () {
    Artisan::call('config:clear');
    Artisan::call('cache:clear');
    Artisan::call('config:cache');
    return '✅ Config and cache cleared successfully!';
});

// Pages that show data managed from the admin panel
Route::get('/', [PageController::class, 'home'])->name('home');
Route::get('/photo-gallery', [PageController::class, 'photoGallery'])->name('photo-gallery');
Route::get('/video-gallery', [PageController::class, 'videoGallery'])->name('video-gallery');
Route::get('/faqs', [PageController::class, 'faqs'])->name('faqs');
Route::get('/announcement', [PageController::class, 'announcement'])->name('announcement');
Route::get('/announcement/{slug}', [PageController::class, 'announcementShow'])->name('announcement.show');
Route::get('/director', [PageController::class, 'director'])->name('director');
Route::get('/faculty', [PageController::class, 'faculty'])->name('faculty');
Route::get('/alumini', [PageController::class, 'alumni'])->name('alumini');
Route::get('/terms-conditions', [PageController::class, 'contentPage'])->defaults('key', 'terms-and-conditions')->name('terms-and-conditions');
Route::get('/privacy-policy', [PageController::class, 'contentPage'])->defaults('key', 'privacy-policy')->name('privacy-policy');
Route::get('/campus', [PageController::class, 'campus'])->name('campus');
Route::get('/cbsc', [PageController::class, 'cbse'])->name('cbsc');
Route::get('/blog', [PageController::class, 'blog'])->name('blog');
Route::get('/blog/{slug}', [PageController::class, 'blogShow'])->name('blog.show');
Route::get('/blog-detail', fn () => redirect()->route('blog'))->name('blog-detail');   // old static detail page

Route::post('/admission-popup/store',[FormController::class, 'admissionApplication_popup'])->middleware('throttle:5,1')->name('admission.popup.store');

// Website forms (AJAX + SweetAlert; also work without JavaScript)
Route::post('/admission-inquiry', [FormController::class, 'admissionInquiry'])->middleware('throttle:10,1')->name('form.admission-inquiry');
Route::post('/apply-admission', [FormController::class, 'admissionApplication'])->middleware('throttle:10,1')->name('form.apply-admission');
Route::post('/contact-us', [FormController::class, 'contact'])->middleware('throttle:10,1')->name('form.contact');
Route::post('/schedule-visit', [FormController::class, 'visit'])->middleware('throttle:10,1')->name('form.schedule-visit');
Route::post('/career', [FormController::class, 'career'])->middleware('throttle:10,1')->name('career-submit');

// Static pages (URL => view name in resources/views/frontend/pages)
$staticPages = [
    'our-story',
    'vision-mission',
    'why-choose',
    'accreditations-affiliations',
    'academic-approach',
    'curriculum-overview',
    'pre-primary',
    'primary-middle',
    'secondary',
    'senior-secondary',
    'signature-program',
    'criteria-process',
    'admission-enquiry',
    'apply-admission',
    'schedule-visit',
    'contact-us',
    'announcement-detail',
    'career',
];

foreach ($staticPages as $page) {
    Route::get('/' . $page, [PageController::class, 'page'])
        ->defaults('page', $page)
        ->name($page);
}

// Old links (index.php, our-story.php, criteria&process.php ...) -> new clean URLs
Route::get('/{old}.php', function (string $old) {
    $old = str_replace('&', '-', $old);

    return $old === 'index'
        ? redirect('/', 301)
        : redirect('/' . $old, 301);
})->where('old', '[A-Za-z0-9&_-]+');

/*
|--------------------------------------------------------------------------
| ADMIN PANEL
|--------------------------------------------------------------------------
*/

// /admin -> dashboard (or login if not signed in)
Route::get('/admin', fn() => redirect()->route('admin.dashboard'));

/*
| Admin login  (the route MUST be named "login" so Laravel can send
| logged-out visitors here automatically)
*/
Route::get('/admin/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/admin/login', [AuthController::class, 'login'])->name('admin.login.submit');

/*
| Admin panel (login required)
*/
Route::prefix('admin')->name('admin.')->middleware('auth')->group(function () {

    Route::post('logout', [AuthController::class, 'logout'])->name('logout');
    Route::get('dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // Profile + change password
    Route::get('profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::put('profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::put('profile/password', [ProfileController::class, 'updatePassword'])->name('profile.password');

    // Sliders (image or video URL)
    Route::resource('sliders', SliderController::class)->except('show');

    // Principal message (single record)
    Route::get('principal-message', [PrincipalMessageController::class, 'edit'])->name('principal.edit');
    Route::put('principal-message', [PrincipalMessageController::class, 'update'])->name('principal.update');

    // Photo gallery (album) + multiple image upload
    Route::resource('photo-galleries', PhotoGalleryController::class)->except('show');
    Route::get('photo-galleries/{photoGallery}/images', [GalleryImageController::class, 'index'])->name('photo-galleries.images.index');
    Route::post('photo-galleries/{photoGallery}/images', [GalleryImageController::class, 'store'])->name('photo-galleries.images.store');
    Route::delete('gallery-images/{galleryImage}', [GalleryImageController::class, 'destroy'])->name('gallery-images.destroy');

    // Video gallery, FAQ, testimonials, news & events
    Route::resource('video-galleries', VideoGalleryController::class)->except('show');
    Route::resource('faqs', FaqController::class)->except('show');
    Route::resource('testimonials', TestimonialController::class)->except('show');
    Route::resource('news-events', NewsEventController::class)->except('show');
    Route::resource('education-details', EducationDetailController::class)->except('show');
    Route::resource('faculty-staff', FacultyStaffController::class)->except('show');

    // v2
    Route::resource('signature-programs', SignatureProgramController::class)->except('show');
    Route::resource('campuses', CampusController::class)->except('show')->parameters(['campuses' => 'campus']);
    Route::resource('cbse', CbseDisclosureController::class)->except('show')->parameters(['cbse' => 'cbse']);
    Route::resource('blogs', BlogController::class)->except('show');

    // Website form submissions (list / view / delete)
    Route::get('inquiries/{type}', [InquiryController::class, 'index'])->name('inquiries.index');
    Route::get('inquiries/{type}/{id}', [InquiryController::class, 'show'])->whereNumber('id')->name('inquiries.show');
    Route::delete('inquiries/{type}/{id}', [InquiryController::class, 'destroy'])->whereNumber('id')->name('inquiries.destroy');

    // v3
    Route::resource('alumni', AlumniController::class)->except('show')->parameters(['alumni' => 'alumnus']);
    Route::get('career-applications/{id}/cv', [InquiryController::class, 'cv'])->whereNumber('id')->name('career.cv');
    Route::get('page-seo', [PageMetaController::class, 'index'])->name('page-metas.index');
    Route::get('page-seo/{pageMeta}/edit', [PageMetaController::class, 'edit'])->name('page-metas.edit');
    Route::put('page-seo/{pageMeta}', [PageMetaController::class, 'update'])->name('page-metas.update');

    // Mail settings + test mail
    Route::get('mail-settings', [MailSettingController::class, 'edit'])->name('mail-settings.edit');
    Route::put('mail-settings', [MailSettingController::class, 'update'])->name('mail-settings.update');
    Route::post('mail-settings/test', [MailSettingController::class, 'test'])->name('mail-settings.test');
    
    Route::get('page-seo-setting', [PageMetaController::class, 'index_seo'])->name('page-seo-setting.index');
    Route::get('page-seo-setting/{id}/edit', [PageMetaController::class, 'edit_seo'])->name('page-seo-setting.edit');
    Route::put('page-seo-setting/{id}', [PageMetaController::class, 'update_seo'])->name('page-seo-setting.update');
});
