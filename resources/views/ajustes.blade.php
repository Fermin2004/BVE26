@extends('layouts.header')
@section('content')
@section("title", "Ajustes")
    <div>
        <h1 class="titleStyle">Ajustes</h1>
    </div>
    <div>
        <div style="margin-top: 10px; display: flex; gap: 15px; align-items: center;">
            <p style="font-size: 30px;">Modo oscuro</p>
            <label class="switch">
                <input type="checkbox" id="botonOscuro">
                <span class="slider round"></span>
            </label>
        </div>
    </div>

    <script>
        const boton = document.getElementById("botonOscuro");

        if (localStorage.getItem('theme') === 'dark' && boton) {
            boton.checked = true;
        }

        boton.addEventListener('change', () => {
            if (boton.checked) {
                document.documentElement.setAttribute('data-theme', 'dark');
                localStorage.setItem('theme', 'dark');
            } 
            
            else {
                document.documentElement.removeAttribute('data-theme');
                localStorage.setItem('theme', 'light');
            }
        });
    </script>
@endsection