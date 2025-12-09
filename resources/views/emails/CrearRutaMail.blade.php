<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ruta Registrada</title>
</head>
<body>
    <h2>¡Hola! Su ruta se ha registrado correctamente 🎉</h2>

    <p>
        Su vehículo con matrícula <strong>{{ $ruta->vehiculo }}</strong><br>
        Tiene una ruta el día <strong>{{ $ruta->dia }}</strong> a la hora <strong>{{ $ruta->hora }}</strong><br>
        Origen: <strong>{{ $ruta->origen }}</strong><br>
        Destino: <strong>{{ $ruta->desti }}</strong><br>
        Descripción: <strong>{{ $ruta->descripcion }}</strong>
    </p>

    <p>Gracias por confiar en nosotros. Estamos muy agradecidos 🙌</p>
    <p>Saludos cordiales,<br>El equipo de BlaBlaCar</p>

    <img src="https://upload.wikimedia.org/wikipedia/commons/4/47/PNG_transparency_demonstration_1.png"
         alt="LogoBlaBlaCar" style="width:150px; margin-top:20px;">
</body>
</html>
