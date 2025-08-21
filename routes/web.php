<?php

use App\Http\Middleware\Admin;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\MoodController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\MixerController;
use App\Http\Controllers\PianoController;
use App\Http\Controllers\TrackController;
use App\Http\Controllers\GuitarController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\InstrumentController;
use App\Http\Controllers\VocalController;

Route::get('/select-mood', [MoodController::class, 'index'])->name('select-mood')->middleware('auth');
Route::get('/mood/{id}/tracks', [TrackController::class, 'showMoodTracks'])->middleware('auth');
Route::post('/mixer', [MixerController::class, 'index'])->middleware('auth');

Route::post('/mixer/add-track', [MixerController::class, 'addTrack'])->name('mixer.addTrack')->middleware('auth');

// Save user tracks route
Route::post('/mix-tracks', [TrackController::class, 'saveUserTrack'])->middleware('auth')->name('mix-tracks.save');

// Save Mix Session Route
Route::post('/mix-sessions', [MixerController::class, 'saveMixSession'])->middleware('auth')->name('mix-sessions.save');

// Vocal Recording Routes
// User Mix Tracks Route
Route::get('/your-creations', [MixerController::class, 'userCreations'])->middleware('auth')->name('user.creations');

// Add Vocals to Mix Route
Route::get('/record-vocals/{mix_id}', [VocalController::class, 'recordForMix'])->middleware('auth')->name('record-vocals');
Route::post('/vocals', [VocalController::class, 'store'])->middleware('auth')->name('vocals.store');

// Render Vocals with Track Routes
Route::get('/render-vocals-track', [VocalController::class, 'renderWithTrack'])->middleware('auth')->name('render-vocals-track');
 
//Delete Routes for vocals and userMixes and userTracks

Route::delete('/mix/{id}', [MixerController::class, 'destroy'])->name('delete-mix')->middleware('auth');
Route::delete('/track/{id}', [TrackController::class, 'destroy'])->name('delete-track')->middleware('auth');
Route::delete('/vocal/{id}', [VocalController::class, 'destroy'])->name('delete-vocal')->middleware('auth');

// API Routes for Vocals and Tracks
Route::get('/api/user-vocals', [VocalController::class, 'getUserVocals'])->middleware('auth');
Route::get('/api/user-tracks', [VocalController::class, 'getUserTracks'])->middleware('auth');


// frontend
// Default landing page (optional)
Route::get('/', function () {
    return view('user.index');
})->name('user.index');

// Home Page (user/index.blade.php)
Route::get('/index', function () {
    return view('user.index');
})->name('home');

// About Page (user/about.blade.php)
Route::get('/about', function () {
    return view('user.about');
})->name('about');

// Event Page (user/event.blade.php)
Route::get('/event', function () {
    return view('user.event');
})->name('event');

// News / Blog Page (user/blog.blade.php)
Route::get('/blog', function () {
    return view('user.blog');
})->name('blog');

// Contact Page (user/contact.blade.php)
Route::get('/contact', function () {
    return view('user.contact');
})->name('contact');




Route::get('/admindashboard', [AdminController::class,'index'])->middleware( 'auth', 'Admin')->name('admindashboard');
Route::get('/admindashboard/blockuser/{id}', [UserController::class,'blockuser'])->middleware( 'auth', 'Admin')->name('blockuser');
Route::get('/admindashboard/deleteuser/{id}', [UserController::class,'deleteuser'])->middleware( 'auth', 'Admin')->name('deleteuser');
Route::get('/BlockedUser', [UserController::class,'BlockedUser'])->name('BlockedUser');

//Track Routes
Route::get('/admindashboard/addtrack', [TrackController::class,'addtrackGet'])->middleware('auth', 'Admin');
Route::post('/admindashboard/addtrack', [TrackController::class,'addtrackPost'])->middleware( 'auth', 'Admin')->name('addtrack');
Route::get('/admindashboard/tracklist', [TrackController::class,'tracklist'])->middleware( 'auth', 'Admin')->name('tracklist');
Route::get('/admindashboard/edittrack/{id}', [TrackController::class,'edittrackGet'])->middleware( 'auth', 'Admin');
Route::post('/admindashboard/edittrack/{id}', [TrackController::class,'edittrackPost'])->middleware( 'auth', 'Admin')->name('edittrack');
Route::get('/admindashboard/deletetrack/{id}', [TrackController::class,'deletetrack'])->middleware( 'auth', 'Admin')->name('deletetrack');

//Category Routes
Route::get('/admindashboard/addcategory', [AdminController::class,'addcategoryGet'])->middleware( 'auth', 'Admin');
Route::post('/admindashboard/addcategory', [AdminController::class,'addcategoryPost'])->name('addcategory')->middleware( 'auth', 'Admin');

//Mood Routes
Route::get('/admindashboard/addmood', [MoodController::class,'addmoodGet'])->middleware( 'auth', 'Admin');
Route::post('/admindashboard/addmood', [MoodController::class,'addmoodPost'])->name('addmood')->middleware( 'auth', 'Admin');
Route::get('/admindashboard/moodlist', [MoodController::class,'moodlist'])->middleware( 'auth', 'Admin')->name('moodlist');
Route::get('/admindashboard/editmood/{id}', [MoodController::class,'editmoodGet'])->middleware( 'auth', 'Admin');
Route::post('/admindashboard/editmood/{id}', [MoodController::class,'editmoodPost'])->name('editmood')->middleware( 'auth', 'Admin');
Route::get('/admindashboard/deletemood/{id}', [MoodController::class,'deletemood'])->middleware( 'auth', 'Admin')->name('deletemood');

//MixLists by Users
Route::get('/admindashboard/mixlist', [AdminController::class,'mixlist'])->middleware( 'auth', 'Admin')->name('mixlist');

//User Routes
Route::get('/admindashboard/userlist', [UserController::class,'userlist'])->middleware( 'auth', 'Admin')->name('userlist');

Route::get('/admindashboard/deleteuser/{id}', [UserController::class,'deleteuser'])->middleware( 'auth', 'Admin')->name('deleteuser');
Route::get('/admindashboard/blockuser', [UserController::class,'blockuser'])->middleware( 'auth', 'Admin')->name('useractivity');

//Instrument Routes
Route::get('/select-instrument', [InstrumentController::class, 'index'])->name('select-instrument')->middleware('auth');

//Guitar Routes 
Route::get('/guitar', [GuitarController::class, 'index'])->middleware('auth');

//Piano Routes
Route::get('/piano', [PianoController::class, 'index'])->middleware('auth');


Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';
