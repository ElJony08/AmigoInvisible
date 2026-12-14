<?php
require_once 'clases/GestorAsignaciones.php';

header('Content-Type: application/json; charset=utf-8');

if ($_SERVER['REQUEST_METHOD'] !== 'POST' || !isset($_POST['c'])) {
    http_response_code(400);
    exit(json_encode(['ok' => false]));
}

$gestor = new GestorAsignaciones();
$asignacion = $gestor->desvelar($_POST['c']);

if ($asignacion == null) {
    exit(json_encode(['ok' => false]));
}

echo json_encode([
    'ok' => true,
    'nombre' => $asignacion->getRegalado(),
    'foto' => $asignacion->getFoto()
]);
