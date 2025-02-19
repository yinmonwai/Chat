<?php

use App\Http\Controllers\AdminController;
use App\Http\Controllers\AnswerController;
use App\Http\Controllers\ChatController;
use App\Http\Controllers\ChildCategoryController;
use App\Http\Controllers\DashCardController;
use App\Http\Controllers\OptionController;
use App\Http\Controllers\ParentCategoryController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\SubCategoryController;
use App\Models\DashCard;
use Illuminate\Foundation\Application;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Storage;
use Inertia\Inertia;

Route::get('/', function () {
    return Inertia::render('Welcome', [
        'laravelVersion' => Application::VERSION,
        'phpVersion' => PHP_VERSION,
    ]);
});
Route::redirect('/', '/guest');

Route::get('/guest', function () {
    $message = session('message');
    $answer = session('answer');
    $dash_cards = DashCard::get();

    session()->forget(['message', 'answer']);
    // dd(
    //   [  'message' => $message,
    //     'answer' => $answer,
    //     'dash_cards' => $dash_cards,
    //     'canLogin' => Route::has('login'),
    //     'canRegister' => Route::has('register'),]
    // );
    return Inertia::render('Dashboard', [
        'message' => $message,
        'answer' => $answer,
        'dash_cards' => $dash_cards,
        'canLogin' => Route::has('login'),
        'canRegister' => Route::has('register'),
    ]);
})->name('guest');

Route::post('/dashboard', [ChatController::class, 'chat'])->name('send_msg');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::get('/password', [ProfileController::class, 'password'])->name('profile.password');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    //files
    Route::get('/file/{path}', function ($path) {
        if (Storage::path('upload/' . $path)) {
            return response()->file(Storage::path('upload/' . $path));
        } else {
            abort(404, 'File Not Found');
        }
    })->name('file')->where('path', '.*');

    Route::get('/dashboard', [ChatController::class, 'index'])->middleware('verified')->name('dashboard');
    Route::delete('/delete', [ChatController::class, 'delete_topic'])->name('del_topic');
    Route::patch('/update', [ChatController::class, 'update_topic'])->name('update_topic');

    //admin
    Route::resource('parent_category', ParentCategoryController::class); //1
    Route::resource('child_category', ChildCategoryController::class); //2
    Route::resource('sub_category', SubCategoryController::class); //3
    Route::resource('answer', AnswerController::class);
    Route::resource('dash_card', DashCardController::class);
    Route::resource('option', OptionController::class);
});


require __DIR__ . '/auth.php';
