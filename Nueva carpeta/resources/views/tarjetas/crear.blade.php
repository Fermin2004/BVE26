@extends('layouts.header')
@section('content')
@section("title", "Creación de tarjeta")
    <div>
        <h1 class="titleStyle">Creación de tarjeta</h1>
    </div>

    <form action="{{ route('tarjetas.guardar') }}" method="POST">
        @csrf
        <div class="editarUsuarioItem">
            <label for="tipo">Tipo de tarjeta</label>
            <select name="tipo" id="tipo" required>
                <option value="Débito">Débito</option>
                <option value="Crédito">Crédito</option>
            </select>
            @error('tipo')
                        <span style="color: red;">{{ $message }}</span><br>
            @enderror
        </div>
        
        <div class="editarUsuarioItem">
            <label for="pin">PIN</label>
            <input type="number" name="pin" id="pin">
            @error('pin')
                        <span style="color: red;">{{ $message }}</span><br>
            @enderror
        </div>

        <div class="editarUsuarioItem">
            <label for="formato">Formato de la tarjeta</label>
            <select name="formato" id="formato" required>
                <option value="Física">Física</option>
                <option value="Digital">Digital</option>
            </select>
            @error('formato')
                        <span style="color: red;">{{ $message }}</span><br>
            @enderror
        </div>

        <button type="submit" class="estiloBoton" style="margin-top: 10px;">Crear tarjeta</button>
        <a href="{{ route('tarjetas') }}" class="estiloBoton">Cancelar</a>
    </form>
@endsection