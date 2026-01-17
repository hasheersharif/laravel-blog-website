<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\WelcomeController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\PostController;
use App\Http\Controllers\LikeController;
use App\Http\Controllers\CommentController;
use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/

// Routes For Home Page

Route::get('/', [WelcomeController::class, 'welcome'])->name('welcome');

Route::get('/about', function () {
    return view('about');
})->name('about');

Route::get('/c', function () {
    return view('c');
})->name('c');

Route::get('/contact', function () {
    return view('contact');
})->name('contact');

Route::get('/admin/posts/post_detail/{slug}', [PostController::class, 'post_detail'])->name('post_detail');

// Your admin-only routes go here
Route::middleware(['auth', 'admin'])->group(function () {
    
    // Routes For Admin

    Route::get('/admin/dashboard', [AdminController::class, 'dashboard'])->name('admin.dashboard');
    Route::get('/admin/users', [UserController::class, 'users'])->name('admin.users');
    Route::get('/admin/comments/{id}', [CommentController::class, 'comments'])->name('admin.comments');
    Route::get('/admin/categories', [CategoryController::class, 'categories'])->name('admin.categories');
    Route::get('/admin/posts', [PostController::class, 'posts'])->name('admin.posts');




    // Routes For Categories

    Route::post('admin/categories/store', [CategoryController::class, 'store'])->name('new_category');
    Route::get('admin/categories/edit/{id}', [CategoryController::class, 'getCategory']);
    Route::post('admin/categories/update', [CategoryController::class, 'updateCategory']);
    Route::get('admin/categories/delete/{id}', [CategoryController::class, 'deleteCategory']);



    // Routes For Posts

    Route::post('/admin/posts/add_new', [PostController::class, 'store'])->name('add_post');
    Route::get('/admin/posts/edit/{id}', [PostController::class, 'getPost'])->name('edit_post');
    Route::post('/admin/posts/update', [PostController::class, 'updatePost'])->name('update_post');
    Route::get('/admin/posts/delete/{id}', [PostController::class, 'delete'])->name('delete_post');




    // Routes For Comments

    Route::post('/admin/posts/comments/{id}', [CommentController::class, 'store'])->name('post_comment');
    Route::get('/admin/comments/edit/{id}', [CommentController::class, 'edit'])->name('edit_comment');
    Route::post('/admin/comments/update', [CommentController::class, 'update'])->name('update_comment');
    Route::get('/admin/comments/delete/{id}', [CommentController::class, 'delete'])->name('delete_comment');


    // Routes For Users

    Route::get('/admin/users/edit/{id}', [UserController::class, 'edit'])->name('edit_user');
    Route::post('/admin/users/update', [UserController::class, 'update'])->name('update_user');
    Route::get('/admin/users/delete/{id}', [UserController::class, 'delete'])->name('delete_user');
});
    
    Route::post('/posts/{id}/like', [PostController::class, 'like'])->name('posts.like');
    Route::post('/comments/{id}/like', [CommentController::class, 'like'])->name('comments.like');

    // Routes For Authntication

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';
