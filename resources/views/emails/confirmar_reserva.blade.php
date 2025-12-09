<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Confirmación de Reserva</title>
</head>
<body>

<h2>¡Reserva Confirmada!</h2>

<p>
    Hola <strong>{{ $reserva->usuario->nombre }}</strong>,<br><br>

    Tu reserva para el trayecto ha sido confirmada:
</p>

<ul>
    <li><strong>Vehículo:</strong> {{ $ruta->vehiculo }}</li>
    <li><strong>Día:</strong> {{ $ruta->dia }}</li>
    <li><strong>Hora:</strong> {{ $ruta->hora }}</li>
    <li><strong>Origen:</strong> {{ $ruta->origen }}</li>
    <li><strong>Destino:</strong> {{ $ruta->desti }}</li>
    <li><strong>Plazas reservadas:</strong> {{ $reserva->asientos_reservados }}</li>
    <li><strong>Precio:</strong> {{ $ruta->price }} €</li>
</ul>

<p>Gracias por confiar en nuestra plataforma 🚗💙</p>

</body>
</html>
