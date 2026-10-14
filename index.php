<?php
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    if (isset($_POST['empezar'])) {
        require('empezar.php');
        exit;
    }
}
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
        <button type="submit" name="empezar">Empezar</button>
    </form>

    <div>CREADO POR:</div>
    <div>
        Iván Tercero Rodriguez<br>
        Lorenzo Lozano Gata<br>
        Rodrigo Priteo Pozo
    </div>
</body>
</html>