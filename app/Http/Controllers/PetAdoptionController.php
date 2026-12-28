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
    public function showAllPets()
    {
        $pets = pet_model::all();

        return view('Pet_Listing', compact('pets'));
    }

    public function showTopPets()
    {
        $pets = pet_model::limit(3)->get();

        return view('Homepage', compact('pets'));
    }

    public function showPetDetails($id)
    {
        $pet = pet_model::findOrFail($id);

        return view('Pet_Details', compact('pet'));
    }

    public function showAddPet()
    {
        return view('Add_Pet');
    }

    public function addPet(Request $request)
    {
        $data = $request->validate([
            'Name' => 'required',
            'Species' => 'required|in:Dog,Cat',
            'Breed' => 'required',
            'Age' => 'required|integer|min:0',
            'Gender' => 'required|in:Male,Female',
            'Description' => 'required',
            'Image' => 'required|url',
            'Adoption_Status' => 'required|in:Available,Pending,Adopted',
            'Adopted_By' => 'nullable',
            'Arrived_Here' => 'required|date',
        ]);

        pet_model::create($data);

        return back()->with('success', 'Pet added!');
    }

    public function showEditPet($id)
    {
        $pet = pet_model::findOrFail($id);

        return view('Edit_Pet', compact('pet'));
    }

    public function editPet(Request $request, $id)
    {
        $data = $request->validate([
            'Name' => 'required',
            'Species' => 'required|in:Dog,Cat',
            'Breed' => 'required',
            'Age' => 'required|integer|min:0',
            'Gender' => 'required|in:Male,Female',
            'Description' => 'required',
            'Image' => 'required|url',
            'Adoption_Status' => 'required|in:Available,Pending,Adopted',
            'Adopted_By' => 'nullable',
            'Arrived_Here' => 'required|date',
        ]);

        $pet = pet_model::findOrFail($id);
        $pet->update($data);

        return redirect()->route('Pet_Details', $pet->id);
    }
}