<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Perfil - Blablacar</title>

    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</head>

<body class="bg-light">

    <div class="container py-4">

        <!-- HEADER -->
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h1 class="mb-0">Bienvenido a Blablacar, {{ $usuario->nombre }}</h1>

            <a href="{{ url('home') }}" class="btn btn-primary"> HOME     </a>
        </div>

        <!-- SECCIÓN DE VEHÍCULOS -->
        <h2 class="mb-3">Mis Vehículos</h2>

        <table class="table table-striped table-bordered align-middle shadow-sm">
            <thead class="table-dark">
                <tr>
                    <th>Foto</th>
                    <th>Marca</th>
                    <th>Modelo</th>
                    <th>Matrícula</th>
                    <th>Año</th>
                    <th>Acciones</th>
                </tr>
            </thead>

            <tbody>
            @foreach($vehiculos as $vehiculo)
                <tr>
                    <td>
                        @if($vehiculo->foto)
                            <img src="{{ asset('storage/' . $vehiculo->foto) }}" width="100" class="img-thumbnail">
                        @else
                            <span class="text-muted">Sin foto</span>
                        @endif
                    </td>
                    <td>{{ $vehiculo->marca }}</td>
                    <td>{{ $vehiculo->modelo }}</td>
                    <td>{{ $vehiculo->matricula }}</td>
                    <td>{{ $vehiculo->any }}</td>
                    <td>
                        <form action="{{ route('vehiculos.eliminar', $vehiculo->matricula) }}" method="POST" style="display:inline;">
                            @csrf
                            @method('DELETE')
                            <button type="submit"  onclick="return confirm('¿Seguro que quieres eliminar este vehículo?')">Eliminar  </button>
                        </form>
                    </td>
                </tr>
            @endforeach
            </tbody>
        </table>

        <!-- BOTÓN COLAPSABLE -->
        <button class="btn btn-success my-3" type="button" data-bs-toggle="collapse" data-bs-target="#formVehiculo">
            Añadir Vehículo
        </button>

        <!-- FORMULARIO -->
        <div class="collapse" id="formVehiculo">
            <div class="card card-body shadow">

                <form method="POST" action="{{ route('vehiculos.store') }}" enctype="multipart/form-data">
                    @csrf

                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Marca</label>
                            <input type="text" class="form-control" name="marca" required>
                        </div>

                        <div class="col-md-6 mb-3">
                            <label class="form-label">Modelo</label>
                            <input type="text" class="form-control" name="modelo" required>
                        </div>

                        <div class="col-md-6 mb-3">
                            <label class="form-label">Matrícula</label>
                            <input type="text" class="form-control" name="matricula" required>
                        </div>

                        <div class="col-md-6 mb-3">
                            <label class="form-label">Año</label>
                            <input type="number" class="form-control" name="any" required>
                        </div>

                        <div class="col-md-12 mb-3">
                            <label class="form-label">Foto</label>
                            <input type="file" class="form-control" name="foto">
                        </div>
                    </div>

                    <button type="submit" class="btn btn-primary">
                        Guardar Vehículo
                    </button>
                </form>

            </div>
        </div>

    </div>

</body>
</html>
