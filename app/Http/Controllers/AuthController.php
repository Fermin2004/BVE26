<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Password;
use App\Models\Cuenta;
use Carbon\Carbon;

class AuthController extends Controller
{
    public function login()
    {
        return view('auth.login');
    }

    function loginPost(Request $request)
    {
        $request->validate([
            'email' => 'required|string|email|max:255|unique:users', /*|string|email|max:255|unique:users*/ 
            'password' => 'required|string', /*|string|min:8|confirmed*/
        ]);

        $credentials = $request->only('email', 'password');
        if (Auth::attempt($credentials)) {
            return redirect()->intended(route("inicio"));
        }

        return redirect(route("login"))->with('error', 'Credenciales incorrectas');
    }

    function register() {
        return view('auth.register');
    }

    function registerPost (Request $request) {
        $request->validate([
            'name' => 'required|string|max:255',
            'lastName' => 'required|string|max:255',
            'dni' => 'required|string|max:255',
            'telf' => 'required|string|min:9',
            'city' => 'required|string',
            'address' => 'required|string',
            'email' => 'required|email|unique:clientes', /*|string|email|max:255|unique:users*/
            'birthDate' => 'required|date', 
            'password' => 'string|required|min:8',
        ], [
            'name.required' => 'El campo nombre es obligatorio.',
            'name.string' => 'No puede escribir números.',
            'name.max' => 'Excede el máximo de carácteres.',
            'lastName.required' => 'El campo apellido es obligatorio.',
            'lastName.string' => 'No puede escribir números.',
            'lastName.max' => 'Excede el máximo de carácteres.',
            'dni.required' => 'El campo DNI es obligatorio.',
            'dni.string' => 'El campo DNI debe ser una cadena de texto.',
            'dni.max' => 'Excede el máximo de carácteres.',
            'telf.required' => 'El campo teléfono es obligatorio.',
            'telf.string' => 'El campo teléfono debe ser una cadena de texto.',
            'telf.min' => 'Se requiere un número de 9 carácteres',
            'city.required' => 'El campo ciudad es obligatorio.',
            'city.string' => 'No puede escribir números.',
            'address.required' => 'El campo dirección es obligatorio.',
            'address.string' => 'No puede escribir números.',
            'email.required' => 'El campo email es obligatorio.',
            'email.email' => 'El campo email debe ser una dirección de correo válida.',
            'email.unique' => 'El email ya está en uso por otro usuario.',
            'birthDate.required' => 'El campo fecha de nacimiento es obligatorio.',
            'birthDate.date' => 'El campo fecha de nacimiento debe ser una fecha válida.',
            'password.string' => 'La contraseña debe ser una cadena de texto.',
            'password.required' => 'El campo contraseña es obligatorio.',
            'password.min' => 'La contraseña debe tener al menos 8 caracteres.',
        ]);

        try {
            DB::transaction(function () use ($request) {
                $user = new User();
                $user->name = $request->name;
                $user->Apellido = $request->lastName;
                $user->DNI = $request->dni;
                $user->Telefono = $request->telf;
                $user->Ciudad = $request->city;
                $user->Direccion = $request->address;
                $user->email = $request->email;
                $user->Fec_nacimiento = $request->birthDate;
                $user->password = Hash::make($request->password);
                $user->save();

                Cuenta::create([
                    'id_cliente' => $user->id_cliente,
                    'IBAN' => 'ES' . rand(10, 99) . '0001' . rand(10000000, 99999999),
                    'Saldo' => 0.00,
                    'Fec_creacion' => Carbon::now()->format('Y-m-d'),
                    'Ultimo_acceso' => Carbon::now()->format('Y-m-d'),
                    'Tipo_cuenta' => 'Nomina',
                    'Estado' => 'Abierta'
                ]);
            });

            return redirect()->route('login')->with('success', 'Se ha registrado con éxito');
        }

        catch (\Exception $e) {
            return redirect()->route('register')->with('error', 'Error al registrar el usuario' . $e);
        }
    }

    public function logout(Request $request) {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect('/login');
    }

    function password() {
        return view('auth.password');
    }

    function store(Request $request) {
        $request->validate([
            'email' => 'required|email|exists:clientes,email',
        ], [
            'email.required' => 'El campo email es obligatorio.',
            'email.email' => 'El campo email debe ser una dirección de correo válida.',
            'email.exists' => 'No se encontró ningún usuario con ese email.',
        ]);

        $status = Password::sendResetLink($request->only('email'));

        return $status === Password::RESET_LINK_SENT
            ? back()->with('status', 'Se ha enviado el enlace a su correo.')
            : back()->withErrors('email', 'No se pudo enviar el enlace de restablecimiento.');
    }

    public function resetForm($token) {
        return view('auth.reset', ['token' => $token]);
    }

    public function updatePassword(Request $request) {
        $request->validate([
            'token' => 'required',
            'email' => 'required|email|exists:clientes,email',
            'password' => 'required|string|min:8|confirmed',
        ], [
            'token.required' => 'El token es obligatorio.',
            'email.required' => 'El campo email es obligatorio.',
            'email.email' => 'El campo email debe ser una dirección de correo válida.',
            'email.exists' => 'No se encontró ningún usuario con ese email.',
            'password.required' => 'El campo contraseña es obligatorio.',
            'password.string' => 'La contraseña debe ser una cadena de texto.',
            'password.min' => 'La contraseña debe tener al menos 8 caracteres.',
            'password.confirmed' => 'Las contraseñas no coinciden.',
        ]);

        $status = Password::reset(
            $request->only('email', 'password', 'password_confirmation', 'token'),
            function ($user, $password) {
                $user->forceFill([
                    'password' => Hash::make($password)
                ])->save();
            }
        );

        return $status === Password::PASSWORD_RESET
            ? redirect()->route('login')->with('status', 'Contraseña restablecida con éxito.')
            : back()->withErrors(['email' => 'No se pudo restablecer la contraseña.']);
    }
}