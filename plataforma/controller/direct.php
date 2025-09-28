<?php
require '../conn/conexion.php';

header("Content-Type: application/json");

try {
    $jsonData = file_get_contents('php://input');
    $data = json_decode($jsonData, true);

    if ($data === null) {
        http_response_code(400);
        echo json_encode(["status" => "error", "message" => "Datos JSON inválidos"]);
        exit;
    }

    $idmov = $data['idMov'] ?? null;

    if (!$idmov) {
        http_response_code(400);
        echo json_encode(["status" => "error", "message" => "idMov no recibido"]);
        exit;
    }

    switch ($idmov) {
        // ========== ALTA DE UN DOCENTE ==========
        case 1:
            try {
                $conn->beginTransaction();

                $Usuarios_id   = $data['Usuarios_id']   ?? null;
                $Nombre        = $data['Nombre']        ?? null;
                $Telefono      = $data['Telefono']      ?? null;
                $Activo        = $data['Activo']        ?? null;
                $Fecha_ingreso = $data['Fecha_ingreso'] ?? null;

                $consultaClase = "INSERT INTO direccion (usuarios_id, nombre, telefono, activo, fecha_alta) 
                                  VALUES (:Usuarios_id, :Nombre, :Telefono, :Activo, :Fecha_ingreso)";
                $stmt = $conn->prepare($consultaClase);
                $stmt->execute([
                    ':Usuarios_id'   => $Usuarios_id,
                    ':Nombre'        => $Nombre,
                    ':Telefono'      => $Telefono,
                    ':Activo'        => $Activo,
                    ':Fecha_ingreso' => $Fecha_ingreso
                ]);

                $conn->commit();

                echo json_encode(["status" => "ok", "message" => "Registro creado exitosamente"]);
            } catch (Exception $e) {
                $conn->rollBack();
                http_response_code(500);
                echo json_encode(["status" => "error", "message" => $e->getMessage()]);
            }
        break;

        // ========== LISTAR TODAS LAS CLASES ==========
        case 2:
            $consulta = "SELECT * FROM direccion ORDER BY id DESC";
            $stmt = $conn->query($consulta);
            $docentes = $stmt->fetchAll(PDO::FETCH_ASSOC);
            echo json_encode(["status" => "success", "datos" => $docentes]);
        break;
        
        case 3:
            $idDirectivo = $data['idDirectivo'] ?? null;
            
            try {
                $conn->beginTransaction();

                $stmt = $conn->prepare("DELETE FROM direccion WHERE id = :idDirectivo");
                $stmt->execute([':idDirectivo' => $idDirectivo]);

                $conn->commit();
                echo json_encode(["status" => "success", "message" => "Directivo eliminado correctamente"]);
            } catch (Exception $e) {
                $conn->rollBack();
                http_response_code(500);
                echo json_encode(["status" => "error", "message" => "Error al eliminar el directivo", "error" => $e->getMessage()]);
            }
        break;
        
        case 4:
            try {
                $conn->beginTransaction();

                $idDirectivo   = $data['idDirectivo']   ?? null;
                $Usuarios_id   = $data['Usuarios_id']   ?? null;
                $Nombre        = $data['Nombre']        ?? null;
                $Telefono      = $data['Telefono']      ?? null;
                $Activo        = $data['Activo']        ?? null;
                $Fecha_ingreso = $data['Fecha_ingreso'] ?? null;

                $consulta = "UPDATE direccion SET usuarios_id = :usuarios_id, nombre = :nombre, telefono = :telefono, activo = :activo, 
                             fecha_alta = :fecha_alta WHERE id = :id";
                             
                $stmt = $conn->prepare($consulta);
                $stmt->execute([
                    ':usuarios_id' => $Usuarios_id,
                    ':nombre'      => $Nombre,
                    ':telefono'    => $Telefono,
                    ':activo'      => $Activo,
                    ':fecha_alta'  => $Fecha_ingreso,
                    ':id'          => $idDirectivo,
                ]);

                $conn->commit();
                echo json_encode(["status" => "ok", "message" => "Registro modificado exitosamente"]);

            } catch (Exception $e) {
                $conn->rollBack();
                http_response_code(500);
                echo json_encode(["status" => "error", "message" => "Error al iniciar la transacción", "error" => $e->getMessage()]);
                exit;
            }
            break;

        default:
            http_response_code(400);
            echo json_encode(["status" => "error", "message" => "Operación no válida"]);
            break;
    }
} catch (PDOException $e) {
    http_response_code(500);
    echo json_encode(["status" => "error", "message" => $e->getMessage()]);
    error_log("Error en el CRUD: " . $e->getMessage());
}
?>
