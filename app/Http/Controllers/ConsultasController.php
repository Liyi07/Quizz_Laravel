<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\quarters;
use App\Models\armyCorp;
use App\Models\companie;
use App\Models\service;
use App\Models\soldierService;


class ConsultasController extends Controller
{
    

    public function Quarter() {
        $quarter = quarters::all();
        return $quarter;
    }

    public function ArmyCorp() {
        $armyCorp = armyCorp::all();
        return $armyCorp;
    }

    public function Company() {
        $company = companie::all();
        return $company;
    }

    public function Service() {
        $service = service::all();
        return $service;
    }

    public function Soldier() {
        $soldier = soldierService::all();
        return $soldier;
    }

}
