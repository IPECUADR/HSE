<?php

session_start();

header('Content-Type: application/json; charset=utf-8');

// VALIDAR MÉTODO
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo json_encode([
        'err' => true,
        'msg' => 'Método no permitido'
    ]);
    exit;
}

// VALIDAR SESIÓN
$ci = $_SESSION['ci'] ?? null;
$us = $_SESSION['usuario'] ?? null;

if (!$ci || !$us) {
    echo json_encode([
        'err' => true,
        'msg' => 'Sesión no válida'
    ]);
    exit;
}

// DATOS POST
$compromiso = trim($_POST['compromiso'] ?? '');
$fk_regla = $_POST['fk_regla'] ?? null;

if ($compromiso === '' || !$fk_regla || !is_numeric($fk_regla)) {
    echo json_encode([
        'err' => true,
        'msg' => 'Completa los datos del compromiso'
    ]);
    exit;
}

// CONEXIÓN
require_once '../sys/sys.conf.php';

try {

    // VALIDAR SI YA EXISTE UNA RESPUESTA
    $stmt = $pdo->prepare("
        SELECT PK_respuestas
        FROM respuestas
        WHERE ci_persona = :ci
        AND FK_regla = :regla
        LIMIT 1
    ");

    $stmt->execute([
        ':ci'    => $ci,
        ':regla' => (int)$fk_regla
    ]);

    if ($stmt->fetch(PDO::FETCH_ASSOC)) {
        echo json_encode([
            'err' => true,
            'msg' => 'Ya registraste un compromiso para esta regla'
        ]);
        exit;
    }

    // INSERTAR COMPROMISO
    $stmt = $pdo->prepare("
        INSERT INTO respuestas (
            ci_persona,
            nombre_apellido,
            compromiso_rp,
            FK_regla,
            fc_aut_rg_rp,
            fc_aut_up_rp,
            us_aut_rp,
            us_del_aut_rp,
            status_rp
        ) VALUES (
            :ci,
            :nombre,
            :compromiso,
            :regla,
            NOW(),
            NOW(),
            :usuario,
            '',
            2
        )
    ");

    $stmt->execute([
        ':ci'         => $ci,
        ':nombre'     => $us,
        ':compromiso' => $compromiso,
        ':regla'      => (int)$fk_regla,
        ':usuario'    => $ci
    ]);

    echo json_encode([
        'err' => false,
        'msg' => 'Compromiso guardado correctamente',
        'id'  => $pdo->lastInsertId()
    ]);

} catch (Exception $e) {

    error_log($e->getMessage());

    echo json_encode([
        'err' => true,
        'msg' => 'Error al guardar el compromiso'
    ]);

}
