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
        // ========== CREAR UNA NUEVA CLASE ==========
        case 1:
            try {
                $conn->beginTransaction();

                $titulo      = $data['titulo'] ?? null;
                $descripcion = $data['descripcion'] ?? null;
                $privacidad  = $data['privacidad'] ?? null;
                $idgrupo     = $data['idGrupo'] ?? null;
                $grupo       = $data['grupo'] ?? null;
                $url         = $data['url'] ?? null;

                $consultaPago = "INSERT INTO videos (Titulo, Descripcion, Privacidad, Id_grupo, Nombre_grupo, Url) 
                                 VALUES (:titulo, :descripcion, :privacidad, :idGrupo, :grupo, :url)";
                $stmtPago = $conn->prepare($consultaPago);
                $stmtPago->execute([
                    ':titulo'      => $titulo,
                    ':descripcion' => $descripcion,
                    ':privacidad'  => $privacidad,
                    ':idGrupo'     => $idgrupo,
                    ':grupo'       => $grupo,
                    ':url'         => $url,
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
            $consulta = "SELECT * FROM videos ORDER BY Id DESC";
            $stmt = $conn->query($consulta);
            $courses = $stmt->fetchAll(PDO::FETCH_ASSOC);
            echo json_encode(["status" => "success", "datos" => $courses]);
            break;
        
        case 3:
            $idClase = $data['idClase'] ?? null;
            
            try {
                $conn->beginTransaction();

                $stmt = $conn->prepare("DELETE FROM videos WHERE Id = :idClase");
                $stmt->execute([':idClase' => $idClase]);

                $conn->commit();
                echo json_encode(["status" => "success", "message" => "Clase eliminada correctamente"]);
            } catch (Exception $e) {
                $conn->rollBack();
                http_response_code(500);
                echo json_encode(["status" => "error", "message" => "Error al eliminar la clase", "error" => $e->getMessage()]);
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
