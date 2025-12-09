<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Mis Rutas</title>

    <!-- Bootstrap CSS -->
    <link 
        href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" 
        rel="stylesheet"
    >
</head>
<body class="container mt-4">

    <a href="{{ url('/home') }}" class="btn btn-primary mb-3">Volver al Home</a>

    <!-- MIS RUTAS -->
    <h1 class="text-primary">Mis Rutas Publicadas</h1>

    @if($misRutas->isEmpty())
        <p>No has creado ninguna ruta.</p>
    @else

    <table class="table table-bordered table-striped mt-3">
        <thead class="table-primary">
            <tr>
                <th>Vehículo</th>
                <th>Día</th>
                <th>Hora</th>
                <th>Origen</th>
                <th>Destino</th>
                <th>Plazas</th>
                <th>Acciones</th>
            </tr>
        </thead>

        <tbody>
        @foreach ($misRutas as $ruta)
            <tr>
                <td>{{ $ruta->vehiculo }}</td>
                <td>{{ $ruta->dia }}</td>
                <td>{{ $ruta->hora }}</td>
                <td>{{ $ruta->origen }}</td>
                <td>{{ $ruta->desti }}</td>
                <td>{{ $ruta->places }}</td>

                <td class="d-flex gap-2">

                    <!-- Botón Editar -->
                    <a href="{{ url('/rutas/editar/' . $ruta->id) }}" class="btn btn-sm btn-outline-primary">
                        Editar
                    </a>

                    <!-- Botón Eliminar -->
                    <form action="{{ url('/rutas/eliminar/' . $ruta->id) }}" method="POST">
                        @csrf
                        @method('DELETE')
                        <button 
                            type="submit" 
                            class="btn btn-sm btn-outline-danger"
                            onclick="return confirm('¿Seguro que quieres eliminar esta ruta?')"
                        >
                            Eliminar
                        </button>
                    </form>
                </td>

            </tr>
        @endforeach
        </tbody>
    </table>

    @endif

    <hr class="my-5">

    <!-- MIS RESERVAS -->
    <h1 class="text-primary">Rutas que he reservado</h1>

    @if($misReservas->isEmpty())
        <p>No has reservado ninguna ruta.</p>
    @else

    <table class="table table-bordered table-striped mt-3">
        <thead class="table-primary">
            <tr>
                <th>Vehículo</th>
                <th>Día</th>
                <th>Hora</th>
                <th>Origen</th>
                <th>Destino</th>
                <th>Plazas reservadas</th>
                <th>Precio</th>
            </tr>
        </thead>

        <tbody>
        @foreach ($misReservas as $reserva)
            <tr>
                <td>{{ $reserva->ruta->vehiculo }}</td>
                <td>{{ $reserva->ruta->dia }}</td>
                <td>{{ $reserva->ruta->hora }}</td>
                <td>{{ $reserva->ruta->origen }}</td>
                <td>{{ $reserva->ruta->desti }}</td>
                <td>{{ $reserva->asientos_reservados }}</td>
                <td>{{ $reserva->ruta->price }} €</td>
            </tr>
        @endforeach
        </tbody>
    </table>

    @endif

</body>
</html>
