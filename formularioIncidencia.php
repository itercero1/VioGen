<?php var_dump($_POST); ?>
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
        <textarea name="incidencia" placeholder="Comienza tu historia aquí..."><?= $datos['incidencia'] ?? '' ?></textarea><br>
         <fieldset>
            <legend>Factor 1: Historia de violencia</legend>

            <div class="pregunta">
                <p>1. ¿Ha existido violencia psicológica (vejaciones, insultos y humillaciones)?</p>
                <label><input type="radio" name="i1" value="si" required <?= ($datos['i1'] ?? '') === 'si' ? 'checked' : '' ?>> Sí</label>
                <label><input type="radio" name="i1" value="no" <?= ($datos['i1'] ?? '') === 'no' ? 'checked' : ''?>> No</label>
            </div>

            <div class="pregunta">
                <p>2. ¿Ha existido violencia física?</p>
                <label><input type="radio" name="i2" value="si" required <?= ($datos['i2'] ?? '') === 'si' ? 'checked' : '' ?> > Sí</label>
                <label><input type="radio" name="i2" value="no" <?= ($datos['i2'] ?? '') === 'no' ? 'checked' : '' ?> > No</label>
            </div>
        </fieldset>

        <fieldset>
        <fieldset>
            <legend>Factor 5: Circunstancias agravantes</legend>

            <div class="pregunta">
                <p>9. ¿La víctima ha expresado al agresor su intención de romper la relación hace menos de seis meses? </p>
               <label><input type="radio" name="i9" value="si" required <?= ($datos['i9'] ?? '') === 'si' ? 'checked' : '' ?>> Sí</label>
                <label><input type="radio" name="i9" value="no" <?= ($datos['i9'] ?? '') === 'no' ? 'checked' : '' ?>> No</label>
            </div>

            <div class="pregunta">
                <p>10. ¿La víctima piensa que el agresor es capaz de agredirla con mucha violencia o incluso matarla?</p>
                <label><input type="radio" name="i10" value="si" required <?= ($datos['i10'] ?? '') === 'si' ? 'checked' : '' ?>> Sí</label>
                <label><input type="radio" name="i10" value="no" <?= ($datos['i10'] ?? '') === 'no' ? 'checked' : '' ?>> No</label>
            </div>
        </fieldset>
        <input type="hidden" name="pagina" value="1" />
        <input type="hidden" name="datos" value="<?= htmlspecialchars(json_encode($datos)) ?>"/>
        <button name="inicio">VOLVER AL INICIO</button>
        <button name="irVictima">IR A DATOS VÍCTIMA</button>
        <button name="irAgresor">IR A DATOS DEL AGRESOR</button>
        <button name="formDatos">ENVIAR</button>
    </form>
</body>
</html>
