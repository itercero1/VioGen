<?php
// Recuperamos los datos que vienen de los formularios anteriores
$datos = [];
if (isset($_POST['datos'])) {
    $datos = json_decode($_POST['datos'], true);
}

$terminado = false;

// Cuando se pulsa el botón ENVIAR
if (isset($_POST['enviarViogen'])) {

    // CONTADOR: 1 punto por cada "si" (y 1 punto si en la pregunta 11 contestan "alto")
    $puntos = 0;
    $respuestas = [];
    for ($i = 1; $i <= 12; $i++) {
        $respuesta = $_POST['i' . $i];
        $respuestas['i' . $i] = $respuesta;
        if ($respuesta == 'si' || $respuesta == 'alto') {
            $puntos = $puntos + 1;
        }
    }

    // VALORACIÓN según los puntos (0-4 baja, 5-8 media, 9-12 alta)
    if ($puntos >= 9) {
        $valoracion = 'ALTA';
    } elseif ($puntos >= 5) {
        $valoracion = 'MEDIA';
    } else {
        $valoracion = 'BAJA';
    }

    // Metemos todo dentro del JSON de datos
    $datos['respuestas'] = $respuestas;
    $datos['puntos'] = $puntos;
    $datos['valoracion'] = $valoracion;

    // GUARDAR en formato JSON, en tres ficheros dentro de la carpeta datos
    if (!is_dir('datos')) {
        mkdir('datos');
    }

    // Si algún dato no existe, lo dejamos vacío
    $incidencia = '';
    if (isset($datos['incidencia'])) {
        $incidencia = $datos['incidencia'];
    }
    $victima = ['nombre' => '', 'dni' => '', 'fecha' => '', 'correo' => ''];
    if (isset($datos['victima'])) {
        $victima = $datos['victima'];
    }
    $agresor = ['nombre' => '', 'dni' => '', 'fecha' => '', 'correo' => ''];
    if (isset($datos['agresor'])) {
        $agresor = $datos['agresor'];
    }

    $id = uniqid();   // número único que une los tres registros

    // incidencias.json
    $incidencias = [];
    if (file_exists('datos/incidencias.json')) {
        $incidencias = json_decode(file_get_contents('datos/incidencias.json'), true);
    }
    if (!is_array($incidencias)) {
        $incidencias = [];
    }
    $incidencias[] = [
        'id' => $id,
        'fecha' => date('d/m/Y H:i'),
        'incidencia' => $incidencia,
        'respuestas' => $respuestas,
        'puntos' => $puntos,
        'valoracion' => $valoracion
    ];
    file_put_contents('datos/incidencias.json', json_encode($incidencias, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE));

    // victimas.json
    $victimas = [];
    if (file_exists('datos/victimas.json')) {
        $victimas = json_decode(file_get_contents('datos/victimas.json'), true);
    }
    if (!is_array($victimas)) {
        $victimas = [];
    }
    $victima['idIncidencia'] = $id;
    $victimas[] = $victima;
    file_put_contents('datos/victimas.json', json_encode($victimas, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE));

    // agresores.json
    $agresores = [];
    if (file_exists('datos/agresores.json')) {
        $agresores = json_decode(file_get_contents('datos/agresores.json'), true);
    }
    if (!is_array($agresores)) {
        $agresores = [];
    }
    $agresor['idIncidencia'] = $id;
    $agresores[] = $agresor;
    file_put_contents('datos/agresores.json', json_encode($agresores, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE));

    $terminado = true;
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="stylesheet" href="css/inicio.css">
    <title>Formulario de indicadores VPR5.0-H</title>
</head>
<body>
    <h1>Valoración del riesgo (VPR5.0-H)</h1>
    <?php if ($terminado) { ?>
        <h2>VALORACIÓN FINAL</h2>

        <div class="persona">
            <h3>Datos de la víctima</h3>
            <p>Nombre: <?= htmlspecialchars($victima['nombre']) ?></p>
            <p>DNI: <?= htmlspecialchars($victima['dni']) ?></p>
            <p>Fecha de nacimiento: <?= htmlspecialchars($victima['fecha']) ?></p>
            <p>Correo electrónico: <?= htmlspecialchars($victima['correo']) ?></p>
        </div>

        <div class="persona">
            <h3>Datos del agresor</h3>
            <p>Nombre: <?= htmlspecialchars($agresor['nombre']) ?></p>
            <p>DNI: <?= htmlspecialchars($agresor['dni']) ?></p>
            <p>Fecha de nacimiento: <?= htmlspecialchars($agresor['fecha']) ?></p>
            <p>Correo electrónico: <?= htmlspecialchars($agresor['correo']) ?></p>
        </div>

        <div class="persona">
            <h3>Resultado de la valoración</h3>
            <p>Puntos: <b><?= $puntos ?> de 12</b> (0-4 baja, 5-8 media, 9-12 alta)</p>
            <p>Valoración del riesgo: <b><?= $valoracion ?></b></p>
        </div>

        <p>Los datos se han guardado en la carpeta datos (incidencias.json, victimas.json y agresores.json).</p>
    <?php } else { ?>

    <p>Para cada indicador, marca si o no.</p>

    <form method="post" action="formularioviogen.php">
        <input type="hidden" name="datos" value="<?= htmlspecialchars(json_encode($datos)) ?>"/>

        <fieldset>
            <legend>Factor 1: Historia de violencia</legend>

            <div class="pregunta">
                <p>1. ¿Ha existido violencia psicológica (vejaciones, insultos y humillaciones)?</span></p>
                <label><input type="radio" name="i1" value="si" required> Sí</label>
                <label><input type="radio" name="i1" value="no"> No</label>
            </div>

            <div class="pregunta">
                <p>2. ¿Ha existido violencia física?</p>
                <label><input type="radio" name="i2" value="si" required> Sí</label>
                <label><input type="radio" name="i2" value="no"> No</label>
            </div>
        </fieldset>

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

        <fieldset>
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
                <p>8. ¿La víctima teme por la integridad de los menores? <span class="fuente"></span></p>
                <label><input type="radio" name="i8" value="si" required> Sí</label>
                <label><input type="radio" name="i8" value="no"> No</label>
            </div>
        </fieldset>

        <fieldset>
            <legend>Factor 5: Circunstancias agravantes</legend>

            <div class="pregunta">
                <p>9. ¿La víctima ha expresado al agresor su intención de romper la relación hace menos de seis meses? </p>
               <label><input type="radio" name="i9" value="si" required> Sí</label>
                <label><input type="radio" name="i9" value="no"> No</label>
            </div>

            <div class="pregunta">
                <p>10. ¿La víctima piensa que el agresor es capaz de agredirla con mucha violencia o incluso matarla?</p>
                <label><input type="radio" name="i10" value="si" required> Sí</label>
                <label><input type="radio" name="i10" value="no"> No</label>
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

        <button type="submit" name="enviarViogen">Enviar</button>
    </form>

    <?php } ?>
</body>
</html>