@extends('layouts.header')
@section('content')
@section("title", "Inicio")
    <div>
        <h1 class="titleStyle">Inicio</h1>
    </div>
    <div style="margin-bottom: 40px;">
        <p style="font-size: 30px;">{{ $saludo }} {{ Auth::user()->name }}</p>
        <p>Última conexión: {{ Auth::user()->cuenta->Ultimo_acceso }}</p>
    </div>
    <div>
        <p style="font-size: 30px;">Patrimonio</p>
        <div>
            <p id="balanceShow" style="font-size: 30px;">{{ Auth::user()->cuenta->Saldo }}€</p>
            <p id="balanceHide" style="display: none; font-size: 30px;">-----</p>
        </div>
        <div style="margin-top: 10px; display: flex; gap: 15px;">
            <p>Ocultar patrimonio</p>
            <label class="switch">
                <input type="checkbox" id="botonSaldo">
                <span class="slider round"></span>
            </label>
        </div>
        <div style="margin-top: 20px;">
            <p style="font-size: 30px;">Opciones rápidas</p>
            <a href="{{ route('tarjetas') }}" class="estiloBoton botonIntro">Ver tarjetas</a>
            <a href="{{ route('transferencias') }}" class="estiloBoton botonIntro">Realizar transferencias</a>
            <a href="{{ route('buzon') }}" class="estiloBoton botonIntro">Ver notificaciones</a>
        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            var boton = document.getElementById("botonSaldo");
            var saldoMostrar = document.getElementById("balanceShow");
            var saldoOcultar = document.getElementById("balanceHide");

            boton.addEventListener('click', function() {
                if (saldoMostrar.style.display === 'none') {
                    saldoMostrar.style.display = 'inline';
                    saldoOcultar.style.display = 'none';
                } else {
                    saldoMostrar.style.display = 'none';
                    saldoOcultar.style.display = 'inline';
                }
            });
        });
    </script>
@endsection