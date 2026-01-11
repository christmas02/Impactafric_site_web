<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\SiteControllers;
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


Route::controller(SiteControllers::class)->group(function () {
    Route::get('/','homePage')->name('home');
    Route::get('/agence','agencePage')->name('agence');
    Route::get('/services','servicesPage')->name('services');
    Route::get('/realisations','realisationsPage')->name('realisations');
    Route::get('/blog','blogPage')->name('blog');
    Route::get('/contact','contactPage')->name('contact');
    Route::get('/devis','devisPage')->name('devis');
    Route::get('/application','applicationPage')->name('application');
    Route::get('/conception','conceptionPage')->name('conception');
    Route::get('/communication','communicationPage')->name('communication');
});
