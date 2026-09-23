<?php

use App\Http\Controllers\CivicController;
use App\Http\Controllers\LeaderController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\BeritaController;
use App\Http\Controllers\JoditController;
use App\Http\Controllers\PartnerController;
use App\Http\Controllers\ProgramController;
use App\Http\Controllers\OtherPublicationController;
use App\Http\Controllers\PublicationTypeController;
use App\Http\Controllers\PublicationSubprogramController;
use App\Http\Controllers\GalleryController;
use App\Http\Controllers\AdminPengurusController;
use App\Http\Controllers\AdController;
use App\Models\User;
use Illuminate\Support\Facades\Route;

// Route::get('/', function () {
//     return view('welcome');
// });

// Login User
Route::get('/login', [UserController::class, 'viewLogin'])->name('viewLogin');
Route::post('/login', [UserController::class, 'login'])->name('login');
Route::get('/logout', [UserController::class, 'logout'])->name('logout');

// Admin Dashboard
// Route::get('/admin', [UserController::class, 'dashboard'])->name('viewDashboard');
Route::prefix('/admin')->middleware('admin')->group(function () {
    Route::controller(BeritaController::class)->group(function () {
        Route::get('/', 'viewDashboard')->name('viewDashboard');
        Route::get('/berita', 'viewBerita')->name('viewBerita');
        Route::get('/tambah-berita', 'viewTambahBerita')->name('viewTambahBerita');
        Route::post('/tambah-berita/add', 'tambahBerita')->name('tambahBerita');
        Route::get('/edit-berita/{id}', 'viewEditBerita')->name('viewEditBerita');
        Route::put('/edit-berita/{id}', 'updateBerita')->name('updateBerita');
        Route::get('/hapus-berita/{id}', 'hapusBerita')->name('hapusBerita');
    });

    Route::controller(PartnerController::class)->group(function () {
        Route::get('/partners', 'viewPartners')->name('viewPartners');
        Route::get('/partners/tambah', 'viewTambahPartner')->name('viewTambahPartner');
        Route::post('/partners/tambah/add', 'tambahPartner')->name('tambahPartner');
        Route::get('/partners/edit/{id}', 'viewEditPartner')->name('viewEditPartner');
        Route::put('/partners/edit/{id}', 'updatePartner')->name('updatePartner');
        Route::get('/partners/hapus/{id}', 'hapusPartner')->name('hapusPartner');
    });

    Route::controller(ProgramController::class)->group(function () {
        Route::get('/programs', 'viewPrograms')->name('viewPrograms');
        Route::get('/programs/tambah', 'viewTambahProgram')->name('viewTambahProgram');
        Route::post('/programs/tambah/add', 'tambahProgram')->name('tambahProgram');
        Route::get('/programs/edit/{id}', 'viewEditProgram')->name('viewEditProgram');
        Route::put('/programs/edit/{id}', 'updateProgram')->name('updateProgram');
        Route::get('/programs/hapus/{id}', 'hapusProgram')->name('hapusProgram');
    });

    Route::get('/publications/analytics', [OtherPublicationController::class, 'analytics'])->name('publications.analytics');
    Route::get('/publications/downloads/{id}', [OtherPublicationController::class, 'viewLeads'])->name('publications.downloads');
    Route::resource('/publications', OtherPublicationController::class);
    Route::resource('/publication-types', PublicationTypeController::class);
    Route::resource('/publication-subprograms', PublicationSubprogramController::class);
    Route::resource('/galleries', GalleryController::class, ['as' => 'admin']);
    Route::resource('/teams', AdminPengurusController::class, ['as' => 'admin']);
    Route::post('/ads/toggle-status/{id}', [AdController::class, 'toggleStatus'])->name('admin.ads.toggleStatus');
    Route::resource('/ads', AdController::class, ['as' => 'admin']);

    // AI Assistant Routes (OpenRouter & Gemini)
    Route::controller(\App\Http\Controllers\Admin\AiController::class)->prefix('ai')->name('admin.ai.')->group(function () {
        Route::post('/generate', 'generate')->name('generate');
        Route::post('/translate', 'translate')->name('translate');
        Route::get('/settings', 'getSettings')->name('settings.get');
        Route::post('/settings', 'saveSettings')->name('settings.save');
        Route::post('/test', 'test')->name('test');
    });
});

