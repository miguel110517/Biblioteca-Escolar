<?php
session_start();

// Verificar si el usuario NO está logueado
if (!isset($_SESSION['usuario'])) {
    header("Location: /biblioteca_escolar/login.php");
    exit;
}

// Verificar si NO es administrador
if ($_SESSION['usuario']['tipo_usuario'] !== 'administrador') {
    header("Location: /biblioteca_escolar/index.php");
    exit;
}
