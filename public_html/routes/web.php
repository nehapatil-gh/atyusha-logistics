<?php

use App\Http\Controllers\ContactController;
use App\Http\Controllers\NewsletterController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::view('/', 'pages.home')->name('home');

foreach (['about' => 'about', 'services' => 'services', 'fleet' => 'fleet', 'clients' => 'clients', 'contact' => 'contact'] as $path => $section) {
    Route::get('/'.$path, fn (Request $request) => redirect()->to(route('home', $request->query()).'#'.$section, 301))->name($path);
}

Route::post('/contact/submit', [ContactController::class, 'store'])->name('contact.submit');
Route::post('/contact', [ContactController::class, 'store'])->name('contact.legacy.submit');
Route::post('/newsletter/subscribe', [NewsletterController::class, 'subscribe'])->name('newsletter.subscribe');
