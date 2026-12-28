<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class adoption_application_model extends Model
{
    use HasFactory;

    protected $table = 'Adoption_Applications';
    public $timestamps = false;

    protected $fillable = [
        'Pet_Id', 
        'Adopter_Id', 
        'Status', 
        'Reason'
    ];

    public function adopter()
    {
        return $this->belongsTo(adopter_model::class, 'Adopter_Id');
    }

    public function pet()
    {
        return $this->belongsTo(pet_model::class, 'Pet_Id');
    }
}