<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\adopter_model;
use App\Models\adoption_application_model;
use App\Models\cat_model;
use App\Models\dog_model;
use App\Models\pet_model;
use function Laravel\Prompts\alert;

class PetAdoptionController extends Controller
{
    public function showAllPets()
    {
        $pets = pet_model::where('Adoption_Status', '!=', 'Adopted')
            ->get();

        return view('Pet_Listing', compact('pets'));
    }

    public function showTopPets()
    {
        $pets = pet_model::where('Adoption_Status', '!=', 'Adopted')
            ->limit(3)
            ->get();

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

    public function showApplication($id){
        $pet = pet_model::findOrFail($id);
        abort_unless($pet->Adoption_Status === 'Available', 404);

        return view('Adoption_Application', compact('pet'));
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

    public function application(Request $request, $id){
        $pet = pet_model::findOrFail($id);
        abort_unless($pet->Adoption_Status === 'Available', 404);

        $data = $request->validate([
            'Name' => 'required',
            'Email' => 'required|email',
            'Phone' => 'required',
            'Address' => 'required',
            'Reason' => 'required',
        ]);

        $adopter = adopter_model::firstOrCreate(['Email' => $data['Email']], $data);

        adoption_application_model::create([
            'Pet_Id' => $pet->getKey(),
            'Adopter_Id' => $adopter->getKey(),
            'Status' => 'Pending',
            'Reason' => $data['Reason'],
        ]);

        return redirect()->route('Pet_Details', $pet->getKey())
            ->with('success', 'Application sent!');
    }

    public function showApplications()
{
    $applications = adoption_application_model::with(['pet', 'adopter'])->get();

    return view('Applications_Page', compact('applications'));
}

public function updateApplication($id, $status)
{
    $application = adoption_application_model::findOrFail($id);
    abort_unless($application->Status === 'Pending', 403);

    if ($status === 'Approved') {
        abort_if($application->pet->Adoption_Status === 'Adopted', 403);

        $application->pet->update([
            'Adoption_Status' => 'Adopted',
            'Adopted_By' => $application->adopter->Name,
        ]);

        // reject everyone else waiting for this pet
        adoption_application_model::where('Pet_Id', $application->Pet_Id)
            ->where('Status', 'Pending')
            ->whereKeyNot($application->getKey())
            ->update(['Status' => 'Rejected']);
    }

    $application->update(['Status' => $status]);

    return back();
}

    public function DeletePet($id)
    {
        $pet = pet_model::findOrFail($id);

        $pet->dog()->delete();
        $pet->cat()->delete();
        adoption_application_model::where('Pet_Id', $pet->getKey())->delete();

        $pet->delete();

        return back()->with('success', 'Pet deleted!');
    }

}