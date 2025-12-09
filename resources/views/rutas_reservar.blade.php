<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Reservar Rutas</title>

    <!-- Bootstrap -->
    <link 
        href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css"
        rel="stylesheet"
    >
</head>

<body class="container mt-4">

    <a href="{{ url('/home') }}" class="btn btn-primary mb-3">Volver al Home</a>

    <!-- BUSCADOR -->
    <form method="GET" action="{{ url('/rutas/reservar') }}" class="border p-3 rounded mb-4">
        <div class="row g-3">
            <div class="col-md-4">
                <label class="form-label">Origen</label>
                <input type="text" name="origen" class="form-control" value="{{ request('origen') }}">
            </div>

            <div class="col-md-4">
                <label class="form-label">Destino</label>
                <input type="text" name="desti" class="form-control" value="{{ request('desti') }}">
            </div>

            <div class="col-md-4 d-flex align-items-end gap-2">
                <button type="submit" class="btn btn-primary w-50">Buscar</button>
                <a href="{{ url('/rutas/reservar') }}" class="btn btn-outline-primary w-50">Reset</a>
            </div>
        </div>
    </form>

    <h1 class="text-primary">Rutas disponibles para reservar</h1>

    <!-- MENSAJES -->
    @if(session('success'))
        <div class="alert alert-success mt-3">{{ session('success') }}</div>
    @endif

    @if(session('error'))
        <div class="alert alert-danger mt-3">{{ session('error') }}</div>
    @endif

    <!-- TABLA -->
    <table class="table table-bordered table-striped mt-4">
        <thead class="table-primary">
            <tr>
                <th>Vehículo</th>
                <th>Día</th>
                <th>Hora</th>
                <th>Origen</th>
                <th>Destino</th>
                <th>Plazas</th>
                <th>Precio</th>
                <th>Reservar</th>
            </tr>
        </thead>

        <tbody>
            @foreach ($rutas as $ruta)
                <tr>
                    <td>{{ $ruta->vehiculo }}</td>
                    <td>{{ $ruta->dia }}</td>
                    <td>{{ $ruta->hora }}</td>
                    <td>{{ $ruta->origen }}</td>
                    <td>{{ $ruta->desti }}</td>
                    <td>{{ $ruta->places }}</td>
                    <td>{{ $ruta->price }} €</td>

                    <td>
                        @if($ruta->places > 0)
                        <form action="{{ url('/rutas/reservar') }}" method="POST" class="d-flex gap-2">
                            @csrf

                            <input 
                                type="hidden" 
                                name="id_ruta" 
                                value="{{ $ruta->id }}"
                            >

                            <input 
                                type="number" 
                                name="plazas" 
                                min="1" 
                                max="{{ $ruta->places }}" 
                                class="form-control form-control-sm"
                                required
                                style="width: 80px;"
                            >

                            <button type="submit" class="btn btn-primary btn-sm">
                                Reservar
                            </button>
                        </form>
                        @else
                            <span class="text-danger">Sin plazas</span>
                        @endif
                    </td>

                </tr>
            @endforeach
        </tbody>
    </table>

</body>
</html>
