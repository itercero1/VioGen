<?php
    $jsonRecibido = $_POST['datos'] ?? '{}';
    $datos = json_decode($jsonRecibido, true) ?? [];
    if($_SERVER['REQUEST_METHOD'] === 'POST'){
       
    }
    $json = json_encode($datos);
    var_dump($_POST);
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="css/formulario.css">
    <title>Datos de la víctima y del agresor</title>
</head>
<body>
    <h1>DATOS DE LA VÍCTIMA Y DEL AGRESOR</h1>

    <form method=post>

        <div class=persona>
            <h2>Datos del Agresor</h2>
            <label>Nombre: <input type=text name=nombreAgresor></label>
            <label>DNI: <input type=text name=dniAgresor></label>
            <label>Fecha de nacimiento: <input type=date name=fechaAgresor></label>
            <label>Correo electrónico: <input type=text name=correoAgresor></label>
        </div>

        <div class=persona>
            <h2>Datos de la Víctima</h2>
            <label>Nombre: <input type=text name=nombre></label>
            <label>DNI: <input type=text name=dni></label>
            <label>Fecha de nacimiento: <input type=date name=fechanacimiento></label>
            <label>Correo electrónico: <input type=text name=correo></label>
        </div>

        <button name=volverIncidencia>VOLVER A INCIDENCIAS</button>
        <input type="hidden" name="datos" value="<?= htmlspecialchars($json) ?>"/>
        <button name=formDatos>ENVIAR</button>
    </form>
</body>
</html>