<?php

use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/
// Socialite 

Route::get('login/{provider}',[App\Http\Controllers\Auth\LoginController::class,'redirect'])->name('login.redirect');
Route::get('login/{provider}/callback',[App\Http\Controllers\Auth\LoginController::class,'Callback'])->name('login.callback');
Route::get('login',[App\Http\Controllers\Auth\LoginController::class,'showLoginForm'])->name('login');
Route::post('login',[App\Http\Controllers\Auth\LoginController::class,'login'])->name('login');
Route::post('logout',[App\Http\Controllers\Auth\LoginController::class,'logout'])->name('logout');

//Admin 
Route::group(['namespace'=>'App\Http\Controllers\Admin','prefix'=>'admin', 'middleware'=>['auth','admin'], 'as'=>'admin.'],function(){
	
	
	
	Route::resources([
		
		'/'=>AdminController::class,
		'settings'=>SettingsController::class,
		'privacy_policy'=>PrivacyPolicyController::class,
		'client_review'=>ClientReviewController::class,
		'dedicated_team'=>DedicatedTeamController::class,
		'feature'=>FeatureController::class,
		'process'=>ProcessController::class,
		'service'=>ServiceController::class,
		'welcome'=>WelcomeController::class,
		'contact'=>ContactController::class,
		'quote'=>QuoteController::class,
		
		]);
		
		/* Route::get('settings',[App\Http\Controllers\Admin\AdminController::class,'settings'])->name('settings');
		Route::post('setting/update',[App\Http\Controllers\Admin\AdminController::class,'settingsUpdate'])->name('settings.update'); */
	
});

 Route::post('message', [App\Http\Controllers\Front\ContactController::class,'store'])->name('message'); 
 Route::post('quote', [App\Http\Controllers\Front\QuoteController::class,'store'])->name('quote'); 
 Route::get('/', [App\Http\Controllers\Front\FrontController::class,'home'])->name('home');
 Route::get('about-us', [App\Http\Controllers\Front\FrontController::class,'aboutUs'])->name('about-us');
 Route::get('contact', [App\Http\Controllers\Front\FrontController::class,'contact'])->name('contact');
 Route::get('privacy', [App\Http\Controllers\Front\FrontController::class,'privacy'])->name('privacy');

