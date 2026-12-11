<?php

// ============================================================
// CONFIGURACIÓN
// ============================================================

$urlBase = realpath(__DIR__ . '/../controller') . DIRECTORY_SEPARATOR;

// ============================================================
// OBTENER RUTA
// ============================================================

$ruta = trim($_GET['ruta'] ?? 'home');

// ============================================================
// DEFINICIÓN DE RUTAS
// ============================================================

$rutas = [

    // Sistema
    'home'           => 'home.control.php',
    'arbol' => 'arbol.control.php',
     'Salir' => 'log_out.control.php',
   
    
];

// ============================================================
// VALIDAR RUTA
// ============================================================

if (!isset($rutas[$ruta])) {

    http_response_code(404);

    die(json_encode([
        'err'  => true,
        'msg'  => 'La ruta solicitada no existe',
        'icon' => 'error'
    ]));
}

// ============================================================
// CARGAR CONTROLADOR
// ============================================================

$controlador = $urlBase . $rutas[$ruta];

if (!is_file($controlador)) {

    http_response_code(500);

    die(json_encode([
        'err'  => true,
        'msg'  => 'Controlador no encontrado',
        'icon' => 'error'
    ]));
}

// ============================================================
// EJECUTAR CONTROLADOR
// ============================================================

require_once $controlador;