Route::post('/jodit/upload', [JoditController::class, 'upload'])->name('jodit.upload');

// Route::prefix('admin')->middleware('auth')->group(function () {

// Route::resource('berita', BeritaController::class);

//     Route::post(
//         '/jodit/upload',
//         [JoditController::class, 'upload']
//     )->name('jodit.upload');
// });

Route::prefix('/')->controller(UserController::class)->group(function () {
    Route::get('/', 'index')->name('viewHome');
    Route::get('/tentang-kami', 'tentangKami')->name('viewTentangKami');
    Route::get('/tim', 'tim')->name('viewTim');
    Route::get('/galeri', 'galeri')->name('viewGaleri');
    Route::get('/publikasi', 'publikasi')->name('viewPublikasi');
    Route::get('/kontak-kami', 'kontakKami')->name('viewKontakKami');
    Route::get('/publikasi/{slug}', 'viewDetailPublikasi')->name('viewDetailPublikasi');
    Route::post('/publikasi/download/{id}', 'downloadPublication')->name('downloadPublication');
    Route::post('/cookie-consent/log', 'logCookieConsent')->name('logCookieConsent');
    Route::get('/lang/{locale}', 'switchLanguage')->name('switchLanguage');
    Route::get('/alumni', 'alumni')->name('viewAlumni');
    Route::post('/ads/log-view/{id}', 'logAdView')->name('ads.logView');
    Route::post('/ads/log-click/{id}', 'logAdClick')->name('ads.logClick');

    // Program Kami routes
    // Route::get('/green-leadership', 'greenLeadership')->name('viewGreenLeadership');
    Route::get('/civic-education', 'civicEducation')->name('viewCivicEducation');
    Route::get('/you-rings', 'youRings')->name('viewYouRings');
    Route::get('/green-youth-movement', 'greenYouthMovement')->name('viewGreenYouthMovement');
    Route::get('/green-public-interest-lawyer', 'greenPublicInterestLawyer')->name('viewGreenPublicInterestLawyer');
    Route::get('/laboratorium-keadilan-sosial', 'laboratoriumKeadilanSosial')->name('viewLaboratoriumKeadilanSosialDanEkologis');
    Route::get('/jurnal-peradaban-hijau', 'jurnalPeradabanHijau')->name('viewJurnalPeradabanHijau');
});

// Program GLI
Route::prefix('/green-leadership')->controller(LeaderController::class)->group(function () {
    Route::get('/', 'viewGLI')->name('viewGreenLeadership');
    Route::get('/berita', 'viewAllBeritaGLI')->name('viewAllBeritaGLI');
    // Route::get('/berita/{slug}', 'viewBeritaGLI')->name('viewBeritaGLI');
    Route::get('/berita/{slug}', 'viewDetailBerita')->name('viewDetailBerita');
    Route::get('/tim', 'viewTimGLI')->name('viewTimGLI');
});

// Program Civic Education
Route::prefix('/civic-education')->controller(CivicController::class)->group(function () {
    Route::get('/', 'viewCivic')->name('viewCivicEducation');
    Route::get('/berita', 'viewAllBeritaCivic')->name('viewAllBeritaCivic');
    Route::get('/berita/{slug}', 'viewDetailBeritaCivic')->name('viewDetailBeritaCivic');
    Route::get('/tim', 'viewTimCivic')->name('viewTimCivic');
});

Route::get('/sitemap.xml', [UserController::class, 'sitemap'])->name('sitemap');

Route::get('/contoh', function () {
    return view('contoh');
});
