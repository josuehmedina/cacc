<?php
require '../conn/conexion.php';

try {
    $jsonData = file_get_contents('php://input');
    $data = json_decode($jsonData, true);  // Decodificar JSON a un array asociativo

    if ($data === null) {
        echo json_encode(["status" => "error", "message" => "Datos JSON inválidos"]);
        exit;
    }

    $idmov = $data['idMov'] ?? null;

    switch ($idmov) {
        // ========== CREAR UN NUEVO REGISTRO ==========
        case 1:
            try {
                // Iniciar transacción
                $conn->beginTransaction();

                $Nombre          = $data['Nombre'] ?? null;
                $Usuario         = $data['Usuario'] ?? null;
                $Password        = $data['Password'] ?? null;
                $Activo          = $data['Activo'] ?? 0; 
                $Fecha_alta      = $data['fechaAlta'] ?? null;
                $Id_tipo_usuario = $data['Id_tipo_usuario'] ?? null;
                $Tipo_usuario    = $data['Tipo_usuario_text'] ?? null;
                $Ruta_foto       = $data['Ruta_foto'] ?? '';
                $Permisos        = $data['Permisos'] ?? [];

                $consulta = "INSERT INTO usuarios (Nombre, Usuario, Password, Activo, Fecha_alta, Id_tipo_usuario, Tipo_usuario, Ruta_foto)
                             VALUES (:Nombre, :Usuario, :Password, :Activo, :Fecha_alta, :Id_tipo_usuario, :Tipo_usuario, :Ruta_foto)";

                $stmt = $conn->prepare($consulta);
                $stmt->execute([
                    ':Nombre'          => $Nombre,
                    ':Usuario'         => $Usuario,
                    ':Password'        => $Password,
                    ':Activo'          => $Activo,
                    ':Fecha_alta'      => $Fecha_alta,
                    ':Id_tipo_usuario' => $Id_tipo_usuario,
                    ':Tipo_usuario'    => $Tipo_usuario,
                    ':Ruta_foto'       => $Ruta_foto
                ]);

                $idUsuario = $conn->lastInsertId();

                if ($Tipo_usuario !== 'ROOT' && is_array($Permisos)) {
                    $consultaPermiso = "INSERT INTO permisos (Id_usuario, Id_menu) VALUES (:Id_usuario, :Id_menu)";
                    $stmtPermiso = $conn->prepare($consultaPermiso);

                    foreach ($Permisos as $permiso) {
                        $stmtPermiso->execute([
                            ':Id_usuario' => $idUsuario,
                            ':Id_menu'    => intval($permiso['Id_menu'])
                        ]);
                    }
                }

                // Confirmar la transacción
                $conn->commit();

                echo json_encode(["status" => "ok"]);
            } catch (Exception $e) {
                // Revertir cambios en caso de error
                $conn->rollBack();
                echo json_encode(["status" => "error", "message" => $e->getMessage()]);
            }
            break;

        // ========== ACTUALIZAR UN REGISTRO ==========
        case 2:
            try {
                // Iniciar transacción
                $conn->beginTransaction();

                // Obtener los datos del JSON
                $idUsuario       = $data['Id'] ?? null;
                $Nombre          = $data['Nombre'] ?? null;
                $Usuario         = $data['Usuario'] ?? null;
                $Password        = $data['Password'] ?? null;
                $Activo          = isset($data['Activo']) && $data['Activo'] !== null ? (int)$data['Activo'] : null;
                $Fecha_alta      = $data['fechaAlta'] ?? null;
                $Id_tipo_usuario = $data['Id_tipo_usuario'] ?? null;
                $Tipo_usuario    = $data['Tipo_usuario_text'] ?? null;
                $Ruta_foto       = $data['Ruta_foto'] ?? null;
                $Permisos        = $data['Permisos'] ?? [];

                if (!$idUsuario) {
                    echo json_encode(["status" => "error", "message" => "Falta el ID del usuario"]);
                    exit;
                }

                // Actualizar usuario
                $consulta = "UPDATE usuarios SET Nombre = :Nombre, Usuario = :Usuario, Password = :Password, Activo = :Activo,
                            Fecha_alta = :Fecha_alta, Id_tipo_usuario = :Id_tipo_usuario, Tipo_usuario = :Tipo_usuario,
                            Ruta_foto = :Ruta_foto WHERE Id = :idUsuario";

                $stmt = $conn->prepare($consulta);
                $stmt->execute([
                    ':Nombre'          => $Nombre,
                    ':Usuario'         => $Usuario,
                    ':Password'        => $Password,
                    ':Activo'          => $Activo,
                    ':Fecha_alta'      => $Fecha_alta,
                    ':Id_tipo_usuario' => $Id_tipo_usuario,
                    ':Tipo_usuario'    => $Tipo_usuario,
                    ':Ruta_foto'       => $Ruta_foto,
                    ':idUsuario'       => $idUsuario
                ]);

                // Eliminar permisos anteriores
                $conn->prepare("DELETE FROM permisos WHERE Id_usuario = :idUsuario")
                    ->execute([':idUsuario' => $idUsuario]);

                // Agregar nuevos permisos si no es ROOT
                if ($Tipo_usuario !== 'ROOT' && is_array($Permisos)) {
                    $consultaPermiso = "INSERT INTO permisos (Id_usuario, Id_menu) VALUES (:Id_usuario, :Id_menu)";
                    $stmtPermiso = $conn->prepare($consultaPermiso);

                    foreach ($Permisos as $permiso) {
                        $stmtPermiso->execute([
                            ':Id_usuario' => $idUsuario,
                            ':Id_menu'    => intval($permiso['Id_menu'])
                        ]);
                    }
                }

                // Confirmar la transacción
                $conn->commit();

                echo json_encode(["status" => "ok"]);
            } catch (Exception $e) {
                // Revertir cambios en caso de error
                $conn->rollBack();
                echo json_encode(["status" => "error", "message" => $e->getMessage()]);
            }
            break;

        // ========== ELIMINAR UN REGISTRO ==========
        case 3:
            try {
                $idUsuario = $data['Id'] ?? null;

                // Iniciar transacción
                $conn->beginTransaction();

                // Eliminar permisos relacionados
                $stmtPermisos = $conn->prepare("DELETE FROM permisos WHERE Id_usuario = :idUsuario");
                $stmtPermisos->execute([':idUsuario' => $idUsuario]);

                // Eliminar usuario
                $stmtUsuario = $conn->prepare("DELETE FROM usuarios WHERE Id = :idUsuario");
                $stmtUsuario->execute([':idUsuario' => $idUsuario]);

                // Confirmar la transacción
                $conn->commit();

                echo json_encode(["status" => "ok"]);
            } catch (Exception $e) {
                // Revertir cambios en caso de error
                $conn->rollBack();
                echo json_encode(["status" => "error", "message" => $e->getMessage()]);
            }
            break;

        // ========== LISTAR UN REGISTRO ==================
        case 4:
            $idUsuario = $data['Id'] ?? null;

            // Validar ID
            if (!$idUsuario) {
                echo json_encode(["status" => "error", "message" => "Falta el ID del usuario"]);
                exit;
            }

            // Obtener los datos del usuario
            $consulta = "SELECT * FROM usuarios WHERE Id = :idUsuario";
            $stmt = $conn->prepare($consulta);
            $stmt->execute([':idUsuario' => $idUsuario]);

            $usuario = $stmt->fetch(PDO::FETCH_ASSOC);

            echo json_encode($usuario ?: ["status" => "error", "message" => "Usuario no encontrado"]);
            break;

        // ========== LISTAR LOS PERMISOS ==================
        case 5:
            $query = "SELECT * FROM menu";
            $stmt_menu = $conn->query($query);
            $permisos = $stmt_menu->fetchAll(PDO::FETCH_ASSOC);

            echo json_encode($permisos);
            break;

        // ========== LISTAR TODOS LOS REGISTROS ==========
        default:
            $consulta = "SELECT * FROM usuarios";
            $stmt = $conn->query($consulta);
            $usuarios = $stmt->fetchAll(PDO::FETCH_ASSOC);

            $stmtPermisos = $conn->prepare("SELECT Id_menu FROM permisos WHERE Id_usuario = :idUsuario");

            foreach ($usuarios as &$usuario) {
                $stmtPermisos->execute([':idUsuario' => $usuario['Id']]);
                $usuario['Permisos'] = $stmtPermisos->fetchAll(PDO::FETCH_ASSOC); // Solo array de Id_menu
            }
            unset($usuario);

            echo json_encode($usuarios);
            break;

    }
} catch (PDOException $e) {
    echo json_encode(["status" => "error"]);
    error_log("Error en el CRUD: " . $e->getMessage()); // Log de errores
}
?>
