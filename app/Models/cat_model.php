<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class cat_model extends Model
{
    use HasFactory;

    protected $table = 'cats';
    public $timestamps = false;

    protected $fillable = [
        'Pet_ID',
        'Indoor_Only',
        'Litter_Trained',
        'Temperament'
    ];

    public function Pet(){
        return $this->belongsTo(pet_model::class);
    }
}
