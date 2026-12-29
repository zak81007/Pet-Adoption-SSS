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

Route::get('/', [PetAdoptionController::class, 'showTopPets'])->name('Homepage');
Route::get('/Pet_Listing', [PetAdoptionController::class, 'showAllPets'])->name('Pet_Listing');
Route::get('/Pet_Details/{id}', [PetAdoptionController::class,'showPetDetails'])->name('Pet_Details');

Route::get('/Add_Pet', [PetAdoptionController::class, 'showAddPet'])->name('Add_Pet');
Route::post('/Add_Pet', [PetAdoptionController::class, 'addPet'])->name('Add_Pet.store');

Route::get('/Edit_Pet/{id}', [PetAdoptionController::class, 'showEditPet'])->name('Edit_Pet');
Route::post('/Edit_Pet/{id}', [PetAdoptionController::class,'editPet'])->name('Edit_Pet.update');

Route::get('/Adoption_Application/{id}', [PetAdoptionController::class,'showApplication'])->name('Adoption_Application');
Route::post('/Adoption_Application/{id}', [PetAdoptionController::class, 'application'])->name('Adoption_Application.store');

Route::get('/Applications_Page', [PetAdoptionController::class, 'showApplications'])->name('Applications_Page');
Route::post('/Applications_Page/{id}/{status}', [PetAdoptionController::class, 'updateApplication'])
    ->whereIn('status', ['Approved', 'Rejected'])
    ->name('Applications_Page.update');

Route::delete('/Delete_Pet/{id}', [PetAdoptionController::class, 'DeletePet'])->name('Delete_Pet');