<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class adopter_model extends Model
{
    use HasFactory;

    protected $fillable = [
        'Name',
        'Email',
        'Phone',
        'Address'
    ];

    public function adopterApplication(){
        return $this->belongsTo(adoption_application_model::class);
    }
}
