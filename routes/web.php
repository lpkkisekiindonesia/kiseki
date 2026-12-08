<?php
use Illuminate\Support\Facades\Route;

use App\Http\Controllers\PageController;
use App\Http\Controllers\Admin\GalleryController;
use App\Http\Controllers\Admin\AchievementController;
use App\Http\Controllers\Admin\ArticleController as AdminArticleController;
use App\Http\Controllers\Admin\RegistrationController as AdminRegistrationController;
use App\Http\Controllers\ArticleController;
use App\Http\Controllers\RegistrationController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\VerificationController;

// Public Routes
Route::get('/', [PageController::class, 'home'])->name('home');
Route::get('/about', [PageController::class, 'about'])->name('about');
Route::get('/staff', [PageController::class, 'teachers'])->name('staff');
Route::get('/programs', [PageController::class, 'programs'])->name('programs');
Route::get('/gallery', [PageController::class, 'gallery'])->name('gallery');
Route::get('/gallery/{id}', [PageController::class, 'showGallery'])->name('gallery.show');
Route::get('/achievements', [PageController::class, 'achievements'])->name('achievements');
Route::get('/contact', [PageController::class, 'contact'])->name('contact');
Route::post('/contact', [PageController::class, 'submitContact'])->name('contact.submit')->middleware('throttle:3,1');
Route::get('/loker', [PageController::class, 'loker'])->name('loker');

Route::get('/pendaftaran', [RegistrationController::class, 'create'])->name('register');
Route::post('/pendaftaran', [RegistrationController::class, 'store'])->name('register.store')->middleware('throttle:3,1');

Route::get('/berita', [ArticleController::class, 'index'])->name('articles.index');
Route::get('/berita/{slug}', [ArticleController::class, 'show'])->name('articles.show');

Route::get('/sitemap.xml', [PageController::class, 'sitemap'])->name('sitemap');

Route::get('lang/{locale}', function ($locale) {
    if (in_array($locale, ['id', 'ja'])) {
        session()->put('locale', $locale);
    }
    return redirect()->back();
})->name('lang.switch');

// Auth Routes
Route::get('/login', [LoginController::class, 'showLoginForm'])->name('login')->middleware('guest');
Route::post('/login', [LoginController::class, 'login'])->name('login.post')->middleware(['guest', 'throttle:5,1']);
Route::post('/logout', [LoginController::class, 'logout'])->name('logout')->middleware('auth');

// Email Verification Routes
Route::get('/email/verify', [VerificationController::class, 'notice'])->middleware('auth')->name('verification.notice');
Route::get('/email/verify/{id}/{hash}', [VerificationController::class, 'verify'])->middleware(['auth', 'signed'])->name('verification.verify');
Route::post('/email/verification-notification', [VerificationController::class, 'send'])->middleware(['auth', 'throttle:6,1'])->name('verification.send');

// Admin Routes (Proteksi dengan Auth & Verified)
Route::prefix('admin')->name('admin.')->middleware(['auth', 'verified'])->group(function () {
    Route::get('/', function () {
        return redirect()->route('admin.dashboard');
    })->name('index');
    Route::get('/dashboard', function () {
        $todayVisitors = 0;
        $totalVisitors = 0;
        $totalHits = 0;
        $visitorDays = [];
        $visitorUniqueData = [];
        $visitorHitsData = [];

        try {
            if (!\Illuminate\Support\Facades\Schema::hasTable('visitors')) {
                \Illuminate\Support\Facades\Schema::create('visitors', function (\Illuminate\Database\Schema\Blueprint $table) {
                    $table->id();
                    $table->string('ip_address');
                    $table->date('visit_date');
                    $table->integer('hits')->default(1);
                    $table->timestamps();
                });
            }

            $todayVisitors = \App\Models\Visitor::where('visit_date', today()->toDateString())->count();
            $totalVisitors = \App\Models\Visitor::distinct('ip_address')->count('ip_address');
            $totalHits = \App\Models\Visitor::sum('hits');

            $startDate = now()->subDays(13)->toDateString();
            $recentVisitors = \App\Models\Visitor::where('visit_date', '>=', $startDate)
                ->selectRaw('visit_date, COUNT(id) as unique_visitors, SUM(hits) as total_hits')
                ->groupBy('visit_date')
                ->orderBy('visit_date', 'asc')
                ->get()
                ->keyBy(function ($item) {
                    return is_string($item->visit_date) ? $item->visit_date : $item->visit_date->toDateString();
                });

            for ($i = 13; $i >= 0; $i--) {
                $day = now()->subDays($i);
                $dayStr = $day->toDateString();
                $visitorDays[] = $day->format('d M');
                $visitorUniqueData[] = isset($recentVisitors[$dayStr]) ? (int) $recentVisitors[$dayStr]->unique_visitors : 0;
                $visitorHitsData[] = isset($recentVisitors[$dayStr]) ? (int) $recentVisitors[$dayStr]->total_hits : 0;
            }
        } catch (\Throwable $e) {
            \Illuminate\Support\Facades\Log::warning('Dashboard visitors stats notice: ' . $e->getMessage());
        }

        return view('admin.dashboard', compact(
            'todayVisitors',
            'totalVisitors',
            'totalHits',
            'visitorDays',
            'visitorUniqueData',
            'visitorHitsData'
        ));
    })->name('dashboard');

    Route::resource('gallery', GalleryController::class);
    Route::resource('achievements', AchievementController::class);
    Route::resource('articles', AdminArticleController::class);
    Route::resource('lokers', \App\Http\Controllers\Admin\LokerController::class);
    Route::resource('testimonials', \App\Http\Controllers\Admin\TestimonialController::class);
    Route::get('registrations/export', [AdminRegistrationController::class, 'export'])->name('registrations.export');
    Route::get('registrations', [AdminRegistrationController::class, 'index'])->name('registrations.index');
    Route::delete('registrations/{registration}', [AdminRegistrationController::class, 'destroy'])->name('registrations.destroy');

    Route::get('contacts', [\App\Http\Controllers\Admin\ContactController::class, 'index'])->name('contacts.index');
    Route::delete('contacts/{contact}', [\App\Http\Controllers\Admin\ContactController::class, 'destroy'])->name('contacts.destroy');

    Route::post('run-migrations', function () {
        try {
            \Illuminate\Support\Facades\Artisan::call('migrate', ['--force' => true]);
            $output = \Illuminate\Support\Facades\Artisan::output();
            \Illuminate\Support\Facades\Artisan::call('view:clear');
            \Illuminate\Support\Facades\Artisan::call('cache:clear');
            \Illuminate\Support\Facades\Artisan::call('config:clear');
            return redirect()->route('admin.dashboard')->with('success', 'Migrasi database berhasil dijalankan! ' . ($output ? trim($output) : 'Semua tabel sudah up-to-date.'));
        } catch (\Throwable $e) {
            return redirect()->route('admin.dashboard')->with('error', 'Gagal menjalankan migrasi: ' . $e->getMessage());
        }
    })->name('run.migrations');
});
