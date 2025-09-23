<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\MasterController;
// home 
Route::get('/', [MasterController::class, 'homePage'])->name('homePage');
// visi misi 
Route::get('/visiMisi', [MasterController::class, 'visiMisiPage'])->name('visiMisiPage');
// contact 
Route::get('/contact', [MasterController::class, 'contactPage'])->name('contactPage');
// article 
Route::get('/article', [MasterController::class, 'articlePage'])->name('articlePage');
Route::get('/article/detailArticle/{id}', [MasterController::class, 'detailArticle'])->name('detailArticle');

Route::get('/gallery', [MasterController::class, 'galleryPage'])->name('galleryPage');