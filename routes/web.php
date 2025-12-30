<?php

use App\Http\Controllers\AboutController;
use App\Http\Controllers\admin\EventController as AdminEventController;
use App\Http\Controllers\admin\RequestIdController;
use App\Http\Controllers\AnnoucmentController;
use App\Http\Controllers\ContactController;
use App\Http\Controllers\EventController;
use App\Http\Controllers\MinistryController;
use App\Http\Controllers\NewsletterController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\StaffController;
use App\Http\Controllers\StoryController;
use App\Http\Controllers\SubscriptionController;
use App\Http\Controllers\VideoController;
use App\Http\Middleware\RoleMiddleware;
use App\Models\Carousel;
use App\Models\Event;
use App\Models\Newsletter;
use App\Models\RequestId;
use App\Models\Story;
use App\Models\Video;
use Barryvdh\DomPDF\Facade\Pdf;
use Carbon\Carbon;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    $events = Event::orderBy('start_date_time', 'asc')->take(3)->get()->map(function ($event) {
        $event->month_day_start = Carbon::parse($event->start_date_time)->format('F j');
        return $event;
    });

    $carousels = Carousel::all();
    $videos = Video::latest()->take(3)->get();
    $newsletters = Newsletter::latest()->take(3)->get();
    $stories = Story::latest()->orderBy('created_at', 'asc')->take(3)->get()->map(function ($story) {
        $story->month_day_start = Carbon::parse($story->created_at)->format('F j');
        return $story;
    });

    return view('index', compact('events', 'carousels', 'videos', 'stories', 'newsletters'));
})->name('home');

/* ---------------- PUBLIC PAGES ---------------- */

Route::get('about', [AboutController::class, 'index'])->name('about.index');
Route::get('about/vision-mission-values', [AboutController::class, 'vision_mission_values'])->name('vision_mission_values');
Route::get('about/history', [AboutController::class, 'history'])->name('history');
Route::get('about/what-we-believe', [AboutController::class, 'what_we_believe'])->name('what_we_believe');
Route::get('about/who-we-are', [AboutController::class, 'who_we_are'])->name('who_we_are');
Route::get('about/leadership', [AboutController::class, 'leadership'])->name('leadership');

Route::get('/donate', function () {
    return view('donate');
})->name('donate');

Route::get('/contact-us', [ContactController::class, 'create'])->name('contacts.create');
Route::post('/contacts', [ContactController::class, 'store'])->name('contacts.store');

Route::get('/events', [EventController::class, 'index'])->name('events.index');
Route::get('/events/{event:slug}', [EventController::class, 'show'])->name('events.show');

Route::get('/annoucments', [AnnoucmentController::class, 'index'])->name('annoucments.index');
Route::get('/annoucments/{annoucment}', [AnnoucmentController::class, 'show'])->name('annoucments.show');

Route::get('/videos', [VideoController::class, 'index'])->name('videos.index');
Route::get('/videos/{video:slug}', [VideoController::class, 'show'])->name('videos.show');

Route::get('/newsletters', [NewsletterController::class, 'index'])->name('newsletters.index');
Route::get('/newsletters/{newsletter:slug}', [NewsletterController::class, 'show'])->name('newsletters.show');

Route::get('/stories', [StoryController::class, 'index'])->name('stories.index');
Route::get('/stories/{story:slug}', [StoryController::class, 'show'])->name('stories.show');

Route::post('/subscibe', [SubscriptionController::class, 'store'])->name('subscribe');

/* ---------------- ADMIN AREA ---------------- */

Route::prefix('admin')->middleware('auth')->group(function () {

    Route::get('/', [App\Http\Controllers\admin\AdminController::class, 'index'])->name('admin.index');

    /* 🔹 STAFF REGISTRATION (NEW – SU-SMMS) */
    Route::post('/staff/register', [StaffController::class, 'store'])
        ->name('admin.staff.register');

    /* Existing admin routes remain untouched */
    Route::get('/staffs', [App\Http\Controllers\admin\StaffController::class, 'index'])->name('admin.staffs.index');
    Route::get('/staffs/create', [App\Http\Controllers\admin\StaffController::class, 'create'])->name('admin.staffs.create');
    Route::post('/staffs/store', [App\Http\Controllers\admin\StaffController::class, 'store'])->name('admin.staffs.store');

});

/* ---------------- AUTH & PROFILE ---------------- */

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__ . '/auth.php';
