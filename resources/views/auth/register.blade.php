@extends("layouts.default")
@section("title", "Registro")
@section("content")
    <!-- <title>Creación de cuenta</title> -->
    <div class="header">
        <div class="headerLogo" style="width: 100%;">
            <img src="{{ asset('images/logoHeader-removebg-preview.png') }}" alt="Logo BVE" style="max-height:100%; max-width:100%; margin-left: 2%;">
        </div>
    </div>
    <main class="container mt-5">
        <div class="container" style="padding-top: 50px; height: calc(100vh - 80px);">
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
                        <h3 class="card-header text-center">Crear cuenta</h3>
                        <div class="card-body">
                            <form method="POST" action="{{route('register.post')}}">
                                @csrf
                                <div class="form-groupmb-3">
                                    <input type="text" placeholder="Nombre" name="name" id="name" class="form-control" required autofocus>
                                    @if ($errors -> has('name'))
                                        <span class="text-danger">{{ $errors->first('name') }}</span>
                                    @endif
                                </div>
                                <div class="form-groupmb-3">
                                    <input type="text" placeholder="Apellido" name="lastName" id="lastName" class="form-control" required autofocus>
                                    @if ($errors -> has('lastName'))
                                        <span class="text-danger">{{ $errors->first('lastName') }}</span>
                                    @endif
                                </div>
                                <div class="form-groupmb-3">
                                    <input type="text" placeholder="DNI" name="dni" id="dni" class="form-control" required autofocus>
                                    @if ($errors -> has('dni'))
                                        <span class="text-danger">{{ $errors->first('dni') }}</span>
                                    @endif
                                </div>
                                <div class="form-groupmb-3">
                                    <input type="text" placeholder="Teléfono" name="telf" id="telf" class="form-control" required autofocus>
                                    @if ($errors -> has('telf'))
                                        <span class="text-danger">{{ $errors->first('telf') }}</span>
                                    @endif
                                </div>
                                <div class="form-groupmb-3">
                                    <input type="text" placeholder="Ciudad" name="city" id="city" class="form-control" required autofocus>
                                    @if ($errors -> has('city'))
                                        <span class="text-danger">{{ $errors->first('city') }}</span>
                                    @endif
                                </div>
                                <div class="form-groupmb-3">
                                    <input type="text" placeholder="Dirección" name="address" id="address" class="form-control" required autofocus>
                                    @if ($errors -> has('address'))
                                        <span class="text-danger">{{ $errors->first('address') }}</span>
                                    @endif
                                </div>
                                <div class="form-groupmb-3">
                                    <input type="text" placeholder="Correo electrónico" name="email" id="email" class="form-control" required autofocus>
                                    @if ($errors -> has('email'))
                                        <span class="text-danger">{{ $errors->first('email') }}</span>
                                    @endif
                                </div>
                                <div class="form-groupmb-3">
                                    <label for="birthDate">Fecha de nacimiento</label>
                                    <input type="date" placeholder="Fecha de nacimiento" name="birthDate" id="birthDate" class="form-control" required autofocus>
                                    @if ($errors -> has('birthDate'))
                                        <span class="text-danger">{{ $errors->first('birthDate') }}</span>
                                    @endif
                                </div>
                                <div class="form-group mb-3">
                                    <input type="password" placeholder="Contraseña" class="form-control" id="password" name="password" required autofocus>
                                    @if ($errors -> has('password'))
                                        <span class="text-danger">{{ $errors->first('password') }}</span>
                                    @endif
                                </div>
                                <div class="d-grid mx-auto">
                                    <button type="submit" class="btn btn-primary">Crear cuenta</button>
                                </div>
                            </form>
                            <div class="d-grid mx-auto" style="margin-top: 5px">
                                <button onclick="window.location.href='{{route('login')}}'" class="btn btn-primary">Iniciar sesión</button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>  
        </div>
    </main>
@endsection