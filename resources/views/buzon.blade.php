@extends('layouts.header')
@section('content')
@section("title", "Buzón")
    <div>
        <h1 class="titleStyle">Buzón</h1>
    </div>
    <div>
        @if ($mensajes->isEmpty())
            <p>No hay mensajes que leer.</p>
        @else
            <table class="tablaMensajes" style="padding-bottom: 40px;">
                <tr>
                    <th>Asunto</th>
                    <th>Contenido</th>
                    <th>Fecha</th>
                </tr>
                @foreach($mensajes as $mensaje)
                    <tr>
                        <td>{{ $mensaje->Asunto }}</td>
                        <td>{{ $mensaje->Contenido }}</td>
                        <td>{{ $mensaje->Fecha_envio }}</td>
                    </tr>
                @endforeach
            </table>
        @endif
    </div>
@endsection