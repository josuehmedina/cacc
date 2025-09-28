<?php
require_once __DIR__ . '/../core/Auth.php';
require_once __DIR__ . '/../core/Database.php';
require_once __DIR__ . '/../controllers/MenuController.php';

// header('Content-Type: application/json');

// Verificar token y obtener datos
$usuarioAutenticado = Auth::verificarToken();
$idUsuario = $usuarioAutenticado->sub;

$response = MenuController::obtenerMenu($idUsuario);
// echo json_encode($response);