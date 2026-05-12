@extends('layouts.header')
@section('content')
@section("title", "Edición de usuario")
    <div>
        <h1 class="titleStyle">Edición de usuario</h1>
    </div>
    <div>
        <form action="{{ route('usuario.actualizar') }}" method="POST">
            @csrf
            @method('PUT')
            <div class="editarUsuarioItem">
                <label for="name">Nombre</label>
                <input type="text" name="name" value="{{ old('name', $usuario->name) }}" style="width: 100px;">
                @error('name')
                    <span style="color: red;">{{ $message }}</span>
                @enderror
            </div>
            <div class="editarUsuarioItem">
                <label for="Apellido">Apellido</label>
                <input type="text" name="Apellido" value="{{ old('Apellido', $usuario->Apellido) }}" style="width: 200px;">
                @error('Apellido')
                    <span style="color: red;">{{ $message }}</span>
                @enderror
            </div>
            <div class="editarUsuarioItem">
                <label for="Telefono">Teléfono</label>
                <input type="text" name="Telefono" value="{{ old('Telefono', $usuario->Telefono) }}">
                @error('Telefono')
                    <span style="color: red;">{{ $message }}</span>
                @enderror
            </div>
            <div class="editarUsuarioItem">
                <label for="Ciudad">Ciudad</label>
                <input type="text" name="Ciudad" value="{{ old('Ciudad', $usuario->Ciudad) }}">
                @error('Ciudad')
                    <span style="color: red;">{{ $message }}</span>
                @enderror
            </div>
            <div class="editarUsuarioItem">
                <label for="Direccion">Dirección</label>
                <input type="text" name="Direccion" value="{{ old('Direccion', $usuario->Direccion) }}" style="width: 200px;">
                @error('Direccion')
                    <span style="color: red;">{{ $message }}</span>
                @enderror
            </div>
            <div class="editarUsuarioItem">
                <label for="email">Correo electrónico</label>
                <input type="text" name="email" value="{{ old('email', $usuario->email) }}" style="width: 300px;">
                @error('email')
                    <span style="color: red;">{{ $message }}</span>
                @enderror
            </div>
            <button type="submit" class="estiloBoton" style="margin-top: 10px; margin-bottom: 20px;">Guardar cambios</button>
            <a href="{{ route('usuario') }}" class="estiloBoton">Descartar cambios</a>
        </form>
    </div>
@endsection