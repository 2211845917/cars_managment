<?php
// use App\http\Controllers\CarController;
use App\Http\Controllers\CarsController;
use Illuminate\Support\Facades\Route;
use app\Models\car;

Route::get('/', function () {
    return view('welcome');
});


Route::get('cars', [CarsController::class,'index'])->name('cars');
Route::get('addCars', [CarsController::class,'create'])->name('addCars');
Route::post('store',[CarsController::class,'store'])->name('store');
Route::get('edit_cars/{id}', [CarsController::class,'edit'])->name('edit_cars');
Route::put('update_cars/{id}', [CarsController::class,'update'])->name('update_cars');
Route::get('delete_cars/{id}', [CarsController::class,'delete'])->name('delete_cars');
