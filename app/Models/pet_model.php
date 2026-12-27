<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class pet_model extends Model
{
    use HasFactory;

    protected $table = "Pets";
    public $timestamps = false;

    protected $fillable = [
        'Name',
        'Species',
        'Breed',
        'Age',
        'Gender',
        'Description',
        'Image',
        'Adoption_Status',
        'Adopted_By',
        'Arrived_Here'
    ];

    public function Dogs(){
        return $this->hasMany(dog_model::class);
    }

    public function Cats(){
        return $this->hasMany(cat_model::class);
    }
}
