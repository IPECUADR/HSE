<?php

session_start();

// Datos de sesión
$pk_persona = $_SESSION['PK_persona'] ?? null;
$usuario   = $_SESSION['usuario'] ?? null;
$ci        = $_SESSION['ci'] ?? null;




// Evitar caché del navegador
header("Cache-Control: no-store, no-cache, must-revalidate, max-age=0");
header("Pragma: no-cache");

// Validar sesión
if (!$pk_persona) {
    http_response_code(401);

    header('Location: ../public/web.php?ruta=home');
    
    exit('Sesión no válida');

    
 
}

// Restricción de acceso directo
if (basename($_SERVER['SCRIPT_FILENAME']) === basename(__FILE__)) {
    http_response_code(403);
    exit('Acceso denegado');
}

// Ruta base de vistas
$urlBase = realpath(__DIR__ . '/../views');

if ($urlBase === false) {
    http_response_code(500);
    exit('Directorio de vistas no encontrado');
}

// Cargar vista
$vista = $urlBase . DIRECTORY_SEPARATOR . 'arbol.views.php';

if (!file_exists($vista)) {
    http_response_code(404);
    exit('Vista no encontrada');
}

require_once $vista;