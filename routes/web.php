<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PetAdoptionController;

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

Route::get('/', [PetAdoptionController::class,'showTopPets'])->name('Homepage');

Route::get('/Homepage', [PetAdoptionController::class,'showTopPets'])->name('Homepage');
Route::get('/Pet_Listing', [PetAdoptionController::class,'showAllPets'])->name('Pet_Listing');