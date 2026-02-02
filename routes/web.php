<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\FeedbackController;
use App\Http\Controllers\Admin\FeedbackController as AdminFeedbackController;

use Illuminate\Support\Facades\Route;
use App\Models\Feedback;

Route::get('/', function () {
    return view('welcome');
});
/*
|--------------------------------------------------------------------------
| Dashboard (Admin + User)
|--------------------------------------------------------------------------
*/
// Route::get('/dashboard', function () {

//     $feedbacks = [];

//     if (auth()->check() && auth()->user()->role === 'admin') {
//         $feedbacks = Feedback::with('user')->latest()->get();
//     }

//     return view('dashboard', compact('feedbacks'));

// })->middleware(['auth'])->name('dashboard');

Route::get('/dashboard', function () {

    \Log::info('Route hit');

    if (auth()->check()) {
        \Log::info('User is logged in');
        \Log::info('User role: ' . auth()->user()->role);
    }

    $feedbacks = [];
        $user = auth()->user(); 

    if (auth()->user()->role === 'admin') {
        \Log::info('Admin detected');
        $feedbacks = \App\Models\Feedback::with('user')->latest()->get();
    } else {
        \Log::info('Not admin');
        $feedbacks = \App\Models\Feedback::where('user_id', $user->id)->latest()->get();
    }

    return view('dashboard', compact('feedbacks'));

})->middleware(['auth'])->name('dashboard');

/*
|--------------------------------------------------------------------------
| Profile Routes
|--------------------------------------------------------------------------
*/
Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    // Feedback routes (User)
    Route::get('/feedback/create', [FeedbackController::class, 'create'])->name('feedback.create');
    Route::post('/feedback/store', [FeedbackController::class, 'store'])->name('feedback.store');
    Route::get('/feedback', [FeedbackController::class, 'index'])->name('feedback.index');

     // New Edit/Update routes for User
    Route::get('/feedback/{id}/edit', [FeedbackController::class, 'edit'])->name('feedback.edit');
    Route::put('/feedback/{id}', [FeedbackController::class, 'update'])->name('feedback.update');
});

/*
|--------------------------------------------------------------------------
| Admin Routes
|--------------------------------------------------------------------------
*/
Route::prefix('admin')->middleware(['auth', 'admin'])->group(function () {
    Route::get('/dashboard', [AdminController::class, 'index'])->name('admin.dashboard');

    Route::get('/feedbacks', [FeedbackController::class, 'adminIndex'])
        ->name('admin.feedback.index');

    // Route::post('/feedbacks/{id}/status', [FeedbackController::class, 'updateStatus'])
    //     ->name('admin.feedback.updateStatus');
     // Change FeedbackController::class to AdminFeedbackController::class
    Route::post('/feedbacks/{id}/status', [AdminFeedbackController::class, 'updateStatus'])
        ->name('admin.feedback.updateStatus');
});

require __DIR__.'/auth.php';
