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
    <?= ($error ?? '') !== '' ? '<p class="error">' . $error . '</p>' : '' ?>

    <form method="post">

        <div class="persona">
            <h2>Datos de la Víctima</h2>
            <label>Nombre: <input type="text" name="nombre" value="<?= $datos['victima']['nombre'] ?? '' ?>"></label>
            <label>DNI: <input type="text" name="dni" value="<?= $datos['victima']['dni'] ?? '' ?>"></label>
            <label>Fecha de nacimiento: <input type="date" name="fechanacimiento" value="<?= $datos['victima']['fecha'] ?? '' ?>"></label>
            <label>Correo electrónico: <input type="text" name="correo" value="<?= $datos['victima']['correo'] ?? '' ?>"></label>
        </div>

       
            <legend>Factor 3: Factores de vulnerabilidad/riesgo de la víctima</legend>

            <div class="pregunta">
                <p>5. ¿La víctima tiene alguna discapacidad o enfermedad física o psíquica grave?</p>
                <label><input type="radio" name="i5" value="si" <?= ($datos['i5'] ?? '') === 'si' ? 'checked' : '' ?>> Sí</label>
                <label><input type="radio" name="i5" value="no" <?= ($datos['i5'] ?? '') === 'no' ? 'checked' : '' ?>> No</label>
            </div>

            <div class="pregunta">
                <p>6. ¿La víctima carece de apoyo familiar o social favorable?</p>
                <label><input type="radio" name="i6" value="si" <?= ($datos['i6'] ?? '') === 'si' ? 'checked' : '' ?>> Sí</label>
                <label><input type="radio" name="i6" value="no" <?= ($datos['i6'] ?? '') === 'no' ? 'checked' : '' ?>> No</label>
            </div>
        </fieldset>
        <fieldset>
            <legend>Factor 4: Circunstancias relacionadas con los menores</legend>

            <div class="pregunta">
                <p>7. ¿Ha existido violencia física o amenazas a la integridad física de los menores? </p>
                <label><input type="radio" name="i7" value="si" <?= ($datos['i7'] ?? '') === 'si' ? 'checked' : '' ?>> Sí</label>
                <label><input type="radio" name="i7" value="no" <?= ($datos['i7'] ?? '') === 'no' ? 'checked' : '' ?>> No</label>
            </div>

            <div class="pregunta">
                <p>8. ¿La víctima teme por la integridad de los menores?</p>
                <label><input type="radio" name="i8" value="si" <?= ($datos['i8'] ?? '') === 'si' ? 'checked' : '' ?>> Sí</label>
                <label><input type="radio" name="i8" value="no" <?= ($datos['i8'] ?? '') === 'no' ? 'checked' : '' ?>> No</label>
            </div>
        </fieldset>

         <fieldset>
            <legend>Factor 6: Percepción y ajuste del riesgo</legend>

            <div class="pregunta">
                <p>11. ¿Qué nivel de riesgo actual considera la víctima que tiene? </p>
                <label><input type="radio" name="i11" value="bajo" <?= ($datos['i11'] ?? '') === 'bajo' ? 'checked' : '' ?>> Bajo</label>
                <label><input type="radio" name="i11" value="medio" <?= ($datos['i11'] ?? '') === 'medio' ? 'checked' : '' ?>> Medio</label>
                <label><input type="radio" name="i11" value="alto" <?= ($datos['i11'] ?? '') === 'alto' ? 'checked' : '' ?>> Alto</label>
            </div>

            <div class="pregunta">
                <p>12. ¿Está usted de acuerdo con el riesgo apreciado por la víctima?</p>
                <label><input type="radio" name="i12" value="si" <?= ($datos['i12'] ?? '') === 'si' ? 'checked' : '' ?>> Sí</label>
                <label><input type="radio" name="i12" value="no" <?= ($datos['i12'] ?? '') === 'no' ? 'checked' : '' ?>> No</label>
            </div>
        </fieldset>

        <input type="hidden" name="datos" value="<?= htmlspecialchars(json_encode($datos)) ?>"/>
        <input type="hidden" name="pagina" value="2" />
        <button name="irAgresor">IR A DATOS DEL AGRESOR</button>
        <button name="volverIncidencia">VOLVER A INCIDENCIAS</button>
    </form>
</body>
</html>
