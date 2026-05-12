<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Cuenta;
use App\Models\Transferencia;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class TransferenciasController extends Controller
{
    public function index() {
        $transferencias = Transferencia::where('cuenta_origen_id', auth()->user()->cuenta->id_cuenta)
        ->orWhere('cuenta_destino_id', auth()->user()->cuenta->id_cuenta)
        ->orderBy('Fecha', 'desc')
        ->get();
        return view('transferencias', compact('transferencias'));
    }
    

    public function store(Request $request) {
        $ibanOrigen = auth()->user()->cuenta->IBAN;
        $ibanDestino = $request->iban;
        $cuentaOrigen = auth()->user()->cuenta;
        $cuentaDestino = Cuenta::where('IBAN', $ibanDestino)->first();

        $request->validate([
            'iban' => 'required|string',
            'cantidad' => 'required|numeric|min:0.01|max:' . $cuentaOrigen->Saldo,
            'fecha' => 'required|date|after_or_equal:today',
            'notas' => 'nullable|max:200'
        ], [
            'iban.required' => 'Debe introducir un IBAN.',
            'iban.string' => 'Debe introducir un IBAN.',
            'cantidad.required' => 'Debe introducir una cantidad.',
            'cantidad.numeric' => 'La cantidad debe ser un número.',
            'cantidad.min' => 'La cantidad debe ser al menos 0.01.',
            'cantidad.max' => 'No tiene suficiente saldo para realizar esta transferencia.',
            'fecha.required' => 'Debe introducir una fecha de llegada.',
            'fecha.date' => 'La fecha de llegada debe ser una fecha válida.',
            'fecha.after_or_equal' => 'La fecha de llegada no puede ser anterior a hoy.',
            'notas.max' => 'Las notas no pueden tener más de 200 caracteres.'
        ]);

        if ($ibanOrigen === $ibanDestino) {
            return back()->WithErrors(['error' => 'Ha introducido su propio IBAN.']);
        }

        if (!$cuentaDestino) {
            return back()->WithErrors(['error' => 'No existe una cuenta con ese IBAN.']);
        }

        try {
            DB::transaction(function() use ($request, $cuentaOrigen, $cuentaDestino) {
                $transferencia = new Transferencia();
                $transferencia->cuenta_origen_id = $cuentaOrigen->id_cuenta;
                $transferencia->cuenta_destino_id = $cuentaDestino->id_cuenta;
                $transferencia->Importe = $request->cantidad;
                $transferencia->Fecha = Carbon::parse($request->fecha)->format('Y-m-d');
                $transferencia->Extras = 0;
                $transferencia->Notas = $request->notas;
                $transferencia->save();

                $cuentaOrigen->decrement('Saldo', $request->cantidad);
                $cuentaDestino->increment('Saldo', $request->cantidad);

                auth()->user()->cuenta->buzon()->create([
                    'id_cuenta' => auth()->user()->cuenta->id_cuenta,
                    'Asunto' => 'Transferencia ejecutada',
                    'Contenido' => 'Se ha ejecutado una transferencia con cantidad ' . $request->cantidad . '€ y destino ' . $cuentaDestino->cliente->name . $cuentaDestino->cliente->Apellido . ' con IBAN ' . $cuentaDestino->IBAN,
                    'Fecha_envio' => now(),
                ]);

                $cuentaDestino->buzon()->create([
                    'id_cuenta' => $cuentaDestino->id_cuenta,
                    'Asunto' => 'Se ha recibido una transferencia',
                    'Contenido' => 'Se ha recibido una cantidad de ' . $request->cantidad . '€ de ' . $cuentaOrigen->cliente->name . $cuentaOrigen->cliente->Apellido . ' con IBAN ' . $cuentaOrigen->IBAN,
                    'Fecha_envio' => now(),
                ]);
            });
        }

        catch (\Exception $e) {
            return back()->WithErrors(['error' => "Se ha producido un error."]);
        }

        return redirect()->route('transferencias')->with('success', 'Se ha ejecutado la transferencia.');
    }
}
