<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AboutController;
use App\Http\Controllers\ContactController;
use App\Http\Controllers\NewsController;
use App\Http\Controllers\PartnerController;
use App\Http\Controllers\ProjectController;
use App\Http\Controllers\TeamController;
use App\Models\Project;
use Illuminate\Support\Facades\DB;

/*
|--------------------------------------------------------------------------
| Frontend/Public Routes
|--------------------------------------------------------------------------
*/

// Home page
Route::get('/', function () {
    $brands = DB::table('brands')->paginate(3);
    $about = DB::table('home_abouts')->first();
    $images = Project::all();
    $news = DB::table('news')->orderBy('created_at', 'DESC')->paginate(2);
    
    return view('home', compact('brands', 'about', 'images', 'news'));
});

// About, Team, Partner
Route::get('/About/vision', [AboutController::class, 'ShowAbout'])->name('show.about');
Route::get('/team', [TeamController::class, 'ShowTeam'])->name('show.team');
Route::get('/partner', [PartnerController::class, 'ShowPartner'])->name('show.partner');
Route::get('/porfolio', [AboutController::class, 'Porfolio'])->name('porfolio');

// News, Blog, Event, Media
Route::get('/news', [NewsController::class, 'ShowNews'])->name('show.news');
Route::get('/news/show/{id}', [NewsController::class, 'ReadNews'])->name('read.news');
Route::get('/blog', [NewsController::class, 'ShowBlog'])->name('show.blog');
Route::get('/blog/show', [NewsController::class, 'ReadBlog'])->name('read.blog');
Route::get('/event', [NewsController::class, 'ShowEvent'])->name('show.event');
Route::get('/event/show', [NewsController::class, 'ReadEvent'])->name('read.event');
Route::get('/media', [NewsController::class, 'ShowMedia'])->name('show.media');
Route::get('/media/show', [NewsController::class, 'ReadMedia'])->name('read.media');

// Projects
Route::get('/kemitraan', [ProjectController::class, 'ShowProject'])->name('show.project');
Route::get('/project/show/{id}', [ProjectController::class, 'DetailProject'])->name('project.show');

// Contact
Route::get('/contact', [ContactController::class, 'Contact'])->name('contact');
Route::post('/contact/form', [ContactController::class, 'ContactForm'])->name('contact.form');

