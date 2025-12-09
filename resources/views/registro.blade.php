<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css"   rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.11.8/dist/umd/popper.min.js" integrity="sha384-I7E8VVD/ismYTF4hNIPjVp/Zjvgyol6VFvRkX/vR+Vc4jQkC+hVqc2pM8ODewa9r" crossorigin="anonymous"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.min.js" integrity="sha384-G/EV+4j2dNv+tEPo3++6LCgdCROaejBqfUeNjuKAiuXbjrxilcCdDz6ZAVfHWe1Y" crossorigin="anonymous"></script>
    <title>Registro</title>
</head>
<body class = "container mt-6">
    <h1 class="display-1 text-primary text-center mb-4">Registro BlaBlaCar </h1>
        
    <a href="{{ url('home') }}" class="btn btn-primary"> HOME</a>

    <form method="POST" action="{{ url('/registro') }}" enctype="multipart/form-data" class="p-5 border rounded shadow-sm">
        @csrf
        <label for="nom" class ="form-label">Nombre:</label>
        <input type="text" id="name" name="nombre" class ="form-control" required>
        <br>
        <label for="edat" class ="form-label">Edat:</label>
        <input type="number" id="edat" name="edad" class ="form-control" required>
        <br>
        <label for="telefono" class ="form-label">Telefono:</label>
        <input type="text" id="telefono" name="telefono" class ="form-control" required>
        <br>
        <label for="email" class ="form-label">Email:</label>   
        <input type="email" id="email" name="email" class ="form-control" required>
        <br>
        <label for="foto_perfil" class ="form-label">Foto de Perfil:</label>
        <input type="file" id="foto_perfil" name="foto_perfil" accept="image/*">
        <br>
        <label for="password" class ="form-label">Password:</label>
        <input type="password" id="password" name="password" class ="form-control" required>  
        <br>

        <label for="password_conftimation" class ="form-label" >Confirmar Password:</label>
        <input type="password" id="password_confirmation"  name="password_confirmation" class ="form-control" required>
        <br>

        <button type="submit" class="btn btn-primary">Registrarse</button>
    </form>
    @if ($errors->any())
        <div style="color:red;">
            <ul>
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
            </ul>
        </div>
    @endif

</body>
</html>