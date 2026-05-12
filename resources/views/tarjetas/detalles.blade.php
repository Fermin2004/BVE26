<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
@extends('layouts.header')
@section('content')
@section("title", "Detalles de tarjeta")
    <div>
        <h1 class="titleStyle">Detalles de tarjeta</h1>
    </div>
    <p style="font-size: 30px;">Tarjeta {{ $tarjeta->PAN}}</p>
    @if($tarjeta->Tipo_tarjeta === 'Crédito')
        <img src="{{ asset('images/credito.png') }}" style="border-radius: 10px; width: 300px;" alt="Tarjeta de crédito">
    @else
        <img src="{{ asset('images/debito.png') }}" style="border-radius: 10px; width: 300px;" alt="Tarjeta de crédito">
    @endif
    <p style="margin-top: 10px;">Tipo de tarjeta - {{ $tarjeta->Tipo_tarjeta}}</p>
    @if($tarjeta->Tipo_tarjeta === 'Crédito')
        <p>Saldo disponible - {{ $tarjeta->Saldo}}€</p>
    @endif
    <p>PIN - {{ $tarjeta->PIN}}</p>
    <p>Fecha expiración - {{ $tarjeta->Fec_expiracion}}</p>
@endsection