<!DOCTYPE html>
<html lang="es">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
        <link href="{{ asset('css/app.css') }}" rel="stylesheet" type="text/css" >
        <link rel="icon" type="image/png" sizes="32x32" href="{{ asset('images/favicon/favicon-32x32.png') }}">
        <link rel="icon" type="image/png" sizes="16x16" href="{{ asset('images/favicon/favicon-16x16.png') }}">
        <link rel="shortcut icon" href="{{ asset('images/favicon/favicon.ico') }}">
        <link rel="manifest" href="{{ asset('images/favicon/site.webmanifest') }}">
        <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
        <script>
            if (localStorage.getItem('theme') === 'dark') {
                document.documentElement.setAttribute('data-theme', 'dark');
            }
        </script>
        <title>@yield('title', 'BVE')</title>
    </head>
    <body>
        <div class="header">
            <div class="headerLogo">
                <a href="{{ route('inicio') }}"><img src="{{ asset('images/logoHeader-removebg-preview.png') }}" alt="Logo BVE" style="max-height:100%; max-width:100%; margin-left: 2%;"></a>
            </div>

            <div class="headerName">
                <span style="color:white" id="spanMenu">{{ Auth::user()->name }} {{ Auth::user()->Apellido }}</span>
            </div>
            
            <div class="headerLog">
                <a href="{{ route('logout') }}" class="estiloBoton estiloBotonLogout" title="Cerrar sesión" onclick="event.preventDefault(); document.getElementById('logout-form').submit();" back>
                    Cerrar sesión
                </a>

                <form id="logout-form" action="{{ route('logout') }}" method="POST" style="display: none;">
                    @csrf
                </form>
            </div>

            <nav class="menuMobile">
                <a href="{{ route('inicio') }}" title="Inicio">
                    <img src="{{ asset('images/casa.png') }}" alt="Menu principal" style="width: 40px;">
                    <span>Inicio</span>
                </a>
                <a href="{{ route('usuario') }}" title="Usuario">
                    <img src="{{ asset('images/usuario.png') }}" alt="Area de usuario" style="width: 40px;">
                    <span>Usuario</span>
                </a>
                <a href="{{ route('tarjetas') }}" title="Tarjetas">
                    <img src="{{ asset('images/tarjeta.png') }}" alt="Administrar tarjetas" style="width: 40px;">
                    <span>Tarjetas</span>
                </a>
                <a href="{{ route('movimientos') }}" title="Movimientos">
                    <img src="{{ asset('images/movimiento.png') }}" alt="Ver o realizar movimiento" style="width: 40px;">
                    <span>Movimientos</span>
                </a>
                <a href="{{ route('transferencias') }}" title="Transferencias">
                    <img src="{{ asset('images/transfer.png') }}" alt="Ver o realizar transferencia" style="width: 40px;">
                    <span>Transferencias</span>
                </a>
                <a href="{{ route('buzon') }}" title="Buzón">
                    <img src="{{ asset('images/buzon.png') }}" alt="Ver mensajes y avisos" style="width: 40px;">
                    <span>Buzón</span>
                </a>
                <a href="{{ route('ajustes') }}" title="Ajustes">
                    <img src="{{ asset('images/ajustes.png') }}" alt="Ver mensajes y avisos" style="width: 40px;">
                    <span>Ajustes</span>
                </a>
            </nav>
        </div>

        <div class="pageBody">
            <div class="sidebar">
                <a href="{{ route('inicio') }}" class="sidebarItem" title="Inicio">
                    <img src="{{ asset('images/casa.png') }}" alt="Menu principal">
                    <span>Inicio</span>
                </a>
                <a href="{{ route('usuario') }}" class="sidebarItem" title="Usuario">
                    <img src="{{ asset('images/usuario.png') }}" alt="Area de usuario">
                    <span>Usuario</span>
                </a>
                <a href="{{ route('tarjetas') }}" class="sidebarItem" title="Tarjetas">
                    <img src="{{ asset('images/tarjeta.png') }}" alt="Administrar tarjetas">
                    <span>Tarjetas</span>
                </a>
                <a href="{{ route('movimientos') }}" class="sidebarItem" title="Movimientos">
                    <img src="{{ asset('images/movimiento.png') }}" alt="Ver o realizar movimiento">
                    <span>Movimientos</span>
                </a>
                <a href="{{ route('transferencias') }}" class="sidebarItem" title="Transferencias">
                    <img src="{{ asset('images/transfer.png') }}" alt="Ver o realizar transferencia">
                    <span>Transferencias</span>
                </a>
                <a href="{{ route('buzon') }}" class="sidebarItem" title="Buzón">
                    <img src="{{ asset('images/buzon.png') }}" alt="Ver mensajes y avisos">
                    <span>Buzón</span>
                </a>
                <a href="{{ route('ajustes') }}" class="sidebarItem" title="Ajustes">
                    <img src="{{ asset('images/ajustes.png') }}" alt="Ver mensajes y avisos">
                    <span>Ajustes</span>
                </a>
            </div>

            <div class="mainBody">
                @yield('content')
            </div>
        </div>

        <script>
            document.querySelector('.headerName').addEventListener('click', function() {
                document.querySelector('.menuMobile').classList.toggle('active');
            });
        </script>
    </body>
</html>