<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class EditUsuController extends Controller
{
    public function edit() {
        $usuario = auth()->user();
        return view ('usuario.editUsu', compact('usuario'));
    }

    public function update(Request $request) {
        $request->validate([
            'name' => 'required|string|max:255',
            'Apellido' => 'required|string|max:255',
            'Telefono' => 'required|min:9',
            'Ciudad' => 'required|string',
            'Direccion' => 'required|string',
            'email' => 'required|email|unique:clientes,email,' . auth()->id() . ',id_cliente',
        ], [
            'name.required' => 'El campo nombre es obligatorio.',
            'name.string' => 'No puede escribir números.',
            'name.max' => 'Excede el máximo de carácteres.',
            'Apellido.required' => 'El campo apellido es obligatorio.',
            'Apellido.string' => 'El campo apellido es obligatorio.',
            'Apellido.max' => 'Excede el máximo de carácteres.',
            'Telefono.required' => 'El campo teléfono es obligatorio.',
            'Telefono.min' => 'Se requiere un número de 9 carácteres',
            'Ciudad.required' => 'El campo ciudad es obligatorio.',
            'Ciudad.string' => 'No puede escribir números.',
            'Direccion.required' => 'El campo dirección es obligatorio.',
            'Direccion.string' => 'No puede escribir números.',
            'email.required' => 'El campo email es obligatorio.',
            'email.email' => 'El campo email debe ser una dirección de correo válida.',
            'email.unique' => 'El email ya está en uso por otro usuario.',
        ]);

        $usuario = auth()->user();
        $usuario->update([
            'name' => $request->name,
            'Apellido' => $request->Apellido,
            'Telefono' => $request->Telefono,
            'Ciudad' =>$request->Ciudad,
            'Direccion' => $request->Direccion,
            'email' => $request->email,
        ]);

        return redirect()->route('usuario')->with('success', 'Información actualizada correctamente');
    }
}
