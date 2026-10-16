<?php
    $jsonRecibido = $_POST['datos'] ?? '{}';
    $datos = json_decode($jsonRecibido, true) ?? [];
    if($_SERVER['REQUEST_METHOD'] === 'POST'){
        if(isset($_POST['inicio'])){
            $datos['incidencia'] = $_POST['incidencia'] ?? "";
            $_POST['datos'] = json_encode($datos);
            require ('index.php');
            die;
        }

        if(isset($_POST['irVictima'])){
            $datos['incidencia'] = $_POST['incidencia'] ?? "";
            $_POST['datos'] = json_encode($datos);
            require ('datosvictima.php');
            die;
        }
        
    }
    $incidencia = $datos['incidencia'] ?? '';
    $json = json_encode($datos);
    var_dump($_POST);
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="css/inicio.css">
    <title>Formulario de la incidencia</title>
</head>
<body>
    <h1>FORMULARIO DE INCIDENCIAS</h1>
    <p>Bienvenido/a al formulario de recogida de incidencias del sistema VioGen, en este formulario podrá contarnos que ha ocurrido.</p>
    <h2>Cuentanos, ¿Que ha ocurrido?</h2>
    <form method = post>
        <textarea name=incidencia placeholder="Comienza tu historia aqui..." ><?= htmlspecialchars($incidencia) ?></textarea><br>
        <input type="hidden" name="datos" value="<?= htmlspecialchars($json) ?>"/>
        <button name=inicio>VOLVER AL INICIO</button>
        <button name=irVictima>IR A DATOS VÍCTIMA</button>
    </form>
</body>
</html>