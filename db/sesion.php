<?php

session_start();

header('Content-Type: application/json; charset=utf-8');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo json_encode([
        'err' => true,
        'msg' => 'Método no permitido'
    ]);
    exit;
}

$pk_persona = $_POST['PK_persona'] ?? null;
$usuario    = $_POST['usuario'] ?? null;
$ci         = $_POST['ci'] ?? null;

if (!$pk_persona || !$usuario || !$ci) {
    echo json_encode([
        'err' => true,
        'msg' => 'Datos incompletos'
    ]);
    exit;
}

session_regenerate_id(true);

$_SESSION['PK_persona'] = $pk_persona;
$_SESSION['usuario']    = $usuario;
$_SESSION['ci']         = $ci;

echo json_encode([
    'err' => false,
    'msg' => 'Sesión iniciada correctamente'
]);
