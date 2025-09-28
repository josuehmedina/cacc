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
        // ========== CREAR UN NUEVO CURSO ==========
        case 1:
            try {
                $conn->beginTransaction();

                $nombre_escuelas = $data['nombre_escuelas'] ?? null;
                $cursos = $data['cursos'] ?? [];

                // Insertar la escuela
                $stmtEscuela = $conn->prepare("INSERT INTO catalogo_escuelas (nombre_escuelas) VALUES (:nombre_escuelas)");
                $stmtEscuela->execute([':nombre_escuelas' => $nombre_escuelas]);
                $idEscuela = $conn->lastInsertId();

                // Insertar los cursos asociados a la escuela
                $stmtCurso = $conn->prepare("INSERT INTO catalogo_cursos (nombre_cursos, precio, id_escuelas) VALUES (:nombre_cursos, :precio, :id_escuelas)");
                foreach ($cursos as $curso) {
                    $stmtCurso->execute([
                        ':nombre_cursos' => $curso['nombre'],
                        ':precio'        => $curso['precio'],
                        ':id_escuelas'   => $idEscuela
                    ]);
                }

                $conn->commit();

                echo json_encode(["status" => "ok", "message" => "Registro creado exitosamente"]);
            } catch (Exception $e) {
                $conn->rollBack();
                http_response_code(500);
                echo json_encode(["status" => "error", "message" => $e->getMessage()]);
            }
            break;

        // ========== LISTAR TODOS LOS CURSOS ==========
        case 2:
            $consulta = "SELECT ce.id, ce.nombre_escuelas, cc.id as id_curso, cc.nombre_cursos, cc.precio
                         FROM catalogo_cursos cc INNER JOIN catalogo_escuelas ce ON cc.id_escuelas = ce.id";
            $stmt = $conn->query($consulta);
            $courses = $stmt->fetchAll(PDO::FETCH_ASSOC);
            echo json_encode(["status" => "success", "datos" => $courses]);
            break;

        case 3: 
        // =========== ELIMINAR UN CURSO ==========
            $idCurso = $data['idCurso'] ?? null;
            
            try{
                $conn->beginTransaction();

                $stmt = $conn->prepare("DELETE FROM catalogo_escuelas WHERE id = :id");
                $stmt->execute([':id' => $idCurso]);

                $stmtcourse = $conn->prepare("DELETE FROM catalogo_cursos WHERE id_escuelas = :id");
                $stmtcourse->execute([':id' => $idCurso]);

                $conn->commit();

                echo json_encode(["status" => "ok", "message" => "Registro Borrado exitosamente"]);
            } catch (Exception $e) {
                http_response_code(400);
                echo json_encode(["status" => "error", "message" => "ID de curso no recibido"]);
                exit;
            }
            break;    
        
        // ========== ACTUALIZAR ESCUELA Y SUS CURSOS ==========
        case 4:
            try {
                $conn->beginTransaction();

                $idEscuela = $data['idEscuela'] ?? null;
                $nombre_escuelas = $data['nombre_escuelas'] ?? null;
                $cursos = $data['cursos'] ?? [];

                // Actualizar la escuela
                $stmtEscuela = $conn->prepare("UPDATE catalogo_escuelas SET nombre_escuelas = :nombre_escuelas WHERE id = :id");
                $stmtEscuela->execute([':nombre_escuelas' => $nombre_escuelas, ':id' => $idEscuela]);

                foreach ($cursos as $curso) {
                    if (isset($idEscuela)) {
                        // Actualizar curso existente
                        $stmtUpdateCurso = $conn->prepare("UPDATE catalogo_cursos SET nombre_cursos = :nombre_cursos, precio = :precio WHERE id = :id ");
                        $stmtUpdateCurso->execute([
                            ':nombre_cursos' => $curso['nombre'],
                            ':precio'        => $curso['precio'],
                            ':id'   => $curso['id_curso']
                        ]);
                    } else {
                        // Insertar nuevo curso
                        $stmtInsertCurso = $conn->prepare("INSERT INTO catalogo_cursos (nombre_cursos, precio, id_escuelas) VALUES (:nombre_cursos, :precio, :id_escuelas)");
                        $stmtInsertCurso->execute([
                            ':nombre_cursos' => $curso['nombre'],
                            ':precio'        => $curso['precio'],
                            ':id_escuelas'   => $idEscuela
                        ]);
                    }
                }
                // Eliminar cursos existentes
                // $stmtDeleteCursos = $conn->prepare("DELETE FROM catalogo_cursos WHERE id_escuelas = :id");
                // $stmtDeleteCursos->execute([':id' => $idEscuela]);

                // Insertar los nuevos cursos
                // $stmtCurso = $conn->prepare("INSERT INTO catalogo_cursos (nombre_cursos, precio, id_escuelas) VALUES (:nombre_cursos, :precio, :id_escuelas)");
                // foreach ($cursos as $curso) {
                //     $stmtCurso->execute([
                //         ':nombre_cursos' => $curso['nombre'],
                //         ':precio'        => $curso['precio'],
                //         ':id_escuelas'   => $idEscuela
                //     ]);
                // }

                $conn->commit();

                echo json_encode(["status" => "ok", "message" => "Registro actualizado exitosamente"]);
            } catch (Exception $e) {
                $conn->rollBack();
                http_response_code(500);
                echo json_encode(["status" => "error", "message" => $e->getMessage()]);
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
