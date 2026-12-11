<?php

$ruta = $_GET['ruta'] ?? 'home';

if (!headers_sent()) {
    header('Location: public/web.php?ruta=' . urlencode($ruta)); 
    exit;
}