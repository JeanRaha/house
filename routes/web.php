<?php

use App\Http\Controllers\admin\DashboardController;
use App\Http\Controllers\admin\LoginController as AdminLoginController;
use App\Http\Controllers\admin\ProfilController as AdminProfilController;
use App\Http\Controllers\auth\EditUserController;
use App\Http\Controllers\auth\LoginController;
use App\Http\Controllers\auth\ProfilController;
use App\Http\Controllers\auth\RegisterController;
use App\Http\Controllers\posts\PostController;
use Illuminate\Support\Facades\Route;
// use App\Https\Controllers\posts\PostController;

Route::get('/', function () {
    return view('welcome');
});



// Route::resource('/categories',CategorieController::class);


// Route::get('home',[ProfilController::class,'index'])->name('afficher.home');
 Route::get('auth/edit',[EditUserController::class,'Edit'])->name('auth.edit');

// Route::resource('/posts', PostController::class);





Route::group(['prefix'=>'account'], function(){

    Route::group(['middleware'=>'guest'], function(){
        Route::get('/login',[LoginController::class,'index'])->name('account.login');
        Route::get('/register',[RegisterController::class,'register'])->name('account.register');
        Route::get('/profil',[ProfilController::class,'index'])->name('account.profil');
        Route::post('register',[RegisterController::class,'store'])->name('register.store');
        Route::post('login',[LoginController::class,'store'])->name('login.store');
        Route::post('profil',[ProfilController::class,'store'])->name('profil.store');
    });



    Route::group(['middleware'=>'auth'],function(){
        Route::post('/logout',[RegisterController::class,'logout'])->name('account.logout');
        Route::resource('/posts',PostController::class);
        Route::get('/profile',[ProfilController::class,'profil'])->name('user.profil');
        Route::get('/seacher',[PostController::class,'seacher'])->name('posts.seacher');
        Route::get('{id}/edit',[RegisterController::class,'edit'])->name('user.edit');               
        Route::put('{id}/edit', [RegisterController::class, 'update'])->name('account.update');

    });

});


Route::group(['prefix'=>'admin'],function(){

    Route::group(['middleware' => 'admin.guest'],function(){
        Route::get('/login',[AdminLoginController::class,'index'])->name('admin.login');
        Route::post('/authenticate',[AdminLoginController::class,'authenticate'])->name('admin.authenticate');
    });

    Route::group(['middleware' => 'admin.auth'],function(){
        Route::get('/users',[RegisterController::class,'index'])->name('admin.users');
        Route::get('/house',[DashboardController::class,'house'])->name('admin.house');
        Route::get('/profil',[AdminProfilController::class,'index'])->name('admin.profil');
        Route::get('/logout',[AdminLoginController::class,'logout'])->name('admin.logout');
        Route::get('/{id}/destroy',[RegisterController::class,'destroy'])->name('user.destroy');
    });

});

