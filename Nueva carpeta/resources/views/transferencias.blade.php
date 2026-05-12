@extends('layouts.header')
@section('content')
@section("title", "Transferencias")
    <div>
        <h1 class="titleStyle">Transferencias</h1>
    </div>
    @if($errors->has('error'))
        <div style="background: #17b59d; color: white; padding: 10px; border-radius: 10px;">
            {{ $errors->first('error') }}
        </div>
    @endif
    @if(session('success'))
        <div style="background: #17b59d; color: white; padding: 10px; border-radius: 10px;">
            {{ session('success') }}
        </div>
    @endif
    <p style="font-size: 30px;">Hacer transferencia</p>
    <div class="estiloCuerpoTabla">
        <div class="estiloCuerpo">
            <form action="{{ route('transferencias.realizar') }}" method="POST">
            @csrf
            <div>
                <label for="iban">IBAN</label>
                <input type="text" name="iban" value="{{ old('iban') }}" style="display: flex;">
                @error('iban')
                        <span style="color: red;">{{ $message }}</span><br>
                @enderror
                <label for="cantidad">Cantidad</label>
                <input type="number" name="cantidad" value="{{ old('cantidad') }}" step="0.01" style="display: flex;">
                @error('cantidad')
                        <span style="color: red;">{{ $message }}</span><br>
                @enderror
                <label for="notas">Detalles</label>
                <textarea name="notas" id="notas" rows="3" style="display: flex;">{{ old('notas') }}</textarea>
                @error('notas')
                        <span style="color: red;">{{ $message }}</span>
                @enderror
                <label for="fecha">Fecha llegada</label>
                <input type="date" name="fecha" id="fecha" style="display: flex;" value="{{ old('fecha', date('Y-m-d')) }}">
                @error('fecha')
                        <span style="color: red;">{{ $message }}</span>
                @enderror
            </div>
            <button type="submit" class="estiloBoton" style="margin-top: 10px;">Ejecutar</button>
            </form>
        </div>

        <div class="estiloTabla">
            <p style="font-size: 30px;">Historial</p>

            @if ($transferencias->isEmpty())
                <p>No se han realizado transferencias</p>
            @else
                <table class="tablaTransferencias">
                    <tr>
                        <th>Cantidad</th>
                        <th>Destino</th>
                        <th>Fecha</th>
                        <th>Extras</th>
                        <th>Detalles</th>
                    </tr>
                    @foreach($transferencias as $transferencia)
                        <tr>
                            <td data-label="Cantidad">{{ $transferencia->Importe }}</td>
                            <td data-label="Destino">{{ $transferencia->cuentaDestino->cliente->name }}</td>
                            <td data-label="Fecha">{{ $transferencia->Fecha }}</td>
                            <td data-label="Extras">{{ $transferencia->Extras }}</td>
                            <td data-label="Detalles">{{ $transferencia->Notas }}</td>
                        </tr>
                    @endforeach
                </table>
            @endif
        </div>
    </div>
@endsection