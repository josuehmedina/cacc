<?php
require_once __DIR__ . '/../vendor/autoload.php';
require_once __DIR__ . '/../conn/conexion.php';

use Firebase\JWT\JWT;

header('Content-Type: application/json');

$usuario = $_POST['usuario'] ?? '';
$password = $_POST['contrasena'] ?? '';

$stmt = $conn->prepare("SELECT * FROM usuarios WHERE Usuario = :usuario");
$stmt->execute([':usuario' => $usuario]);
$datos = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$datos['Activo']) {
    echo json_encode(["status" => "error", "message" => "Usuario inactivo"]);
    exit;
}

if ($datos && $password === $datos['Password']) {
    $key = 'clave_secreta_super_segura';
    $payload = [
        'iat' => time(),
        'exp' => time() + (60 * 60), // 1 hora de validez
        'sub' => $datos['Id'],
        'tipo' => $datos['Tipo_usuario']
    ];

    $jwt = JWT::encode($payload, $key, 'HS256');

    echo json_encode([
        "status" => "ok",
        "token" => $jwt,
        "usuario" => [
            "id" => $datos['Id'],
            "nombre" => $datos['Nombre'],
            "tipo" => $datos['Tipo_usuario']
        ]
    ]);
} else {
    echo json_encode(["status" => "error", "message" => "Credenciales inválidas"]);
}