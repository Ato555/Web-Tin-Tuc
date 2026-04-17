<?php

use App\Http\Controllers\AdminController;
use App\Http\Controllers\BinhluanController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\SearchController;
use App\Http\Controllers\TrangchuController;
use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Route;

Route::match(['get', 'post'],'/', [TrangchuController::class, 'index'])->name('trangchu');
Route::match(['get', 'post'],'/tintheoLoai', [TrangchuController::class, 'tintheoLoai'])->name('tintheoloai');

Route::get('/tin/{slug}', [TrangchuController::class, 'show'])->name('trangchu.show');

Route::post('/binhluan/{tin}', [BinhluanController::class, 'store'])->name('binhluan.store');
Route::post('/binhluan/{id}/like', [BinhluanController::class, 'like'])->name('binhluan.like');
Route::post('/binhluan/{id}/reply', [BinhluanController::class, 'storeReply'])->name('binhluan.reply');

Route::get('/user/{id}', [UserController::class, 'showTT'])->name('user.showtt');

Route::match(['get', 'post'],'/user/edt/{id}', [UserController::class, 'edit'])->name('user.edit');
Route::put( '/user/up/{id}', [UserController::class, 'update'])->name('user.update');
Route::put( '/user/del/{id}', [UserController::class, 'destroy'])->name('user.destroy');
Route::match(['get', 'post'],'/user/com/{id}', [UserController::class, 'comments'])->name('user.comments');

Route::get('/tt/search', [TrangchuController::class, 'search'])->name('trangchu.search');
Route::get('/xem-nhieu', [TrangchuController::class, 'xemNhieu'])->name('trangchu.xemnhieu');
Route::get('/moi-nhat', [TrangchuController::class, 'moiNhat'])->name('trangchu.moinhat');

Route::get('/dashboard/search', [UserController::class, 'search'])->name('index.search');

// Route::match(['get', 'post'],'/index', function () {
//     return view('giaodienuser');
// })->name('index');

Route::get('/dashboard', [UserController::class, 'index'] )->middleware(['auth', 'verified'])->name('index');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';

Route::match(['get', 'post'],'/admin', [AdminController::class, 'dashboard'])->name('admin');

Route::match(['get', 'post'],'/thongtin', [AdminController::class, 'indexUser'])->name('thongtin');

//User
Route::post('/admin/users/lock/{id}', [AdminController::class, 'toggleLock'])->name('admin.users.toggleLock');
Route::delete('/admin/users/delete/{id}', [AdminController::class, 'destroy'])->name('admin.users.destroy');
Route::post('/users/{id}/restore', [AdminController::class, 'restoreUser'])->name('admin.users.restore');
Route::delete('/users/{id}/forceDelete', [AdminController::class, 'forceDeleteUser'])->name('admin.users.forceDelete');

// Loại tin
Route::post('/categories/{id}/restore', [AdminController::class, 'restoreCategory'])->name('admin.categories.restore');
Route::delete('/categories/{id}/forceDelete', [AdminController::class, 'forceDeleteCategory'])->name('admin.categories.forceDelete');
Route::match(['get', 'post'],'/admin/categories/create', [AdminController::class, 'createCategory'])->name('admin.categories.create');
Route::post('/admin/categories', [AdminController::class, 'storeCategory'])->name('admin.categories.store');
Route::get('/admin/categories/{id}/edit', [AdminController::class, 'editCategory'])->name('admin.categories.edit');
Route::put('/admin/categories/{id}', [AdminController::class, 'updateCategory'])->name('admin.categories.update');
Route::delete('/categories/{id}', [AdminController::class, 'destroyCategory'])->name('admin.categories.destroy');


// Tin tức
Route::post('/news/{id}/restore', [AdminController::class, 'restoreNews'])->name('admin.news.restore');
Route::delete('/news/{id}/forceDelete', [AdminController::class, 'forceDeleteNews'])->name('admin.news.forceDelete');
Route::match(['get', 'post'],'/admin/news/create', [AdminController::class, 'createNew'])->name('admin.news.create');
Route::post('/admin/news', [AdminController::class, 'storeNew'])->name('admin.news.store');
Route::get('/admin/news/{id}/edit', [AdminController::class, 'editNew'])->name('admin.news.edit');
Route::put('/admin/news/{id}', [AdminController::class, 'updateNew'])->name('admin.news.update');
Route::delete('/news/{id}', [AdminController::class, 'destroyNew'])->name('admin.news.destroy');
Route::patch('/admin/news/{id}/toggle-status', [AdminController::class, 'toggleNewsStatus'])->name('admin.news.toggleStatus');
Route::patch('/admin/news/{id}/noibat-status', [AdminController::class, 'NoibatNewsStatus'])->name('admin.news.NoibatStatus');

//Bình luận
Route::delete('/comments/{id}', [AdminController::class, 'destroyComment'])->name('admin.comments.destroy');
Route::patch('/admin/comments/{id}/toggle-status', [AdminController::class, 'toggleCommentsStatus'])->name('admin.comments.toggleStatus');
