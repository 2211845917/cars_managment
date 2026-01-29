<?php
// use App\http\Controllers\CarController;
use App\Http\Controllers\CarsController;
use Illuminate\Support\Facades\Route;
use app\Models\car;

Route::get('/', function () {
    return view('welcome');
});


Route::get('cars', [CarsController::class,'index']);
Route::get('addCars', [CarsController::class,'create'])->name('addCars');
Route::post('store',[CarsController::class],'store')->name('store');

