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
        if (($_POST['dni'] ?? '') !== '' && !preg_match('/^[0-9]{8}[A-Za-z]$/', $_POST['dni'])) {
            $error .= 'El DNI de la víctima no tiene un formato válido (8 números y una letra). ';
        }
        if (($_POST['correo'] ?? '') !== '' && !filter_var($_POST['correo'], FILTER_VALIDATE_EMAIL)) {
            $error .= 'El correo electrónico de la víctima no tiene un formato válido.';
        }
        if ($error !== '') {
            require ('datosvictima.php');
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
        if (($_POST['dniAgresor'] ?? '') !== '' && !preg_match('/^[0-9]{8}[A-Za-z]$/', $_POST['dniAgresor'])) {
            $error .= 'El DNI del agresor no tiene un formato válido (8 números y una letra). ';
        }
        if (($_POST['correoAgresor'] ?? '') !== '' && !filter_var($_POST['correoAgresor'], FILTER_VALIDATE_EMAIL)) {
            $error .= 'El correo electrónico del agresor no tiene un formato válido.';
        }
        if ($error !== '') {
            require ('datosagresor.php');
            die;
        }
    }
}

if(isset($_POST['comenzar']) || isset($_POST['volverIncidencia'])){
    require ('formularioIncidencia.php');
    die;
}

if(isset($_POST['irVictima'])){
    require ('datosvictima.php');
    die;
}

if(isset($_POST['irAgresor'])){
    require ('datosagresor.php');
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

        if(isset($_POST['formDatos'])){
            require 'html/informeFinal.html';
            die;
        }
    }

?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="css/inicio.css?v=20261019-3">
    <title>Inicio</title>
</head>
<body class="landing-page">
    <header class="site-header">
        <a class="brand" href="index.php" aria-label="Proyecto VioGen, inicio">
            <span class="brand-mark" aria-hidden="true">
                <svg viewBox="0 0 32 32" fill="none">
                    <path d="M16 27s-10-5.7-10-13a5.8 5.8 0 0 1 10-4 5.8 5.8 0 0 1 10 4c0 7.3-10 13-10 13Z" stroke="currentColor" stroke-width="2.2" stroke-linejoin="round"/>
                    <path d="M16 10v11m-4-5h8" stroke="currentColor" stroke-width="2.2" stroke-linecap="round"/>
                </svg>
            </span>
            <span>Proyecto <strong>VioGen</strong></span>
        </a>
        <span class="header-note"><span class="status-dot"></span> Un espacio de escucha y orientación</span>
    </header>

    <main class="landing-hero">
        <section class="hero-copy" aria-labelledby="hero-title">
            <span class="eyebrow"><span></span> ACOMPAÑAMIENTO · PREVENCIÓN · APOYO</span>
            <h1 id="hero-title">Tu voz importa.<br><span>Estamos para escucharte.</span></h1>
            <p class="hero-description">Un espacio para contar lo que está ocurriendo y ayudar a valorar cada situación con cuidado, respeto y confidencialidad.</p>

            <form method="post" class="landing-form">
                <input type="hidden" name="datos" value="<?= htmlspecialchars(json_encode($datos)) ?>"/>
                <button name="comenzar">
                    Comenzar ahora
                    <svg viewBox="0 0 20 20" fill="none" aria-hidden="true">
                        <path d="M4 10h12m-5-5 5 5-5 5" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/>
                    </svg>
                </button>
                <span class="form-note">
                    <svg viewBox="0 0 20 20" fill="none" aria-hidden="true">
                        <path d="M5.5 8V6a4.5 4.5 0 0 1 9 0v2m-10 0h11v9h-11V8Z" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                    </svg>
                    Puedes avanzar a tu ritmo
                </span>
            </form>

            <div class="hero-trust">
                <span class="trust-icon" aria-hidden="true">
                    <svg viewBox="0 0 24 24" fill="none">
                        <path d="m12 3 7 3v5c0 4.4-3 8-7 10-4-2-7-5.6-7-10V6l7-3Z" stroke="currentColor" stroke-width="1.7" stroke-linejoin="round"/>
                        <path d="m9 12 2 2 4-4" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"/>
                    </svg>
                </span>
                <span><strong>Un paso cada vez</strong><small>Rellena la información con calma.</small></span>
            </div>
        </section>

        <div class="hero-visual">
            <div class="visual-orbit orbit-one"></div>
            <div class="visual-orbit orbit-two"></div>
            <img src="img/acompanamiento.svg" alt="Ilustración de dos personas conversando en un espacio tranquilo rodeado de plantas">
            <div class="floating-note">
                <span class="note-sparkle" aria-hidden="true">✳</span>
                <span><strong>Te acompañamos</strong><small>Con respeto y sin juicios</small></span>
            </div>
            <span class="visual-caption">UN LUGAR SEGURO PARA EMPEZAR</span>
        </div>
    </main>

    <footer class="landing-footer">
        <span>PROYECTO VIOGEN</span>
        <span class="footer-divider" aria-hidden="true"></span>
        <span>Creado por Iván Tercero Rodriguez, Lorenzo Lozano Gata y Rodrigo Prieto Pozo</span>
    </footer>
</body>
</html>
