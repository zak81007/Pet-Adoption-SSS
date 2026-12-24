<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class adoption_application_model extends Model
{
    use HasFactory;

    protected $fillable = [
        'Pet_Id',
        'Adopter_Id',
        'Status',
        'Reason',
    ];

    public function adopters(){
        return $this->hasOne(adopter_model::class);
    }

    public function pets(){
        return $this->hasOne(pet_model::class);
    }
}
