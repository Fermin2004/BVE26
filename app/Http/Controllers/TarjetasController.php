<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Tarjeta;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\DB;

class TarjetasController extends Controller
{
    public function index() {
        $tarjetas = auth()->user()->tarjetas;
        return view('tarjetas.tarjetas', compact('tarjetas'));
    }

    public function show() {
        $tarjeta = Tarjeta::findOrFail(request('id'));

        if ($tarjeta->cuenta->id_cliente !== auth()->id()) {
            abort(403, 'Esta tarjeta no te pertenece.');
        }

        return view('tarjetas.detalles', compact('tarjeta'));
    }

    public function destroy(Request $request, $id) {
        $usuario = auth()->user();

        if (!Hash::check($request->password, $usuario->password)) {
            return back()->withErrors(['error' => 'Contraseña incorrecta.']);
        }

        $tarjeta = Tarjeta::findOrFail($id);

        if ($tarjeta->cuenta->id_cliente == $usuario->id_cliente) {
            $tarjeta->delete();
            return redirect()->route('tarjetas')->with('success', 'Se ha eliminado la tarjeta.');
        }

        return abort(403);
    }

    public function create() {
        return view('tarjetas.crear');
    }

    public function store(Request $request) {
        $request->validate([
            'tipo' => 'required|in:Débito,Crédito',
            'pin' => 'required|string|max:4',
            'formato' => 'required|in:Física,Digital'
        ], [
            'tipo.required' => 'Debe elegir un tipo de tarjeta.',
            'tipo.in' => 'Debe elegir un tipo de tarjeta',
            'pin.required' => 'Debe escribir un PIN.',
            'pin.string' => 'Debe escribir un PIN.',
            'pin.max' => 'El PIN debe tener 4 números.',
            'formato.required' => 'Debe elegir un formato.',
            'formato.in' => 'Debe elegir un formato.',
        ]);

        try {
            DB::transaction(function() use ($request) {
                $tarjeta = new Tarjeta();
                $tarjeta->id_cuenta = auth()->user()->cuenta->id_cuenta;
                $tarjeta->PAN = rand(4000, 4999) . ' ' . rand(1000, 9999) . ' ' . rand(1000, 9999) . ' ' . rand(1000, 9999);
                $tarjeta->Saldo = 0.00;
                $tarjeta->Tipo_tarjeta = $request->tipo;
                $tarjeta->PIN = $request->pin;
                $tarjeta->Fec_expiracion = now()->addYears(5)->format('Y-m-d');
                $tarjeta->Estado = 'Habilitada';
                $tarjeta->Formato = $request->formato;
                $tarjeta->save();

                auth()->user()->cuenta->buzon()->create([
                    'id_cuenta' => auth()->user()->cuenta->id_cuenta,
                    'Asunto' => 'Nueva tarjeta creada',
                    'Contenido' => 'Se ha creado una nueva tarjeta con PAN ' . $tarjeta->PAN,
                    'Fecha_envio' => now(),
                ]);
            });
        }

        catch (\Exception $e) {
            return back()->withErrors(['error' => 'Se ha producido un error.']);
        }

        return redirect()->route('tarjetas')->with('success', 'Tarjeta creada correctamente.');
    }
}
