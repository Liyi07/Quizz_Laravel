<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class soldier extends Model
{
    use HasFactory;

    //Relaciones 

    public function companies() {
        return $this -> belongsTo('App\Models\compamies');
    }

    public function quarter() {
        return $this -> belongsTo('App\Models\quarter');
    }

    public function armyCorp() {
        return $this -> belongsTo('App\Models\armyCorp');
    }

    public function service() {
        return $this -> belongsToMany('App\Models\service');
    }
}
