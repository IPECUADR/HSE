<?php

session_start();

// Evitar caché del navegador
header("Cache-Control: no-store, no-cache, must-revalidate, max-age=0");
header("Pragma: no-cache");

// ============================================================
// RESTRICCIÓN DE ACCESO DIRECTO
// ============================================================
if (basename($_SERVER['SCRIPT_FILENAME']) === basename(__FILE__)) {
    http_response_code(403);
    exit('Acceso denegado');
}

// ============================================================
// RUTA BASE DE VISTAS
// ============================================================
$urlBase = realpath(__DIR__ . '/../views');

if ($urlBase === false) {
    http_response_code(500);
    exit('Directorio de vistas no encontrado');
}

// ============================================================
// CARGAR SOLO HOME
// ============================================================
$vista = $urlBase . DIRECTORY_SEPARATOR . 'home.views.php';

if (!file_exists($vista)) {
    http_response_code(404);
    exit('Vista no encontrada');
}

require_once $vista;