<?php

use Illuminate\Support\Facades\Route;
use App\Models\Post;

Route::get('/', fn () => view('pages.home'));
Route::get('/features', fn () => view('pages.features'));
Route::get('/pricing', fn () => view('pages.pricing'));
Route::get('/login', fn () => view('pages.login'))->name('login');
Route::get('/register', fn () => view('pages.register'))->name('register');

Route::get('/blog', function () {
    $posts = Post::published()->orderBy('published_at', 'desc')->paginate(12);
    return view('pages.blog', compact('posts'));
});

Route::get('/blog/{slug}', function (string $slug) {
    $post = Post::published()->where('slug', $slug)->firstOrFail();
    return view('pages.blog-show', compact('post'));
});

// SEO pages
Route::get('/msds-vs-sds', fn () => view('pages.seo.msds-vs-sds'));
Route::get('/ghs-compliance', fn () => view('pages.seo.ghs-compliance'));

// Catch-all for static pages
Route::get('/about', fn () => view('pages.static', ['title' => 'About Us', 'heading' => 'About MsdsToSds', 'content' => 'MsdsToSds.com is the fastest way to convert your legacy Material Safety Data Sheets into modern, GHS-compliant Safety Data Sheets. Built by safety professionals, for safety professionals.']));
Route::get('/contact', fn () => view('pages.static', ['title' => 'Contact Us', 'heading' => 'Contact Us', 'content' => 'Have questions about MSDS to SDS conversion? Email us at support@msdstosds.com and we\'ll get back to you within 24 hours.']));
Route::get('/privacy', fn () => view('pages.static', ['title' => 'Privacy Policy', 'heading' => 'Privacy Policy', 'content' => 'Your privacy matters. We encrypt all uploaded documents and automatically delete them after 30 days. We never share your data with third parties.']));
Route::get('/terms', fn () => view('pages.static', ['title' => 'Terms of Service', 'heading' => 'Terms of Service', 'content' => 'By using MsdsToSds.com, you agree to these terms. The service is provided as-is. Always have a qualified safety professional review converted documents.']));
