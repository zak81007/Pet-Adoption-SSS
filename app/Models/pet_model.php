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

    public function dog()
    {
        return $this->hasOne(dog_model::class, 'Pet_ID');
    }

    public function cat()
    {
        return $this->hasOne(cat_model::class, 'Pet_ID');
    }

    public function saveDetails(array $data)
    {
        if ($data['Species'] === 'Dog') {
            $this->cat()->delete();
            $this->dog()->updateOrCreate([], $data);
        } else {
            $this->dog()->delete();
            $this->cat()->updateOrCreate([], $data);
        }
    }
}
