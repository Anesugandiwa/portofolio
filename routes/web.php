<?php

use App\Http\Controllers\contactController;
use App\Http\Controllers\PagesController;
use App\Http\Controllers\ProjectController;
use Illuminate\Support\Facades\Route;
use Inertia\Inertia;

//Route::get('/welcome', function () {
//    return view('welcome');
//});
Route::get('/', [PagesController::class, 'index'])->name('welcome');
Route::get('/contact',[ContactController::class,'index'])->name('contact');
Route::post('/contact',[ContactController::class,'store'])->name('contact.store');
Route::get('/about',[PagesController::class,'about'])->name('about');
//Route::get('/projects_details',[PagesController::class,'projects_details'])->name('projects_details');
Route::get('/blog',[PagesController::class,'blog'])->name('blog');


Route::get('/projects',[ProjectController::class, 'index'])->name('projects_details');
Route::permanentRedirect('/projects_details', '/projects');

Route::get('/sitemap.xml', function () {
    $pages = ['welcome', 'about', 'projects_details', 'blog', 'contact'];
    $xml = '<?xml version="1.0" encoding="UTF-8"?><urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">';
    foreach ($pages as $name) {
        $xml .= '<url><loc>' . e(route($name)) . '</loc><priority>' . ($name === 'welcome' ? '1.0' : '0.8') . '</priority></url>';
    }
    return response($xml . '</urlset>', 200, ['Content-Type' => 'application/xml']);
})->name('sitemap');
