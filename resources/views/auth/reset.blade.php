@extends("layouts.default")
@section("title", "Nueva contraseña")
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
                    {{-- Mensajes de feedback --}}
                    @if(session()->has('status'))
                        <div class="alert alert-success">
                            {{ session()->get('status') }}
                        </div>
                    @endif
                    @if(session()->has('error'))
                        <div class="alert alert-danger">
                            {{ session()->get('error') }}
                        </div>
                    @endif

                    <div class="card">
                        <h3 class="card-header text-center">Nueva contraseña</h3>
                        <div class="card-body">
                            <form method="POST" action="{{ route('password.update') }}">
                                @csrf
                                {{-- Token oculto obligatorio --}}
                                <input type="hidden" name="token" value="{{ $token }}">

                                <div class="form-group mb-3"> {{-- Espacio corregido --}}
                                    <input type="email" placeholder="Correo electrónico" name="email" id="email" class="form-control" value="{{ old('email') }}" required autofocus>
                                    @if ($errors->has('email'))
                                        <span class="text-danger">{{ $errors->first('email') }}</span>
                                    @endif
                                </div>

                                <div class="form-group mb-3">
                                    <input type="password" placeholder="Nueva contraseña" name="password" id="password" class="form-control" required>
                                    @if ($errors->has('password'))
                                        <span class="text-danger">{{ $errors->first('password') }}</span>
                                    @endif
                                </div>

                                <div class="form-group mb-3">
                                    <input type="password" placeholder="Confirmar contraseña" name="password_confirmation" id="password_confirmation" class="form-control" required>
                                    @if ($errors->has('password_confirmation'))
                                        <span class="text-danger">{{ $errors->first('password_confirmation') }}</span>
                                    @endif
                                </div>

                                <div class="d-grid mx-auto">
                                    <button type="submit" class="btn btn-primary">Actualizar contraseña</button>
                                </div>
                            </form>

                            <div class="d-grid mx-auto" style="margin-top: 5px">
                                <button onclick="window.location.href='{{ route('login') }}'" class="btn btn-primary">Iniciar sesión</button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </main>
@endsection