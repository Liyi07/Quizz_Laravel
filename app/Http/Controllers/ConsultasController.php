<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\quarters;
use App\Models\armyCorp;
use App\Models\companie;
use App\Models\service;
use App\Models\soldier;
use App\Models\soldierService;



class ConsultasController extends Controller
{

    public function Quarter () {
        $quarter = quarters::find(1);
        return $quarter;
    }

    public function ArmyCorp() {
        $armyCorp = armyCorp::all();
        return $armyCorp;
    }

    public function Company() {
        $company = companie::find(2);
        return $company;
    }

    public function Service() {
        $service = service::find(2);
        return $service;
    }

    public function Soldier() {
        $soldier = soldierService::all();
        return $soldier;
    }
    public function SoldierService() {
        $soldierService = soldierService::all();
        return $soldierService;
    }




}
