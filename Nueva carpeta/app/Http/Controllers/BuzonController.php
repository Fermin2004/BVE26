<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class BuzonController extends Controller
{
    public function index() {
        $mensajes = auth()->user()->cuenta->buzon;
        return view('buzon', compact('mensajes'));
    }
}
