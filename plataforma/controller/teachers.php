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

                $Nombre        = $data['Nombre'] ?? null;
                $Correo        = $data['Correo'] ?? null;
                $Telefono      = $data['Telefono'] ?? null;
                $Residencia    = $data['Residencia'] ?? null;
                $Especialidad  = $data['Especialidad'] ?? null;
                $Fecha_ingreso = $data['Fecha_ingreso'] ?? null;
                $Id_estatus    = $data['Id_estatus'] ?? null;

                $consultaClase = "INSERT INTO docentes (Nombre, Correo, Telefono, Residencia, Especialidad, Fecha_ingreso, Id_estatus) 
                                 VALUES (:Nombre, :Correo, :Telefono, :Residencia, :Especialidad, :Fecha_ingreso, :Id_estatus)";
                $stmt = $conn->prepare($consultaClase);
                $stmt->execute([
                    ':Nombre'        => $Nombre,
                    ':Correo'        => $Correo,
                    ':Telefono'      => $Telefono,
                    ':Residencia'    => $Residencia,
                    ':Especialidad'  => $Especialidad,
                    ':Fecha_ingreso' => $Fecha_ingreso,
                    ':Id_estatus'    => $Id_estatus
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
            $consulta = "SELECT * FROM docentes ORDER BY Id DESC";
            $stmt = $conn->query($consulta);
            $docentes = $stmt->fetchAll(PDO::FETCH_ASSOC);
            echo json_encode(["status" => "success", "datos" => $docentes]);
            break;
        
        case 3:
            $idDocente = $data['idDocente'] ?? null;
            
            try {
                $conn->beginTransaction();

                $stmt = $conn->prepare("DELETE FROM docentes WHERE Id = :idDocente");
                $stmt->execute([':idDocente' => $idDocente]);

                $conn->commit();
                echo json_encode(["status" => "success", "message" => "Clase eliminada correctamente"]);
            } catch (Exception $e) {
                $conn->rollBack();
                http_response_code(500);
                echo json_encode(["status" => "error", "message" => "Error al eliminar la clase", "error" => $e->getMessage()]);
            }
            break;
        
        case 4:
            try {
                $conn->beginTransaction();

                $idDocente = $data['idDocente'] ?? null;
                $Nombre        = $data['Nombre'] ?? null;
                $Correo        = $data['Correo'] ?? null;
                $Telefono      = $data['Telefono'] ?? null;
                $Residencia    = $data['Residencia'] ?? null;
                $Especialidad  = $data['Especialidad'] ?? null;
                $Fecha_ingreso = $data['Fecha_ingreso'] ?? null;
                $Id_estatus    = $data['Id_estatus'] ?? null;

                $consulta = "UPDATE docentes SET Nombre = :Nombre, Correo = :Correo, Telefono = :Telefono, Residencia = :Residencia, 
                             Especialidad = :Especialidad, Fecha_ingreso = :Fecha_ingreso, Id_estatus = :Id_estatus WHERE Id = :Id";
                             
                $stmt = $conn->prepare($consulta);
                $stmt->execute([
                    ':Nombre'        => $Nombre,
                    ':Correo'        => $Correo,
                    ':Telefono'      => $Telefono,
                    ':Residencia'    => $Residencia,
                    ':Especialidad'  => $Especialidad,
                    ':Fecha_ingreso' => $Fecha_ingreso,
                    ':Id_estatus'    => $Id_estatus,
                    ':Id'            => $idDocente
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
