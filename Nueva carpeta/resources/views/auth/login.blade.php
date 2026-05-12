@extends("layouts.default")
@section("title", "Inicio de sesión")
@section("content")
    <!-- <title>Inicio de sesión</title> -->
    <div class="header">
        <div class="headerLogo" style="width: 100%;">
            <img src="{{ asset('images/logoHeader-removebg-preview.png') }}" alt="Logo BVE" style="max-height:100%; max-width:100%; margin-left: 2%;">
        </div>
    </div>
    <main class="container mt-5">
        <div class="container" style="padding-top: 80px; height: calc(100vh - 80px);">
            <div class="row justify-content-center">
                <div class="col-md-4">
                    @if(session()->has('success'))
                        <div class="alert alert-success">
                            {{ session()->get('success') }}
                        </div>
                    @endif
                    @if(session()->has('error'))
                        <div class="alert alert-error">
                            {{ session()->get('error') }}
                        </div>
                    @endif
                    <div class="card">
                        <h3 class="card-header text-center">Iniciar sesión</h3>
                        <div class="card-body">
                            <form method="POST" action="{{route('login.post')}}">
                                @csrf
                                <div class="form-groupmb-3">
                                    <input type="text" placeholder="Correo electrónico" name="email" id="email" class="form-control" required autofocus>
                                    @if ($errors -> has('email'))
                                        <span class="text-danger">{{ $errors->first('email') }}</span>
                                    @endif
                                </div>
                                <div class="form-group mb-3">
                                    <input type="password" placeholder="Contraseña" class="form-control" id="password" name="password" required autofocus>
                                    @if ($errors -> has('password'))
                                        <span class="text-danger">{{ $errors->first('password') }}</span>
                                    @endif
                                </div>
                                <div class="d-grid mx-auto">
                                    <button type="submit" class="btn btn-primary">Iniciar sesión</button>
                                </div>
                            </form>
                            <div class="d-grid mx-auto" style="margin-top: 5px">
                                <button onclick="window.location.href='{{route('register')}}'" class="btn btn-primary">Registrarse</button>
                            </div>
                            <div class="d-grid mx-auto" style="margin-top: 5px">
                                <button onclick="window.location.href='{{route('password.request')}}'" class="btn btn-primary">¿Olvidaste tu contraseña?</button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>  
        </div>
    </main>
@endsection