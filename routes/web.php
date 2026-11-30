<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Arr;
use App\Http\Controllers\AuthController;

Route::get('/', function () {
    return view('main');
});

$posts = [
    [
        'id'=>'1',
        'title' => 'Mengenal Teknologi Web Modern',
        'slug' => 'mengenal-teknologi-web-modern',
        'thumb' => 'https://placehold.co/600x400',
        'author' => 'Muhammad Alfarizi Ishaq',
        'category' => 'Technology',
        'desc' => 'Pelajari perkembangan teknologi web dan bagaimana penerapannya dalam membangun aplikasi modern.',
        'content' => 'Konten lengkap artikel teknologi web modern.'
    ],
    [
        'id'=>'2',
        'title' => 'Belajar Laravel 13',
        'slug' => 'belajar-laravel-13',
        'thumb' => 'https://placehold.co/600x400',
        'author' => 'Muhammad Alfarizi Ishaq',
        'category' => 'Programming',
        'desc' => 'Mengenal framework Laravel untuk membangun aplikasi web modern.',
        'content' => 'Konten lengkap artikel Laravel 13.'
    ],
    [
        'id'=>'3',
        'title' => 'Mengenal Tailwind CSS',
        'slug' => 'mengenal-tailwind-css',
        'thumb' => 'https://placehold.co/600x400',
        'author' => 'Muhammad Alfarizi Ishaq',
        'category' => 'Design',
        'desc' => 'Belajar membuat tampilan website yang responsif menggunakan Tailwind CSS.',
        'content' => 'Konten lengkap artikel Tailwind CSS.'
    ]
];

// Halaman daftar artikel
Route::get('/blogs', function () use ($posts) {
    return view('blogs', compact('posts'));
});

// Halaman preview artikel
Route::get('/blogs/{slug}', function ($slug) use ($posts) {

    $post = Arr::first($posts, function ($post) use ($slug) {
        return $post['slug'] === $slug;
    });

    // Jika artikel tidak ditemukan
    abort_if(!$post, 404);

    return view('blog', compact('post'));
});

Route::get('/about', function () {
    return view('about');
});

// Halaman login
Route::get('/login', [AuthController::class, 'index']);

// Proses login
Route::post('/login', [AuthController::class, 'login']);

// Dashboard
Route::get('/dashboard', [AuthController::class, 'dashboard']);

// Logout
Route::post('/logout', [AuthController::class, 'logout']);

// halaman admin
Route::get('/dashboard', function (){
    return view('dashboard');
});

// create admin
Route::get('/dashboard/create', function (){
    return view('create');
});
// halaman edit
Route::get('/dashboard/edit', function () use($posts){
    return view('edit', compact('posts'));
});
// halaman edit artikel
Route::get('/dashboard/edit/{slug}', function ($slug) use ($posts) {

    $post = Arr::first($posts, function ($post) use ($slug) {
        return $post['slug'] === $slug;
    });

    abort_if(!$post, 404);

    return view('edit-post', compact('post'));

});
