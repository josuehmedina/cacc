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
        case 1:
            $id_alumno = $data['id_alumno'];
            $stmt = $conn->prepare("CALL ObtenerVideosPorAlumno(:id)");
            $stmt->bindParam(':id', $id_alumno);
            $stmt->execute();
            $pagos = $stmt->fetchAll(PDO::FETCH_ASSOC);

            echo json_encode([ "status" => "success", "datos"  => $pagos ], JSON_UNESCAPED_UNICODE | JSON_NUMERIC_CHECK);
            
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
