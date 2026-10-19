<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="css/inicio.css">
    <title>Formulario de la incidencia</title>
</head>
<body>
    <h1>FORMULARIO DE INCIDENCIAS</h1>
    <p>Bienvenido/a al formulario de recogida de incidencias del sistema VioGen, en este formulario podrá contarnos qué ha ocurrido.</p>
    <h2>Cuéntanos, ¿Qué ha ocurrido?</h2>
    
    <form method="post">
        <textarea name="incidencia" placeholder="Comienza tu historia aquí..."><?= htmlspecialchars($datos['incidencia'] ?? '') ?></textarea><br>
        <input type="hidden" name="datos" value="<?= htmlspecialchars(json_encode($datos)) ?>"/>
        
        <button name="inicio">VOLVER AL INICIO</button>
        <button name="irVictima">IR A DATOS VÍCTIMA</button>
    </form>
</body>
</html>
