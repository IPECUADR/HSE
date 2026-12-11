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

// VALIDAR SESIÓN
$ci = $_SESSION['ci'] ?? null;

if (!$ci) {
    echo json_encode([
        'err' => true,
        'msg' => 'Sesión no válida'
    ]);
    exit;
}

// CONEXIÓN
require_once '../sys/sys.conf.php';

try {

    $stmt = $pdo->prepare("

      SELECT
                r.PK_regla AS id,
                r.regla_text,
                r.img_regla,
                rp.fc_aut_rg_rp,
                rp.status_rp,

                CASE
                    WHEN rp.status_rp = 1 THEN 'COMPLETADO'
                    WHEN rp.status_rp = 2 THEN 'CON COMPROMISO'
                    ELSE 'PENDIENTE'
                END AS estado,

                rp.compromiso_rp

            FROM reglas r

            LEFT JOIN respuestas rp
                ON rp.FK_regla = r.PK_regla
                AND rp.ci_persona = :ci

            ORDER BY r.PK_regla ASC



    ");

    $stmt->execute([
        ':ci' => $ci
    ]);

 
  

    $data = $stmt->fetchAll();

    echo json_encode($data);

} catch (Exception $e) {

    error_log($e->getMessage());

    echo json_encode([
        'err' => true,
        'msg' => 'Error al cargar las reglas'
    ]);

}

