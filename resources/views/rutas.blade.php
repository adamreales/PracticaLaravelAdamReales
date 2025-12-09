<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Rutas</title>

    <!-- Bootstrap -->
    <link 
        href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css"
        rel="stylesheet"
    >
</head>

<body class="container mt-4">

    <a href="{{ url('/home') }}" class="btn btn-primary mb-3">Volver al Home</a>

    <h2 class="text-primary">Registrar Ruta</h2>

    <div class="border rounded p-4 mb-5">

        <form method="POST" action="{{ url('/rutas/crear') }}">
            @csrf

            <div class="mb-3">
                <label class="form-label">Día</label>
                <input type="date" name="dia" class="form-control" required>
            </div>

            <div class="mb-3">
                <label class="form-label">Hora</label>
                <input type="time" name="hora" class="form-control">
            </div>

            <div class="mb-3">
                <label class="form-label">Origen</label>
                <input type="text" name="origen" class="form-control" required>
            </div>

            <div class="mb-3">
                <label class="form-label">Destino</label>
                <input type="text" name="desti" class="form-control" required>
            </div>

            <div class="mb-3">
                <label class="form-label">Vehículo</label>
                <select name="vehiculo" class="form-select" required>
                    <option value="">-- Selecciona tu vehículo --</option>
                    @foreach ($misVehiculos as $v)
                        <option value="{{ $v->matricula }}">
                            {{ $v->matricula }} - {{ $v->marca }} {{ $v->modelo }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="mb-3">
                <label class="form-label">Plazas disponibles</label>
                <input type="number" name="places" class="form-control" required>
            </div>

            <div class="mb-3">
                <label class="form-label">Precio (€)</label>
                <input type="number" step="0.01" name="price" class="form-control" required>
            </div>

            <div class="mb-3">
                <label class="form-label">Descripción</label>
                <input type="text" name="descripcion" class="form-control">
            </div>

            <button type="submit" class="btn btn-primary w-100">
                Guardar ruta
            </button>

        </form>

        @if ($errors->any())
            <div class="alert alert-danger mt-3">
                <ul class="mb-0">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

    </div>

    <h1 class="text-primary">Rutas Disponibles</h1>

    <table class="table table-bordered table-striped mt-3">
        <thead class="table-primary">
            <tr>
                <th>Vehículo</th>
                <th>Día</th>
                <th>Hora</th>
                <th>Origen</th>
                <th>Destino</th>
                <th>Plazas</th>
                <th>Precio</th>
                <th>Descripción</th>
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
                    <td>{{ $ruta->descripcion }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>

</body>
</html>
