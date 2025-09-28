<?php
    header('Content-Type: application/json');
    require '../conn/conexion.php';
    
    try {
        $Usuario  = filter_input(INPUT_POST, 'Usuario', FILTER_DEFAULT);
        $Password = filter_input(INPUT_POST, 'Password', FILTER_DEFAULT);

        if (!$Usuario || !$Password) {
            echo json_encode(["status" => "error", "message" => "Datos inválidos"]);
            exit;
        }

        $consulta = "SELECT Id, Id_alumno, Usuario, Nombre, Password, Activo, Tipo_usuario, Ruta_foto 
                     FROM usuarios WHERE Usuario = :Usuario";
        $stmt = $conn->prepare($consulta);
        $stmt->execute([':Usuario' => $Usuario]);
        $usuario = $stmt->fetch(PDO::FETCH_ASSOC);

        if ($usuario) {
            if (!$usuario['Activo']) {
                echo json_encode(["status" => "error", "message" => "Usuario inactivo"]);
                exit;
            }

            if ($Password === $usuario['Password']) {
            // if (password_verify($Password, $usuario['Password'])) {
                echo json_encode([
                    "status"         => "ok",
                    "Id"             => $usuario['Id'],
                    "Usuario"        => $usuario['Usuario'],
                    "Nombre"         => $usuario['Nombre'],
                    "Tipo_usuario"   => $usuario['Tipo_usuario'],
                    "Ruta_foto"      => $usuario['Ruta_foto'],
                    "Id_alumno"      => $usuario['Id_alumno']
                ]);
            } else {
                echo json_encode(["status" => "error", "message" => "Credenciales incorrectas"]);
            }
        } else {
            echo json_encode(["status" => "error", "message" => "Usuario no encontrado"]);
        }
    } catch (PDOException $e) {
        echo json_encode(["status" => "error", "message" => "Error en la base de datos"]);
        error_log("Error en la autenticación: " . $e->getMessage());
    } finally {
        $conn = null;
    }
?>