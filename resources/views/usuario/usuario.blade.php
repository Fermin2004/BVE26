<script>
</script>
@extends('layouts.header')
@section('content')
@section("title", "Usuario")
    <div>
        <h1 class="titleStyle">Área de usuario</h1>
    </div>
    <div>
        @if(session('success'))
            <div style="background: #17b59d; color: white; padding: 10px; border-radius: 10px;">
                {{ session('success') }}
            </div>
        @endif
        @if(session()->has('error'))
            <div style="background: #17b59d; color: white; padding: 10px; border-radius: 10px;">
                {{ session('error') }}
            </div>
        @endif
        <div>
            <p style="font-size: 30px;">Usuario</p>
            <div class="datosUsuarioItem">
                <p>Nombre - {{ Auth::user()->name }} {{ Auth::user()->Apellido }}</p>
            </div>
            <div class="datosUsuarioItem">
                <p>Teléfono - {{ Auth::user()->Telefono }}</p>
            </div>
            <div class="datosUsuarioItem">
                <p>Ciudad - {{ Auth::user()->Ciudad }}</p>
            </div>
            <div class="datosUsuarioItem">
                <p>Dirección - {{ Auth::user()->Direccion }}</p>
            </div>
            <div class="datosUsuarioItem">
                <p>Correo electrónico - {{ Auth::user()->email }}</p>
            </div>
            <a href="{{ route('usuario.editar') }}" class="estiloBoton"><img src="{{ asset('images/lapiz.png') }}" width="25" alt="Editar datos de usuario"></a>
        </div>
    </div>
    <div style="margin-top: 20px; padding-bottom: 20px;">
        <p style="font-size: 30px;">Datos de cuenta</p>
        <p>IBAN - {{ Auth::user()->cuenta->IBAN }}</p>
        <p>Tipo de cuenta - {{ Auth::user()->cuenta->Tipo_cuenta }}</p>
    </div>
@endsection