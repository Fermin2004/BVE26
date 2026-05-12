<?php

namespace App\Http\Controllers;
use App\Models\Cliente;
use App\Models\Cuenta;
use Illuminate\Http\Request;

class InicioController extends Controller
{
    public function index() {
        $hora = now()->hour;
        $saludo;

        if ($hora >= 6 && $hora < 12) {
            $saludo = "Buenos días, ";
        } 
        elseif ($hora >= 12 && $hora < 20) {
            $saludo = "Buenas tardes, ";
        }
        else {
            $saludo = "Buenas noches, ";
        }

        return view('inicio', compact('saludo'));
    }
}