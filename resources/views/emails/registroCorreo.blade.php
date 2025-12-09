<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Correo Electronico</title>
</head>
    
    <body style="font-family: Arial; background:#f2f2f2; padding:20px;">

        <div style="background:white; padding:20px; border-radius:10px; max-width:600px; margin:auto;">
                      
            <h2>¡Hola {{ $usuario->nombre }}!</h2>

            <p>Te damos la bienvenida a nuestra Comunidad!</p>
            <p>Tu registro ha sido completado correctamente.</p>

           <p>Antes de continuar, por favor verifica tu correo electrónico:</p>

            <a href="{{ url('/confirmar-email/' . $usuario->email) }}"
            style="padding:10px 20px; background:#3498db; color:white; border-radius:6px; text-decoration:none;">
            Verificar mi cuenta</a>

            <p>Gracias por unirte a BlaBlaCar.</p>
            <p>Saludos cordiales. El equipo de BlaBlaCar</p>
            <img src="https://upload.wikimedia.org/wikipedia/commons/4/47/PNG_transparency_demonstration_1.png" alt="LogoBlaBlaCar" style="width:150px; margin-top:20px;">
        </div>
    </body>
</html>
