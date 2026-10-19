<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="css/inicio.css?v=20261019-3">
    <title>Datos de la víctima y del denunciante</title>
</head>
<body>
    <h1>DATOS DE LA VÍCTIMA</h1>
    <form method="post">
     <div class="persona">
            <h2>Datos del Agresor</h2>
            <label>Nombre: <input type="text" name="nombreAgresor" value="<?= htmlspecialchars($datos['agresor']['nombre'] ?? '') ?>"></label>
            <label>DNI: <input type="text" name="dniAgresor" value="<?= htmlspecialchars($datos['agresor']['dni'] ?? '') ?>"></label>
            <label>Fecha de nacimiento: <input type="date" name="fechaAgresor" value="<?= htmlspecialchars($datos['agresor']['fecha'] ?? '') ?>"></label>
            <label>Correo electrónico: <input type="text" name="correoAgresor" value="<?= htmlspecialchars($datos['agresor']['correo'] ?? '') ?>"></label>
        </div>
        <fieldset>
            <legend>Factor 2: Características del agresor</legend>

            <div class="pregunta">
                <p>3. En los últimos seis meses, ¿el agresor muestra conductas de control?</p>
                <label><input type="radio" name="i3" value="si" required> Sí</label>
                <label><input type="radio" name="i3" value="no"> No</label>
            </div>

            <div class="pregunta">
                <p>4. En los últimos seis meses, ¿el agresor muestra conductas de acoso?</p>
                <label><input type="radio" name="i4" value="si" required> Sí</label>
                <label><input type="radio" name="i4" value="no"> No</label>
            </div>
        </fieldset>
        <input type="hidden" name="datos" value="<?= htmlspecialchars(json_encode($datos)) ?>"/>
        
        <button name="volverIncidencia">VOLVER A INCIDENCIAS</button>
        <button name="formDatos">ENVIAR</button>
    <form>
        
</body>
</html>