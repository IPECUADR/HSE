<?php
session_start();

header('Content-Type: application/json; charset=utf-8');

if (empty($_SESSION['PK_persona'])) {

    echo json_encode([
        'err' => true,
        'msg' => 'Sesión no válida'
    ]);

    exit;
}

echo json_encode([
    'err' => false,
    'msg' => 'Sesión activa',
    'data' => [
        'PK_persona' => $_SESSION['PK_persona'],
        'usuario' => $_SESSION['usuario'] ?? ''
    ]
]);

exit;
