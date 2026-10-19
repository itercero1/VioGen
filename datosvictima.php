<!DOCTYPE html>
<html lang="es">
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
            <h2>Datos de la Víctima</h2>
            <label>Nombre: <input type="text" name="nombre" value="<?= htmlspecialchars($datos['victima']['nombre'] ?? '') ?>"></label>
            <label>DNI: <input type="text" name="dni" value="<?= htmlspecialchars($datos['victima']['dni'] ?? '') ?>"></label>
            <label>Fecha de nacimiento: <input type="date" name="fechanacimiento" value="<?= htmlspecialchars($datos['victima']['fecha'] ?? '') ?>"></label>
            <label>Correo electrónico: <input type="text" name="correo" value="<?= htmlspecialchars($datos['victima']['correo'] ?? '') ?>"></label>
        </div>

       
            <legend>Factor 3: Factores de vulnerabilidad/riesgo de la víctima</legend>

            <div class="pregunta">
                <p>5. ¿La víctima tiene alguna discapacidad o enfermedad física o psíquica grave?</p>
                <label><input type="radio" name="i5" value="si" required> Sí</label>
                <label><input type="radio" name="i5" value="no"> No</label>
            </div>

            <div class="pregunta">
                <p>6. ¿La víctima carece de apoyo familiar o social favorable?</p>
                <label><input type="radio" name="i6" value="si" required> Sí</label>
                <label><input type="radio" name="i6" value="no"> No</label>
            </div>
        </fieldset>
        <fieldset>
            <legend>Factor 4: Circunstancias relacionadas con los menores</legend>

            <div class="pregunta">
                <p>7. ¿Ha existido violencia física o amenazas a la integridad física de los menores? </p>
                <label><input type="radio" name="i7" value="si" required> Sí</label>
                <label><input type="radio" name="i7" value="no"> No</label>
            </div>

            <div class="pregunta">
                <p>8. ¿La víctima teme por la integridad de los menores?</p>
                <label><input type="radio" name="i8" value="si" required> Sí</label>
                <label><input type="radio" name="i8" value="no"> No</label>
            </div>
        </fieldset>

         <fieldset>
            <legend>Factor 6: Percepción y ajuste del riesgo</legend>

            <div class="pregunta">
                <p>11. ¿Qué nivel de riesgo actual considera la víctima que tiene? </p>
                <label><input type="radio" name="i11" value="bajo" required> Bajo</label>
                <label><input type="radio" name="i11" value="medio"> Medio</label>
                <label><input type="radio" name="i11" value="alto"> Alto</label>
            </div>

            <div class="pregunta">
                <p>12. ¿Está usted de acuerdo con el riesgo apreciado por la víctima?</p>
                <label><input type="radio" name="i12" value="si" required> Sí</label>
                <label><input type="radio" name="i12" value="no"> No</label>
            </div>
        </fieldset>

        <input type="hidden" name="datos" value="<?= htmlspecialchars(json_encode($datos)) ?>"/>
        
        <button name="volverIncidencia">VOLVER A INCIDENCIAS</button>
        <button name="formDatos">ENVIAR</button>
    </form>
</body>
</html>
