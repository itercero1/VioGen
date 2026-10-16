<?php
$datos = [];
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $jsonRecibido = $_POST['datos'] ?? '{}';
    $datos = json_decode($jsonRecibido, true) ?? [];
    if (isset($_POST['comenzar']) || isset($_POST['volverIncidencia'])){
        $datos['incidencia'] = $_POST['incidencia'] ?? '';
        $json = json_encode($datos); 
        require('formularioIncidencia.php');
        die;
    }

    if(isset($_POST['irVictima'])){
        $datos['incidencia'] = $_POST['incidencia'] ?? ""; 
        $_POST['datos'] = json_encode($datos);
        require('datosvictima.php');
        die;
    }

    if (isset($_POST['inicio'])){
        $incidencia = $_POST['incidencia'];
        $datos['incidencia'] = $incidencia;
    }

    if(isset($_POST['formDatos'])){
        require ('formularioviogen.php');
        die;
    }
}
$json = json_encode($datos);
var_dump($_POST);
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="css/inicio.css">
    <title>Inicio</title>
</head>
<body>
    <h1>Proyecto VioGen</h1>

    <form method="post">    
        <input type=hidden name=datos value="<?= htmlspecialchars($json)?>"/>
        <button name="comenzar">Empezar</button>
    </form>

    <div>CREADO POR:</div>
    <div>
        Iván Tercero Rodriguez<br>
        Lorenzo Lozano Gata<br>
        Rodrigo Priteo Pozo
    </div>
</body>
</html>