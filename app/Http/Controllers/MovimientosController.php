<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Cuenta;
use App\Models\Tarjeta;
use App\Models\Movimiento;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class MovimientosController extends Controller
{
    public function index() {
        $tarjetas = auth()->user()->tarjetas;
        return view('movimientos', compact('tarjetas'));
    }

    public function store(Request $request) {
        $cantidad = $request->cantidad;
        $id = $request->selectTarjeta;
        $tarjeta = Tarjeta::find($id);

        $request->validate([
            'cantidad' => [
                'required',
                'numeric',
                'min:0.01',
                function ($attribute, $cantidad, $fail) use ($tarjeta) {
                    if ($tarjeta->Tipo_tarjeta === 'Crédito' && $cantidad > $tarjeta->Saldo) {
                        $fail('Se ha superado el límite del crédito de esta tarjeta.');
                    }
                    if ($tarjeta->Tipo_tarjeta === 'Débito' && $cantidad > auth()->user()->cuenta->Saldo) {
                        $fail('No tiene suficiente saldo en su cuenta.');
                    }
                }],
            'destino' => 'required|string',
            'fecha' => 'required|date|after_or_equal:today',
            'notas' => 'nullable|max:200'
        ], [
            'destino.required' => 'Debe introducir un destino.',
            'destino.string' => 'Debe introducir un destino.',
            'cantidad.required' => 'Debe introducir una cantidad.',
            'cantidad.numeric' => 'La cantidad debe ser un número.',
            'cantidad.min' => 'La cantidad debe ser al menos 0.01.',
            'fecha.required' => 'Debe introducir una fecha de llegada.',
            'fecha.date' => 'La fecha de llegada debe ser una fecha válida.',
            'fecha.after_or_equal' => 'La fecha de llegada no puede ser anterior a hoy.',
            'notas.max' => 'Las notas no pueden tener más de 200 caracteres.'
        ]);

        try {
            DB::transaction(function() use ($request, $tarjeta) {
                $movimiento = new Movimiento();
                $movimiento->id_tarjeta = $tarjeta->id_tarjeta;
                $movimiento->Destino = $request->destino;
                $movimiento->Cantidad = $request->cantidad;
                $movimiento->Fecha_hora = $request->fecha;
                $movimiento->Nota = $request->notas;
                $movimiento->save();

                if ($tarjeta->Tipo_tarjeta === 'Crédito') {
                    $tarjeta->decrement('Saldo', $request->cantidad);
                }
                else {
                    $cuenta = auth()->user()->cuenta;
                    $cuenta->decrement('Saldo', $request->cantidad);
                }

                auth()->user()->cuenta->buzon()->create([
                    'id_cuenta' => auth()->user()->cuenta->id_cuenta,
                    'Asunto' => 'Movimiento ejecutado',
                    'Contenido' => 'Se ha ejecutado un nuevo movimiento con cantidad ' . $request->cantidad . ' y destino ' . $request->destino,
                    'Fecha_envio' => now(),
                ]);
            });
        }

        catch (\Exception $e) {
            return back()->WithErrors(['error' => $e->getMessage()]);
        }

        return redirect()->route('movimientos')->with('success', 'Se ha ejecutado el movimiento.');
    }
}
