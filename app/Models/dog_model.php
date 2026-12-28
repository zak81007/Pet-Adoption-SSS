<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class dog_model extends Model
{
    use HasFactory;

    protected $table = 'dogs';
    public $timestamps = false;

    protected $fillable = [
        'Pet_ID',
        'Training_Level',
        'Excercise_Needs',
        'Good_With_Children'
    ];

    public function Pet(){
        return $this->belongsTo(pet_model::class);
    }
}
