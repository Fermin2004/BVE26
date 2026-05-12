<title>Movimientos</title>
<script>
</script>
@extends('layouts.header')
@section('content')
    <div>
        <h1 class="titleStyle">Movimientos</h1>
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
    <p style="font-size: 30px;">Hacer movimiento</p>
    <div class="estiloCuerpoTabla">
        <div class="estiloCuerpo">
            <form action="{{ route('movimientos.realizar') }}" method="POST">
            @csrf
            @if ($tarjetas->isEmpty())
                <label for="selectTarjeta">Tarjeta a usar</label>
                <select name="selectTarjeta" id="selectTarjeta" disabled style="display: flex;">
                    <option value="">No dispone de tarjetas</option>
                </select>

                <label for="destino">Destino</label>
                <input type="text" name="destino" id="destino" disabled style="display: flex;">

                <label for="cantidad">Cantidad</label>
                <input type="number" name="cantidad" style="display: flex;" disabled>

                <label for="notas">Detalles</label>
                <textarea name="notas" id="notas" rows="3" style="display: flex;" disabled></textarea>

                <label for="fecha">Fecha llegada</label>
                <input type="date" name="fecha" id="fecha" style="display: flex;" disabled>

                <button type="submit" class="estiloBoton" style="margin-top: 10px;" disabled>Ejecutar</button>
            @else
                <label for="selectTarjeta">Tarjeta a usar</label>
                <select name="selectTarjeta" id="selectTarjeta" style="display: flex;">
                    @foreach($tarjetas as $tarjeta)
                        <option value="{{ $tarjeta->id_tarjeta }}">{{ $tarjeta->Tipo_tarjeta}} - ****{{ substr($tarjeta->PAN, -4) }}</option>
                    @endforeach
                </select>

                <label for="destino">Destino</label>
                <input type="text" name="destino" id="destino" value="{{ old('destino') }}" style="display: flex;">
                @error('destino')
                        <span style="color: red;">{{ $message }}</span><br>
                @enderror

                <label for="cantidad">Cantidad</label>
                <input type="number" name="cantidad" value="{{ old('cantidad') }}" style="display: flex;" step="0.01">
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

                <button type="submit" class="estiloBoton" style="margin-top: 10px;">Ejecutar</button>
            @endif
            </form>
        </div>

        <div class="estiloTabla">
            <p style="font-size: 30px;">Historial</p>
            @if(auth()->user()->cuenta->movimientos->isEmpty())
                <p>No se han realizado movimientos</p>
            @else
                <table class="tablaTransferencias">
                    <tr>
                        <th>Tarjeta</th>
                        <th>Cantidad</th>
                        <th>Destino</th>
                        <th>Fecha</th>
                        <th>Detalles</th>
                    </tr>
                    @foreach(auth()->user()->cuenta->movimientos as $movimiento)
                        <tr>
                            <td data-label="Tarjeta">*{{ substr($movimiento->tarjeta->PAN, -4) }}</td>
                            <td data-label="Cantidad">{{ $movimiento->Cantidad}}</td>
                            <td data-label="Destino">{{ $movimiento->Destino}}</td>
                            <td data-label="Fecha">{{ $movimiento->Fecha_hora}}</td>
                            <td data-label="Detalles">{{ $movimiento->Nota}}</td>
                        </tr>
                    @endforeach
                </table>
            @endif
        </div>
    </div>
@endsection