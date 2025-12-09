<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Home</title>

    <!-- Bootstrap CSS -->
    <link 
        href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" 
        rel="stylesheet"
    >
</head>

<body class="bg-light">

    <div class="container mt-5">

        <div class="d-flex justify-content-between align-items-center mb-4 p-3 bg-white rounded shadow-sm">
            <h1 class="h3 m-0">Bienvenido a Blablacar, {{ $usuario->nombre }}</h1>

            <div class="d-flex gap-2">

                <a href="{{ route('vehiculos.index') }}" class="btn btn-primary">
                    Mis Vehículos
                </a>

                <form action="{{ url('/logout') }}" method="POST">
                    @csrf
                    <button type="submit" class="btn btn-danger">
                        Salir
                    </button>
                </form>

            </div>
        </div>

        <div class="p-4 bg-white rounded shadow-sm mb-4">
            <h4>Opciones disponibles</h4>
            <hr>

            <a href="{{ url('/rutas') }}" class="btn btn-primary w-100 mb-3">
                Ver rutas disponibles
            </a>

            <a href="{{ url('/mis-rutas') }}" class="btn btn-primary w-100 mb-3">
                Mis rutas
            </a>

            <a href="{{ url('/rutas/reservar') }}" class="btn btn-primary w-100">
                Reservar viajes
            </a>
        </div>

    </div>

</body>
</html>
