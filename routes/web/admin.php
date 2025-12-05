<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\BrandController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\AboutController;
use App\Http\Controllers\ServiceController;
use App\Http\Controllers\ContactController;
use App\Http\Controllers\ProjectController;
use App\Http\Controllers\LogController;
use App\Http\Controllers\NewsController;
use App\Http\Controllers\StatisticController;
use App\Http\Controllers\UserController;

/*
|--------------------------------------------------------------------------
| Admin Routes
|--------------------------------------------------------------------------
*/

Route::middleware(['auth'])->group(function () {
    
    // Admin Dashboard
    Route::get('/admin', [App\Http\Controllers\AdminController::class, 'index'])->name('admin.index');
    
    // Categories
    Route::prefix('category')->group(function () {
        Route::get('/all', [CategoryController::class, 'AllCat'])->name('all.category');
        Route::post('/add', [CategoryController::class, 'AddCat'])->name('store.category');
        Route::get('/edit/{id}', [CategoryController::class, 'Edit'])->name('category.edit');
        Route::get('/update/{id}', [CategoryController::class, 'Update'])->name('update.category');
        Route::get('/SoftDeletes/{id}', [CategoryController::class, 'SoftDeletes'])->name('category.softdelete');
        Route::get('/restore/{id}', [CategoryController::class, 'Restore'])->name('category.restore');
        Route::get('/pdelete/{id}', [CategoryController::class, 'PDelete'])->name('category.pdelete');
    });

    // Brands
    Route::prefix('brand')->group(function () {
        Route::get('/all', [BrandController::class, 'AllBrand'])->name('all.brand');
        Route::post('/add', [BrandController::class, 'StoreBrand'])->name('store.brand');
        Route::get('/edit/{id}', [BrandController::class, 'Edit'])->name('brand.edit');
        Route::post('/update/{id}', [BrandController::class, 'Update'])->name('brand.update');
        Route::get('/delete/{id}', [BrandController::class, 'Delete'])->name('brand.delete');
    });

    // Multi Images (Partners)
    Route::prefix('multi')->group(function () {
        Route::get('/image', [BrandController::class, 'Multipic'])->name('multi.image');
        Route::post('/store/image', [BrandController::class, 'StoreImg'])->name('store.image');
        Route::get('/edit/{id}', [BrandController::class, 'MultiEdit'])->name('multi.edit');
        Route::post('/update/{id}', [BrandController::class, 'MultiUpdate'])->name('multi.update');
        Route::get('/delete/{id}', [BrandController::class, 'MultiDelete'])->name('multi.delete');
    });

    // Sliders
    Route::prefix('slider')->group(function () {
        Route::get('/home', [HomeController::class, 'HomeSlider'])->name('home.slider');
        Route::get('/add', [HomeController::class, 'AddSlider'])->name('add.slider');
        Route::post('/store', [HomeController::class, 'StoreSlider'])->name('store.slider');
        Route::get('/edit/{id}', [HomeController::class, 'EditSlider'])->name('edit.slider');
        Route::post('/update/{id}', [HomeController::class, 'UpdateSlider'])->name('update.slider');
        Route::get('/delete/{id}', [HomeController::class, 'DeleteSlider'])->name('delete.slider');
    });

    // Statistics
    Route::prefix('statistic')->group(function () {
        Route::get('/home', [StatisticController::class, 'HomeStatistic'])->name('home.statistic');
        Route::get('/add', [StatisticController::class, 'AddStatistic'])->name('add.statistic');
        Route::post('/store', [StatisticController::class, 'StoreStatistic'])->name('store.statistic');
        Route::get('/edit/{id}', [StatisticController::class, 'EditStatistic'])->name('edit.statistic');
        Route::post('/update/{id}', [StatisticController::class, 'UpdateStatistic'])->name('update.statistic');
        Route::get('/delete/{id}', [StatisticController::class, 'DeleteStatistic'])->name('delete.statistic');
    });

    // About
    Route::prefix('about')->group(function () {
        Route::get('/home', [AboutController::class, 'HomeAbout'])->name('home.about');
        Route::get('/add', [AboutController::class, 'AddAbout'])->name('add.about');
        Route::post('/store', [AboutController::class, 'StoreAbout'])->name('store.about');
        Route::get('/edit/{id}', [AboutController::class, 'EditAbout'])->name('about.edit');
        Route::post('/update/{id}', [AboutController::class, 'UpdateAbout'])->name('about.update');
        Route::get('/delete/{id}', [AboutController::class, 'DeleteAbout'])->name('about.delete');
    });

    // Users
    Route::prefix('user')->group(function () {
        Route::get('/home', [UserController::class, 'ShowUser'])->name('home.user');
        Route::get('/add', [UserController::class, 'AddUser'])->name('add.user');
        Route::post('/store', [UserController::class, 'StoreUser'])->name('store.user');
        Route::get('/edit/{id}', [UserController::class, 'EditUser'])->name('user.edit');
        Route::post('/update/{id}', [UserController::class, 'UpdateUser'])->name('user.update');
        Route::get('/delete/{id}', [UserController::class, 'DeleteUser'])->name('user.delete');
    });

    // Services
    Route::get('/home/Service', [ServiceController::class, 'HomeService'])->name('home.service');

    // Projects
    Route::prefix('project')->group(function () {
        Route::get('/all', [ProjectController::class, 'AllProject'])->name('all.project');
        Route::get('/add', [ProjectController::class, 'AddProject'])->name('add.project');
        Route::post('/store', [ProjectController::class, 'StoreProject'])->name('store.project');
        Route::get('/edit/{id}', [ProjectController::class, 'EditProject'])->name('project.edit');
        Route::post('/update/{id}', [ProjectController::class, 'UpdateProject'])->name('project.update');
        Route::get('/delete/{id}', [ProjectController::class, 'DeleteProject'])->name('project.delete');
    });

    // News
    Route::prefix('news')->group(function () {
        Route::get('/admin', [NewsController::class, 'AllNews'])->name('all.news');
        Route::get('/add', [NewsController::class, 'AddNews'])->name('add.news');
        Route::post('/store', [NewsController::class, 'StoreNews'])->name('store.news');
        Route::get('/edit/{id}', [NewsController::class, 'EditNews'])->name('news.edit');
        Route::post('/update/{id}', [NewsController::class, 'UpdateNews'])->name('news.update');
        Route::get('/delete/{id}', [NewsController::class, 'DeleteNews'])->name('news.delete');
    });

    // Blog
    Route::prefix('blog')->group(function () {
        Route::get('/admin', [NewsController::class, 'AllBlog'])->name('all.blog');
        Route::get('/add', [NewsController::class, 'AddBlog'])->name('add.blog');
        Route::post('/store', [NewsController::class, 'StoreBlog'])->name('store.blog');
        Route::get('/edit/{id}', [NewsController::class, 'EditBlog'])->name('blog.edit');
        Route::post('/update/{id}', [NewsController::class, 'UpdateBlog'])->name('blog.update');
    });

    // Event
    Route::prefix('event')->group(function () {
        Route::get('/admin', [NewsController::class, 'AllEvent'])->name('all.event');
        Route::get('/add', [NewsController::class, 'AddEvent'])->name('add.event');
        Route::post('/store', [NewsController::class, 'StoreEvent'])->name('store.event');
        Route::get('/edit/{id}', [NewsController::class, 'EditEvent'])->name('event.edit');
        Route::post('/update/{id}', [NewsController::class, 'UpdateEvent'])->name('event.update');
    });

    // Media
    Route::prefix('media')->group(function () {
        Route::get('/admin', [NewsController::class, 'AllMedia'])->name('all.media');
        Route::get('/add', [NewsController::class, 'AddMedia'])->name('add.media');
        Route::post('/store', [NewsController::class, 'StoreMedia'])->name('store.media');
        Route::get('/edit/{id}', [NewsController::class, 'EditMedia'])->name('media.edit');
        Route::post('/update/{id}', [NewsController::class, 'UpdateMedia'])->name('media.update');
    });

    // Contact
    Route::prefix('contact')->group(function () {
        Route::get('/admin', [ContactController::class, 'AdminContact'])->name('admin.contact');
        Route::get('/admin/add', [ContactController::class, 'AdminAddContact'])->name('add.contact');
        Route::post('/admin/store', [ContactController::class, 'AdminStoreContact'])->name('store.contact');
        Route::get('/edit/{id}', [ContactController::class, 'ContactEdit'])->name('contact.edit');
        Route::post('/update/{id}', [ContactController::class, 'UpdateContact'])->name('contact.update');
        Route::get('/admin/message', [ContactController::class, 'AdminMessage'])->name('admin.message');
    });

    // Logs
    Route::get('/admin/log', [LogController::class, 'ShowLog'])->name('logs');
});

