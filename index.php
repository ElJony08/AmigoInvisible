<?php
require_once 'clases/GestorAsignaciones.php';

$codigo = isset($_GET['c']) ? $_GET['c'] : '';
$asignacion = null;

if ($codigo != '') {
    $gestor = new GestorAsignaciones();
    $asignacion = $gestor->buscar($codigo);
}

$puedeAbrir = $asignacion != null && !$asignacion->yaDesvelado();
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Amigo invisible</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Press+Start+2P&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="css/estilo.css">
</head>
<body>
    <canvas id="particulas"></canvas>

    <div id="escena">
        <?php if ($puedeAbrir): ?>
            <p id="saludo">Hola, <?= htmlspecialchars($asignacion->getRegalador()) ?></p>

            <div id="rayos"></div>

            <div id="cofre">
                <div class="tapa"><div class="cierre"></div></div>
                <div class="cuerpo"><div class="banda"></div></div>
            </div>

            <div id="premio">
                <div class="marco"><img id="foto" alt=""></div>
                <p id="nombre"></p>
            </div>

            <button id="boton" data-codigo="<?= htmlspecialchars($codigo) ?>">DESVELAR</button>
        <?php elseif ($asignacion != null): ?>
            <p class="aviso">Este cofre ya está vacío 💀</p>
        <?php else: ?>
            <p class="aviso">Aquí no hay ningún cofre 🤔</p>
        <?php endif; ?>
    </div>

    <div id="flash"></div>

    <script src="js/cofre.js"></script>
</body>
</html>
