<?php
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\ProjectController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\ReviewController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\AdminProjectController;
Route::get('/', [HomeController::class,'index'])->name('home');
Route::get('/projects/{project:slug}', [ProjectController::class,'show'])->name('projects.show');
Route::get('/projects/{project:slug}/demo', [ProjectController::class,'demo'])->name('projects.demo');
Route::get('/login', [AuthController::class,'showLogin'])->name('login');
Route::post('/login', [AuthController::class,'login'])->name('login.submit');
Route::get('/register', [AuthController::class,'showRegister'])->name('register');
Route::post('/register', [AuthController::class,'register'])->name('register.submit');
Route::post('/logout', [AuthController::class,'logout'])->name('logout');
Route::middleware('user')->group(function(){
 Route::post('/projects/{project}/order', [OrderController::class,'store'])->name('orders.store');
 Route::get('/orders/{order}', [OrderController::class,'show'])->name('orders.show');
 Route::post('/projects/{project}/reviews', [ReviewController::class,'store'])->name('reviews.store');
});
Route::prefix('admin')->group(function(){
 Route::get('/login',[AdminController::class,'login'])->name('admin.login');
 Route::post('/login',[AdminController::class,'authenticate'])->name('admin.authenticate');
 Route::post('/logout',[AdminController::class,'logout'])->name('admin.logout');
 Route::middleware('admin')->group(function(){
  Route::get('/',[AdminController::class,'dashboard'])->name('admin.dashboard');
  Route::resource('projects',AdminProjectController::class)->names('admin.projects');
  Route::patch('/orders/{order}/status',[AdminController::class,'updateOrderStatus'])->name('admin.orders.status');
 });
});
