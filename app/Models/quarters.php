<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class quarters extends Model
{
    use HasFactory;

    //Relaciones

    public function soldiers() {
        return $this -> hasMany('App\Models\soldier');
    }
}
