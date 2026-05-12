@extends("layouts.default")
@section("title", "Restablecer contraseña")
@section("content")
    <div class="header">
        <div class="headerLogo" style="width: 100%;">
            <img src="{{ asset('images/logoHeader-removebg-preview.png') }}" alt="Logo BVE" style="max-height:100%; max-width:100%; margin-left: 2%;">
        </div>
    </div>

    <main class="container mt-5">
        <div class="container" style="padding-top: 80px; height: calc(100vh - 80px);">
            <div class="row justify-content-center">
                <div class="col-md-4">
                    @if(session()->has('status')) {{-- Laravel suele usar 'status' para éxito en passwords --}}
                        <div class="alert alert-success">
                            {{ session()->get('status') }}
                        </div>
                    @endif
                    @if($errors->any() && !$errors->has('email'))
                        <div class="alert alert-danger">
                            Hubo un problema al enviar el correo.
                        </div>
                    @endif

                    <div class="card">
                        <h3 class="card-header text-center">Restaurar contraseña</h3>
                        <div class="card-body">
                            <form method="POST" action="{{ route('password.email') }}">
                                @csrf
                                <div class="form-group mb-3"> {{-- Corregido espacio en mb-3 --}}
                                    <input type="text" placeholder="Correo electrónico" name="email" id="email" class="form-control" required autofocus>
                                    @if ($errors->has('email'))
                                        <span class="text-danger">{{ $errors->first('email') }}</span>
                                    @endif
                                </div>
                                
                                <div class="d-grid mx-auto">
                                    <button type="submit" class="btn btn-primary">Enviar correo</button>
                                </div>
                            </form>

                            <div class="d-grid mx-auto" style="margin-top: 5px">
                                <button onclick="window.location.href='{{ route('login') }}'" class="btn btn-primary">Iniciar sesión</button>
                            </div>
                        </div> {{-- Cerrando correctamente el card-body --}}
                    </div> {{-- Cerrando correctamente el card --}}
                </div>
            </div>
        </div>
    </main>
@endsection