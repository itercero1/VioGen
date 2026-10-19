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
    <p>Para cada indicador, marca si o no.</p>

    <form method="post">
        <input type="hidden" name="datos" value="<?= htmlspecialchars($_POST['datos'] ?? '{}') ?>"/>

        <fieldset>
            <legend>Factor 1: Historia de violencia</legend>

            <div class="pregunta">
                <p>1. ¿Ha existido violencia psicológica (vejaciones, insultos y humillaciones)?</p>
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
                <p>8. ¿La víctima teme por la integridad de los menores?</p>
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
</body>
</html>