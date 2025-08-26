<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\SeriesController;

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

Route::get('/', function () {
    return redirect('/series');
});

Route::resource('/series',SeriesController::class)->except(['show']);

//Route::delete('/series/delete/{id}',[SeriesController::class,'delete'])->name('series.delete');

// Route::prefix('/series',function(){
//     Route::get('/',[SeriesController::class,'index'])->name('series.index');
//     Route::get('/criar',[SeriesController::class,'create'])->name('series.create');
//     Route::post('/salvar',[SeriesController::class,'store'])->name('series.store');
// });
