<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\adopter_model;
use App\Models\adoption_application_model;
use App\Models\cat_model;
use App\Models\dog_model;
use App\Models\pet_model;

class PetAdoptionController extends Controller
{
    public function showAllPets(){
        $pets = pet_model::all();

        return view('Pet_Listing', compact('pets'));
    }

    public function showTopPets(){
        $pets = pet_model::limit(3)->get();

        return view('Homepage', compact('pets'));
    }
}