<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\ContactController;
use App\Http\Controllers\Admin\ContactAdminController;
use App\Http\Controllers\Admin\QuoteRequestController;
use App\Http\Controllers\Admin\AdminAuthController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\PageController;
use App\Http\Controllers\BlogController;
use App\Http\Controllers\Admin\BlogController as AdminBlogController;

/*
|--------------------------------------------------------------------------
| FRONTEND
|--------------------------------------------------------------------------
*/

Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/services', [HomeController::class, 'services'])->name('services');
Route::get('/devis', [HomeController::class, 'devis'])->name('devis');

// Page contact
Route::get('/contact', [ContactController::class, 'index'])->name('contact.us');
// Envoi formulaire contact
Route::post('/contact/send', [ContactController::class, 'send'])->name('contact.send');

// Envoi du formulaire devis
Route::post('/devis', [QuoteRequestController::class, 'store'])->name('quote.store');


/*
|--------------------------------------------------------------------------
| ADMIN (sans middleware car tu ne l’utilises pas)
|--------------------------------------------------------------------------
*/

Route::prefix('admin')->group(function () {

    // Demandes devis
    Route::get('/quote-requests', [QuoteRequestController::class, 'index'])->name('admin.quote_requests.index');
    Route::delete('/quote-requests/{id}', [QuoteRequestController::class, 'destroy'])->name('admin.quote_requests.destroy');
    Route::get('/quote-requests/export', [QuoteRequestController::class, 'exportCsv'])->name('admin.quote_requests.export');

    Route::get('/quotes/{id}', [QuoteRequestController::class, 'show'])->name('admin.quotes.show');
    Route::get('/quotes/{id}/pdf', [QuoteRequestController::class, 'downloadPdf'])->name('admin.quotes.pdf');
    Route::post('/quotes/{id}/status', [QuoteRequestController::class, 'changeStatus'])->name('admin.quotes.status');

    // 📩 Messages Contact
    Route::get('/messages', [ContactAdminController::class, 'index'])->name('admin.messages.index');
    Route::get('/messages/{id}', [ContactAdminController::class, 'show'])->name('admin.messages.show');
});
Route::prefix('admin')->group(function () {
    Route::get('/messages', [ContactAdminController::class, 'index'])->name('admin.messages.index');
    Route::get('/messages/{id}', [ContactAdminController::class, 'show'])->name('admin.messages.show');
    Route::delete('/messages/{id}', [ContactAdminController::class, 'destroy'])->name('admin.messages.destroy');
});
Route::prefix('admin')->group(function () {
    Route::get('/blogs', [AdminBlogController::class, 'index'])->name('admin.blogs.index');;
    Route::get('/blogs/create', [AdminBlogController::class, 'create'])->name('blogs.create');
    Route::post('/blogs', [AdminBlogController::class, 'store'])->name('blogs.store');
    Route::get('/blogs/{blog}/edit', [AdminBlogController::class, 'edit'])->name('blogs.edit');
    Route::put('/blogs/{blog}', [AdminBlogController::class, 'update'])->name('blogs.update');
    Route::delete('/blogs/{blog}', [AdminBlogController::class, 'destroy'])->name('blogs.destroy');
});
Route::get('/blog', [BlogController::class, 'index'])->name('blog.index');
Route::get('/blog/{slug}', [BlogController::class, 'show'])->name('blog.show');

// Auth Admin
Route::get('/admin/login', [AdminAuthController::class, 'showLoginForm'])->name('admin.login');
Route::post('/admin/login', [AdminAuthController::class, 'login'])
    ->middleware('throttle:5,1');

Route::post('/admin/logout', [AdminAuthController::class, 'logout'])->name('admin.logout');
Route::post('/contact/send', [ContactController::class, 'send'])->name('contact.send');


/*
|--------------------------------------------------------------------------
| BREEZE
|--------------------------------------------------------------------------
*/
Route::get('/guide-demenagement', [PageController::class, 'guideDemenagement'])->name('guide.demenagement');
Route::get('/mentions-legales', [App\Http\Controllers\PageController::class, 'mentionsLegales'])->name('pages.mentions-legales');


Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});



require __DIR__.'/auth.php';
