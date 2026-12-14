<?php
require_once 'clases/Participante.php';
require_once 'clases/Sorteo.php';
require_once 'clases/GestorAsignaciones.php';

// La clave se pone en Render como variable de entorno CLAVE_ADMIN
$clave = isset($_GET['clave']) ? $_GET['clave'] : '';
if (getenv('CLAVE_ADMIN') === false || !hash_equals(getenv('CLAVE_ADMIN'), $clave)) {
    http_response_code(403);
    exit('Nada que ver aquí 👀');
}

$gestor = new GestorAsignaciones();

// Solo para pruebas: sorteo.php?clave=XXX&reset=1
if (isset($_GET['reset'])) {
    $gestor->borrarTodo();
    header('Location: sorteo.php?clave=' . urlencode($clave));
    exit;
}

$mensaje = 'El sorteo ya estaba hecho. Estos son los enlaces:';

// Solo se sortea una vez
if (!$gestor->haySorteo()) {
    $sorteo = new Sorteo();
    $sorteo->addParticipante(new Participante('Jon', 'Markel'));
    $sorteo->addParticipante(new Participante('Beñat', 'Jon'));
    $sorteo->addParticipante(new Participante('Endika', 'Elene'));
    $sorteo->addParticipante(new Participante('Elene', 'Endika'));
    $sorteo->addParticipante(new Participante('Markel', 'Beñat'));

    foreach ($sorteo->sortear() as $a) {
        $gestor->guardar($a);
    }
    $mensaje = '¡Sorteo hecho! Manda a cada uno su enlace:';
}

$base = 'https://' . $_SERVER['HTTP_HOST'] . '/?c=';
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sorteo - Admin</title>
    <link rel="stylesheet" href="css/estilo.css">
</head>
<body class="admin">
    <h1>Amigo invisible</h1>
    <p><?= $mensaje ?></p>
    <table>
        <tr><th>Para</th><th>Enlace</th><th>Estado</th></tr>
        <?php foreach ($gestor->obtenerTodas() as $a): ?>
            <tr>
                <td><?= htmlspecialchars($a->getRegalador()) ?></td>
                <td><input type="text" readonly value="<?= $base . $a->getCodigo() ?>" onclick="this.select()"></td>
                <td><?= $a->yaDesvelado() ? '✅ Visto' : '⏳ Pendiente' ?></td>
            </tr>
        <?php endforeach; ?>
    </table>
</body>
</html>
