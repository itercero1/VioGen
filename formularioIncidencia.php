<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="css/inicio.css?v=20261019-3">
    <title>Formulario de la incidencia</title>
</head>
<body>
    <h1>FORMULARIO DE INCIDENCIAS</h1>
    <p>Bienvenido/a al formulario de recogida de incidencias del sistema VioGen, en este formulario podrá contarnos qué ha ocurrido.</p>
    <h2>Cuéntanos, ¿Qué ha ocurrido?</h2>
    
    <form method="post">
        <textarea name="incidencia" placeholder="Comienza tu historia aquí..."><?= htmlspecialchars($datos['incidencia'] ?? '') ?></textarea><br>
        <input type="hidden" name="datos" value="<?= htmlspecialchars(json_encode($datos)) ?>"/>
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
        <button name="inicio">VOLVER AL INICIO</button>
        <button name="irVictima">IR A DATOS VÍCTIMA</button>
    </form>
</body>
</html>
