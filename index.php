<?php
$datos = [];

if (isset($_POST['datos'])){
    $datos = json_decode($_POST['datos'], true);
}
if(isset($_POST['pagina'])){
    if($_POST['pagina'] === '1'){
        $datos['incidencia'] = htmlspecialchars($_POST['incidencia'] ?? '');
        $datos['i1'] = htmlspecialchars($_POST['i1'] ?? '');
        $datos['i2'] = htmlspecialchars($_POST['i2'] ?? '');
        $datos['i9'] = htmlspecialchars($_POST['i9'] ?? '');
        $datos['i10'] = htmlspecialchars($_POST['i10'] ?? '');
    }
    if($_POST['pagina'] === '2'){
        $datos['victima'] = [
            'nombre' => htmlspecialchars($_POST['nombre'] ?? ''),
            'dni' => htmlspecialchars($_POST['dni'] ?? ''),
            'correo' => htmlspecialchars($_POST['correo'] ?? ''),
            'fecha' => htmlspecialchars($_POST['fechanacimiento'] ?? '')
        ];

        $datos['i5'] = htmlspecialchars($_POST['i5'] ?? '');
        $datos['i6'] = htmlspecialchars($_POST['i6'] ?? '');
        $datos['i7'] = htmlspecialchars($_POST['i7'] ?? '');
        $datos['i8'] = htmlspecialchars($_POST['i8'] ?? '');
        $datos['i11'] = htmlspecialchars($_POST['i11'] ?? '');
        $datos['i12'] = htmlspecialchars($_POST['i12'] ?? '');

        $error = '';
        if(empty($_POST['nombre']) || trim($_POST['nombre']) == ''){
            $error .= 'El nombre de la víctima no puede estar vacio (debe rellenar este campo). <br />';
        }
        if (($_POST['dni'] ?? '') == '' && !preg_match('/^[0-9]{8}[A-Za-z]$/', $_POST['dni'])) {
            $error .= 'El DNI de la víctima no tiene un formato válido (8 números y una letra). <br /> ';
        }
        if (($_POST['correo'] ?? '') == '' && !filter_var($_POST['correo'], FILTER_VALIDATE_EMAIL)) {
            $error .= 'El correo electrónico de la víctima no tiene un formato válido. <br />';
        }
        if ($error !== '') {
            require('html/datosVictima.html');
            die;
        }
    }

    if($_POST['pagina'] === '3'){
        $datos['agresor'] = [
            'nombre' => htmlspecialchars($_POST['nombreAgresor'] ?? ''),
            'dni' => htmlspecialchars($_POST['dniAgresor'] ?? ''),
            'correo' => htmlspecialchars($_POST['correoAgresor'] ?? ''),
            'fecha' => htmlspecialchars($_POST['fechaAgresor'] ?? '')
        ];

        $datos['i3'] = htmlspecialchars($_POST['i3'] ?? '');
        $datos['i4'] = htmlspecialchars($_POST['i4'] ?? '');

        $error = '';
        if(empty($_POST['nombreAgresor']) || trim($_POST['nombre']) == ''){
            $error .= 'El nombre del agresor no puede estar vacio (debe rellenar este campo). <br />';
        }
        if (($_POST['dniAgresor'] ?? '') == '' && !preg_match('/^[0-9]{8}[A-Za-z]$/', $_POST['dniAgresor'])) {
            $error .= 'El DNI del agresor no tiene un formato válido (8 números y una letra). <br /> ';
        }
        if (($_POST['correoAgresor'] ?? '') == '' && !filter_var($_POST['correoAgresor'], FILTER_VALIDATE_EMAIL)) {
            $error .= 'El correo electrónico del agresor no tiene un formato válido. <br />';
        }
        if ($error !== '') {
            require ('html/datosAgresor.html');
            die;
        }
    }   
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
    }
//-----------------------Navegación------------------------------------
    if(isset($_POST['comenzar']) || isset($_POST['volverIncidencia'])){
        require('html/formularioIncidencia.html');
        die;
    }else if(isset($_POST['irVictima'])){
        require('html/datosVictima.html');
        die;
    }else if(isset($_POST['irAgresor'])){
        require('html/datosAgresor.html');
        die;
    }else if(isset($_POST['formDatos'])){
        require('html/informeFinal.html');
        die;
    }else{
        require('html/indice.html');
    }