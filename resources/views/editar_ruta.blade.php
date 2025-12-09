<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Editar Ruta</title>

    <!-- Bootstrap -->
    <link 
        href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css"
        rel="stylesheet"
    >
</head>

<body class="container mt-4">

    <a href="{{ url('/mis-rutas') }}" class="btn btn-primary mb-3">Volver</a>

    <h1 class="text-primary mb-4">Editar Ruta</h1>

    <form action="{{ url('/rutas/editar/' . $ruta->id) }}" method="POST" class="border p-4 rounded">
        @csrf

        <div class="mb-3">
            <label class="form-label">Día:</label>
            <input type="date" name="dia" value="{{ $ruta->dia }}" class="form-control" required>
        </div>

        <div class="mb-3">
            <label class="form-label">Hora:</label>
            <input type="time" name="hora" value="{{ $ruta->hora }}" class="form-control" required>
        </div>

        <div class="mb-3">
            <label class="form-label">Origen:</label>
            <input type="text" name="origen" value="{{ $ruta->origen }}" class="form-control" required>
        </div>

        <div class="mb-3">
            <label class="form-label">Destino:</label>
            <input type="text" name="desti" value="{{ $ruta->desti }}" class="form-control" required>
        </div>

        <div class="mb-3">
            <label class="form-label">Plazas:</label>
            <input type="number" name="places" value="{{ $ruta->places }}" class="form-control" required>
        </div>

        <div class="mb-3">
            <label class="form-label">Precio (€):</label>
            <input type="number" step="0.01" name="price" value="{{ $ruta->price }}" class="form-control" required>
        </div>

        <div class="mb-3">
            <label class="form-label">Descripción:</label>
            <input type="text" name="descripcion" value="{{ $ruta->descripcion }}" class="form-control" required>
        </div>

        <button type="submit" class="btn btn-primary w-100">Guardar Cambios</button>
    </form>

</body>
</html>
