<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="css/inicio.css">
    <title>Datos de la víctima y del denunciante</title>
</head>
<body>
    <h1>DATOS DE LA VÍCTIMA Y DEL AGRESOR</h1>

    <form method="post">

        <div class="persona">
            <h2>Datos del Agresor</h2>
            <label>Nombre: <input type="text" name="nombreAgresor" value="<?= htmlspecialchars($datos['agresor']['nombre'] ?? '') ?>"></label>
            <label>DNI: <input type="text" name="dniAgresor" value="<?= htmlspecialchars($datos['agresor']['dni'] ?? '') ?>"></label>
            <label>Fecha de nacimiento: <input type="date" name="fechaAgresor" value="<?= htmlspecialchars($datos['agresor']['fecha'] ?? '') ?>"></label>
            <label>Correo electrónico: <input type="text" name="correoAgresor" value="<?= htmlspecialchars($datos['agresor']['correo'] ?? '') ?>"></label>
        </div>

        <div class="persona">
            <h2>Datos de la Víctima</h2>
            <label>Nombre: <input type="text" name="nombre" value="<?= htmlspecialchars($datos['victima']['nombre'] ?? '') ?>"></label>
            <label>DNI: <input type="text" name="dni" value="<?= htmlspecialchars($datos['victima']['dni'] ?? '') ?>"></label>
            <label>Fecha de nacimiento: <input type="date" name="fechanacimiento" value="<?= htmlspecialchars($datos['victima']['fecha'] ?? '') ?>"></label>
            <label>Correo electrónico: <input type="text" name="correo" value="<?= htmlspecialchars($datos['victima']['correo'] ?? '') ?>"></label>
        </div>
        <input type="hidden" name="datos" value="<?= htmlspecialchars(json_encode($datos)) ?>"/>
        
        <button name="volverIncidencia">VOLVER A INCIDENCIAS</button>
        <button name="formDatos">ENVIAR</button>
    </form>
</body>
</html>
