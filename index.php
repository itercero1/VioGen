<?php
$datos = [];
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $jsonRecibido = $_POST['datos'] ?? '{}';
    $datos = json_decode($jsonRecibido, true) ?? [];
    if (isset($_POST['comenzar']) || isset($_POST['volverIncidencia'])){
        if (isset($_POST['nombreAgresor'])) {
            $datos['agresor'] = [
                'nombre' => $_POST['nombreAgresor'] ?? "",
                'dni'    => $_POST['dniAgresor'] ?? "",
                'fecha'  => $_POST['fechaAgresor'] ?? "",
                'correo' => $_POST['correoAgresor'] ?? ""
            ];
            $datos['victima'] = [
                'nombre' => $_POST['nombre'] ?? "",
                'dni'    => $_POST['dni'] ?? "",
                'fecha'  => $_POST['fechanacimiento'] ?? "",
                'correo' => $_POST['correo'] ?? ""
            ];
        }
        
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
        $datos['incidencia'] = $_POST['incidencia'] ?? '';
    }

   
    if(isset($_POST['formDatos'])){
        $datos['agresor'] = [
            'nombre' => $_POST['nombreAgresor'] ?? "",
            'dni'    => $_POST['dniAgresor'] ?? "",
            'fecha'  => $_POST['fechaAgresor'] ?? "",
            'correo' => $_POST['correoAgresor'] ?? ""
        ];
        $datos['victima'] = [
            'nombre' => $_POST['nombre'] ?? "",
            'dni'    => $_POST['dni'] ?? "",
            'fecha'  => $_POST['fechanacimiento'] ?? "",
            'correo' => $_POST['correo'] ?? ""
        ];
        
        $_POST['datos'] = json_encode($datos);
        require ('formularioviogen.php');
        die;
    }
//-----------------------lógica--------------------------------------
    if (isset($_POST['enviarViogen']) || isset($_POST['i1'])) {
        $puntos = 0;
        $respuestas = [];

        // 1. Contamos SOLO las preguntas de riesgo (1 a 10)
        for ($i = 1; $i <= 10; $i++) {
            $resp = $_POST['i' . $i] ?? 'no';
            $respuestas['i' . $i] = $resp;
            if ($resp === 'si') {
                $puntos++;
            }
        }

        $respuestas['i11'] = $_POST['i11'] ?? 'bajo';
        $respuestas['i12'] = $_POST['i12'] ?? 'no';

        // 2. Baremo de valoración de riesgo
        if ($puntos >= 9) {
            $valoracion = 'EXTREMO';
        } elseif ($puntos >= 6) {
            $valoracion = 'ALTO';
        } elseif ($puntos >= 3) {
            $valoracion = 'MEDIO';
        } else {
            $valoracion = 'BAJO';
        }

        if (isset($_POST['i10']) && $_POST['i10'] === 'si' && ($valoracion === 'BAJO' || $valoracion === 'MEDIO')) {
            $valoracion = 'ALTO';
        }

        $datos['puntos'] = $puntos;
        $datos['valoracion'] = $valoracion;
        $datos['respuestas'] = $respuestas;

        if (!is_dir('datos')) {
            mkdir('datos');
        }

        $id = uniqid(); // Genera un ID único para enlazar los 3 JSON
        $incidenciaTexto = $datos['incidencia'] ?? '';
        $victimaData     = $datos['victima'] ?? [];
        $agresorData     = $datos['agresor'] ?? [];

        // A) Guardar en datos/incidencias.json
        $incidencias = file_exists('datos/incidencias.json') ? json_decode(file_get_contents('datos/incidencias.json'), true) : [];
        if (!is_array($incidencias)) { $incidencias = []; }
        $incidencias[] = [
            'id'         => $id,
            'fecha'      => date('d/m/Y H:i'),
            'incidencia' => $incidenciaTexto,
            'respuestas' => $respuestas,
            'puntos'     => $puntos,
            'valoracion' => $valoracion
        ];
        file_put_contents('datos/incidencias.json', json_encode($incidencias, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE));

        // B) Guardar en datos/victimas.json
        $victimas = file_exists('datos/victimas.json') ? json_decode(file_get_contents('datos/victimas.json'), true) : [];
        if (!is_array($victimas)) { $victimas = []; }
        $victimaData['idIncidencia'] = $id;
        $victimas[] = $victimaData;
        file_put_contents('datos/victimas.json', json_encode($victimas, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE));

        // C) Guardar en datos/agresores.json
        $agresores = file_exists('datos/agresores.json') ? json_decode(file_get_contents('datos/agresores.json'), true) : [];
        if (!is_array($agresores)) { $agresores = []; }
        $agresorData['idIncidencia'] = $id;
        $agresores[] = $agresorData;
        file_put_contents('datos/agresores.json', json_encode($agresores, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE));

        echo "<div style='font-family: Arial; padding: 20px; background: #eafaf1; border: 2px solid #2ecc71;'>";
        echo "<h1 style='color: #27ae60;'>¡Prueba Superada!</h1>";
        echo "<h2>Puntuación calculada: $puntos</h2>";
        echo "<h2>Nivel de riesgo: $valoracion</h2>";
        echo "<hr><h3>Contenido de la mochila (\$datos):</h3><pre>";
        print_r($datos);
        echo "</pre></div>";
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
        <input type="hidden" name="datos" value="<?= htmlspecialchars($json)?>"/>
        <button name="comenzar">Empezar</button>
    </form>

    <div>CREADO POR:</div>
    <div>
        Iván Tercero Rodriguez<br>
        Lorenzo Lozano Gata<br>
        Rodrigo Prieto Pozo
    </div>
</body>
</html>
