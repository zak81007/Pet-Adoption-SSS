<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class adopter_model extends Model
{
    use HasFactory;

    protected $table = 'Adopters';
    public $timestamps = false;

    protected $fillable = [
        'Name', 
        'Email', 
        'Phone', 
        'Address'
    ];

    public function applications()
    {
        return $this->hasMany(adoption_application_model::class, 'Adopter_Id');
    }
}
