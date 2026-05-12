@extends('layouts.header')
@section('content')
@section("title", "Tarjetas")
    <div>
        <h1 class="titleStyle">Tarjetas</h1>
    </div>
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
        <p style="font-size: 20px;">Cuenta {{ Auth::user()->cuenta->IBAN }} - {{ Auth::user()->cuenta->Saldo }}€</p>
    </div>
    @if ($tarjetas->isEmpty())
        <p style="font-size: 30px;">No tiene tarjetas activas</p>
    @else
        @foreach($tarjetas as $tarjeta)
            <div class="tarjetaItem">
                <div style="padding: 20px; align-items: center;">
                    <p style="font-size: 20px;">Tarjeta {{ $tarjeta->Tipo_tarjeta }}</p>
                    @if($tarjeta->Tipo_tarjeta === 'Crédito')
                        <img src="{{ asset('images/credito.png') }}" alt="Su tarjeta crédito" style="border-radius: 10px; width: 200px;">
                    @else
                        <img src="{{ asset('images/debito.png') }}" alt="Su tarjeta débito" style="border-radius: 10px; width: 200px;">
                    @endif
                </div>
                <div style="flex-grow: 1; padding: 15px; display: flex; flex-direction: column; justify-content: space-between;">
                    <div>
                        <p>PAN: {{ $tarjeta->PAN }}</p>
                    </div>
                    <div style="display: flex;">
                        <a class="estiloBoton" href="{{ route('tarjetas.detalles', $tarjeta->id_tarjeta) }}" style="margin-right: 5px;">Ver datos</a>
                        
                        <button type="button" class="estiloBoton" onclick="borrarTarjeta({{ $tarjeta->id_tarjeta}})">
                            <img src="{{ asset('images/basura.png')}}" width="25" alt="Borrar tarjeta">
                        </button>

                        <form id="formBorrar-{{ $tarjeta->id_tarjeta }}" action="{{ route('tarjetas.borrar', $tarjeta->id_tarjeta)}}" method="POST" style="display: none;">
                            @csrf
                            @method('DELETE')
                            <input type="hidden" name="password" id="contra-{{$tarjeta->id_tarjeta}}">
                        </form>
                        @if($tarjeta->Tipo_tarjeta === 'Crédito')
                            <div style="display: flex; margin-left: 10px;">
                                <p>Saldo disponible {{ $tarjeta->Saldo}}€</p>
                            </div>
                        @endif
                    </div>
                </div>
            </div>
        @endforeach
    @endif
    <a class="estiloBoton" href="{{ route('tarjetas.crear') }}">Solicitar tarjeta</a>
    <script>
    function borrarTarjeta(id) {
        Swal.fire({
            title: '¿Eliminar tarjeta?',
            text: "Introduzca su contraseña.",
            input: 'password',
            inputAttributes: { autocapitalize: 'off'},
            showCancelButton: true,
            confirmButtonColor: '#3085d6',
            cancelButtonColor: '#d33',
            confirmButtonText: 'Eliminar',
            preConfirm: (password) => {
                if (!password) {Swal.showValidationMessage('Escriba su contraseña.');}
                return password;
                }
            }).then((result) => {
                if (result.isConfirmed) {
                    document.getElementById('contra-' + id).value = result.value;
                    document.getElementById('formBorrar-' + id).submit();
                }
            });
        }
    </script>
@endsection