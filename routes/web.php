<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\BackController;
use App\Http\Controllers\ArticleController;
use App\Http\Controllers\NewsletterController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\messageController;
use App\Http\Controllers\detailsController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/

Route::get('/', function () {
    return view('Home');
});
 Route::get('/Home', [ArticleController::class, 'Home'])->name("Home");


Route::get('/dashboard', function () {
    return view('pagesadmin.tableau');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});


Route::get('/sendannonce', [ArticleController::class, 'createAnnonce'])->name("sendannonce");
Route::get('/listannonce', [ArticleController::class, 'showAnnonce'])->name("listannonce");
Route::post('/storeAnnonce', [ArticleController::class, 'storeAnnonce'])->name('storeAnnonce');
Route::put('/articles/{id}', [ArticleController::class, 'updateAnnonce'])->name('update-annonce');
Route::delete('/SupprimerArticle/{article}', [ArticleController::class, 'destroyAnnonce'])->name('delete-annonce');
Route::get('/pagesadmin', [NewsletterController::class, 'pagesadmin'])->name("pagesadmin");
Route::get('/newsletter', [NewsletterController::class, 'showNewsletter'])->name("voir-newsletter");
Route::post('/sendarticles', [NewsletterController::class, 'createNewsletter'])->name('send-newsletter');
Route::get('/logout', [AuthController::class, 'logout'])->name("logout");
Route::get('/contact', [ArticleController::class, 'contact'])->name("contact");
Route::post('/enregistrerMessage', [messageController::class, 'store'])->name('enregistrerMessage');

Route::get('/formation', [ArticleController::class, 'formation'])->name("formation");
Route::get('/flutter', [detailsController::class, 'flutter'])->name("flutter");
Route::get('/spring', [detailsController::class, 'spring'])->name("spring");
Route::get('/bureau', [detailsController::class, 'bureau'])->name("bureau");
Route::get('/reseaux', [detailsController::class, 'reseaux'])->name("reseaux");
Route::get('/camera', [detailsController::class, 'camera'])->name("camera");
Route::get('/intro', [detailsController::class, 'intro'])->name("intro");
Route::get('/php', [detailsController::class, 'php'])->name("php");
Route::get('/kotlin', [detailsController::class, 'kotlin'])->name("kotlin");




require __DIR__.'/auth.php';
