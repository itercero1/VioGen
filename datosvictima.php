<?php
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['formDatos'])) {
    require('formularioviogen.php');
    exit;
}

$incidencia = htmlspecialchars($_POST['incidencia'] ?? '');

?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="css/inicio.css">
    <title>Datos de la víctima y del denunciante</title>
</head>
<body>
    <h1>DATOS DE LA VÍCTIMA Y DEL DENUNCIANTE</h1>

    <form method=post>
        <input type=hidden name=incidencia value="<?= $incidencia ?>">

        <div class=persona>
            <h2>Datos del Denunciante</h2>
            <label>Nombre: <input type=text name=nombredenunciante></label>
            <label>DNI: <input type=text name=dnidenunciante></label>
            <label>Fecha de nacimiento: <input type=date name=fechadenunciante></label>
            <label>Correo electrónico: <input type=text name=correodenunciante></label>
        </div>

        <div class=persona>
            <h2>Datos de la Víctima</h2>
            <label>Nombre: <input type=text name=nombre></label>
            <label>DNI: <input type=text name=dni></label>
            <label>Fecha de nacimiento: <input type=date name=fechanacimiento></label>
            <label>Correo electrónico: <input type=text name=correo></label>
        </div>

        <button name=formDatos>ENVIAR</button>
    </form>
</body>
</html>