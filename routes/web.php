<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    $featured = \App\Models\Article::with('user')->latest()->take(2)->get();
    $others = \App\Models\Article::with('user')->latest()->skip(2)->take(5)->get();
    return view('welcome', compact('featured', 'others'));
});

Route::get('/dashboard', function () {
    $user = auth()->user();
    $stats = [
        'articles' => $user->articles()->count(),
        'views' => $user->articles()->sum('views'),
        'likes' => $user->articles()->sum('likes'),
        'comments' => $user->articles()->sum('comments'),
    ];
    return view('dashboard', compact('stats'));
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    // Article Routes
    Route::resource('articles', \App\Http\Controllers\ArticleController::class)->except(['show']);
});

// Comments & Likes (Public Access)
Route::post('/articles/{article:slug}/comments', [\App\Http\Controllers\CommentController::class, 'store'])->name('comments.store');
Route::delete('/comments/{comment}', [\App\Http\Controllers\CommentController::class, 'destroy'])->name('comments.destroy')->middleware('auth'); // Delete still needs auth
Route::post('/articles/{article:slug}/like', [\App\Http\Controllers\LikeController::class, 'toggle'])->name('articles.like');

Route::get('/articles/{article:slug}', [\App\Http\Controllers\ArticleController::class, 'show'])->name('articles.show');

require __DIR__.'/auth.php';


Route::get('/sejarah', function () {
    return view('utils-landingpage.components.sejarah');
})->name('sejarah');
Route::get('/visimisi', function () {
    return view('utils-landingpage.components.visimisi');
})->name('visimisi');
Route::get('/struktur', function () {
    return view('utils-landingpage.components.struktur');
})->name('struktur');
Route::get('/pengasuh-dan-guru', function () {
    return view('utils-landingpage.components.pengasuhguru');
})->name('pengasuhguru');
Route::get('/artikel-berita', function (\Illuminate\Http\Request $request) {
    $query = \App\Models\Article::with('user')->latest();

    if ($request->has('category')) {
        $query->where('category', $request->query('category'));
    }

    $articles = $query->paginate(6)->withQueryString();
    $old_articles = \App\Models\Article::with('user')->oldest()->take(8)->get();
    $categories = \App\Models\Article::select('category')->distinct()->pluck('category');

    return view('utils-landingpage.components.artikel', compact('articles', 'old_articles', 'categories'));
})->name('artikel');
