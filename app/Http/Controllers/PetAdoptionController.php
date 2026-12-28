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

    public function showEditPet($id)
    {
        $pet = pet_model::findOrFail($id);

        return view('Edit_Pet', compact('pet'));
    }

    private function validatePet(Request $request)
    {
        return $request->validate([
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
            'Indoor_Only' => 'exclude_unless:Species,Cat|required|boolean',
            'Litter_Trained' => 'exclude_unless:Species,Cat|required|boolean',
            'Temperament' => 'exclude_unless:Species,Cat|required',
            'Training_Level' => 'exclude_unless:Species,Dog|required',
            'Excercise_Needs' => 'exclude_unless:Species,Dog|required',
            'Good_With_Children' => 'exclude_unless:Species,Dog|required|boolean',
        ]);
    }

    public function addPet(Request $request)
    {
        $data = $this->validatePet($request);

        $pet = pet_model::create($data);
        $pet->saveDetails($data);

        return back()->with('success', 'Pet added!');
    }

    public function editPet(Request $request, $id)
    {
        $data = $this->validatePet($request);

        $pet = pet_model::findOrFail($id);
        $pet->update($data);
        $pet->saveDetails($data);

        return redirect()->route('Show_Pet_Details', $pet->getKey());
    }
}