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
        // ========== CREAR UN NUEVO GRUPO ==========
        case 1:
            try {
                $conn->beginTransaction();

                $Nombre_grupo = $data['Nombre_grupo'] ?? null;
                $Id_cursos    = $data['Id_cursos'] ?? null;
                $Id_escuelas  = $data['Id_escuelas'] ?? null;
                $Fecha_inicio = $data['Fecha_inicio'] ?? null;
                $Fecha_fin    = $data['Fecha_fin'] ?? null;
                $Id_estatus   = $data['Id_estatus'] ?? null;

                $consultaPago = "INSERT INTO grupos (Nombre_grupo, Id_cursos, Id_escuelas, Fecha_inicio, Fecha_fin, Id_estatus) 
                                 VALUES (:Nombre_grupo, :Id_cursos, :Id_escuelas, :Fecha_inicio, :Fecha_fin, :Id_estatus)";
                $stmtPago = $conn->prepare($consultaPago);
                $stmtPago->execute([
                    ':Nombre_grupo' => $Nombre_grupo,
                    ':Id_cursos'    => $Id_cursos,
                    ':Id_escuelas'  => $Id_escuelas,
                    ':Fecha_inicio' => $Fecha_inicio,
                    ':Fecha_fin'    => $Fecha_fin,
                    ':Id_estatus'   => $Id_estatus
                ]);

                $conn->commit();

                echo json_encode(["status" => "ok", "message" => "Registro creado exitosamente"]);
            } catch (Exception $e) {
                $conn->rollBack();
                http_response_code(500);
                echo json_encode(["status" => "error", "message" => $e->getMessage()]);
            }
        break;

        // ========== LISTAR TODOS LOS GRUPOS ==========
        case 2:
            $consulta = "SELECT gr.Id, gr.Nombre_grupo, gr.Id_escuelas, ce.nombre_escuelas, gr.Id_cursos, 
                        cc.nombre_cursos, gr.Fecha_inicio, gr.Fecha_fin, gr.Id_estatus FROM grupos gr LEFT JOIN 
                        catalogo_escuelas ce ON gr.Id_escuelas = ce.id LEFT JOIN catalogo_cursos cc ON gr.Id_cursos = cc.id;";
            $stmt = $conn->query($consulta);
            $courses = $stmt->fetchAll(PDO::FETCH_ASSOC);
            echo json_encode(["status" => "success", "datos" => $courses]);
        break;

        // ========== LISTAR TODOS LOS CURSOS POR ESCUELA ==========
        case 3:
            $idEscuela = $data['idEscuela'] ?? null;

            $consulta = "SELECT ce.nombre_escuelas, cc.id, cc.nombre_cursos, cc.precio
                 FROM catalogo_cursos cc
                 INNER JOIN catalogo_escuelas ce ON
                 cc.id_escuelas = ce.id WHERE ce.id = :idEscuela";
            $stmt = $conn->prepare($consulta);
            $stmt->execute([':idEscuela' => $idEscuela]);
            $courses = $stmt->fetchAll(PDO::FETCH_ASSOC);

            echo json_encode(["status" => "success", "datos" => $courses]);
        break;
        
        // ========== GUARDAR ALUMNOS EN UN GRUPO ==========
        case 4:
            try {
                $idGrupo = $data['idGrupo'] ?? null;
                $alumnos = $data['alumnos'] ?? [];

                if (!$idGrupo || empty($alumnos)) {
                    echo json_encode(["status" => "error", "message" => "Faltan datos de grupo o alumnos"]);
                    exit;
                }

                $conn->beginTransaction();

                $deleteStmt = $conn->prepare("DELETE FROM grupos_alumnos WHERE Id_grupos = :idGrupo");
                $deleteStmt->execute([':idGrupo' => $idGrupo]);

                $stmt = $conn->prepare("INSERT INTO grupos_alumnos (Id_grupos, Id_alumnos, Nombre_alumno)
                                        VALUES (:idGrupo, :idAlumno, :nombreAlumno)");

                foreach ($alumnos as $alumno) {
                    $idAlumno = $alumno['id'];
                    $nombreAlumno = $alumno['nombre'];

                    $stmt->execute([
                        ':idGrupo' => $idGrupo,
                        ':idAlumno' => $idAlumno,
                        ':nombreAlumno' => $nombreAlumno
                    ]);   
                }

                $conn->commit();
                echo json_encode(["status" => "success", "message" => "Alumnos guardados correctamente"]);
            } catch (Exception $e) {
                $conn->rollBack();
                http_response_code(500);
                echo json_encode(["status" => "error", "message" => "Error al guardar los alumnos", "error" => $e->getMessage()]);
            }
        break;

        // ========== LISTAR ALUMNOS DE UN GRUPO ==========
        case 5:
            $idGrupo = $data['idGrupo'] ?? null;

            $consulta = "SELECT gr.Id, gr.Nombre_grupo, gra.Id_alumnos, gra.Nombre_alumno FROM grupos gr 
                         INNER JOIN grupos_alumnos gra ON gr.Id = gra.Id_grupos WHERE gr.Id = :idgrupo";
            $stmt = $conn->prepare($consulta);
            $stmt->execute([':idgrupo' => $idGrupo]);
            $groups = $stmt->fetchAll(PDO::FETCH_ASSOC);
            echo json_encode(["status" => "success", "datos" => $groups]);

        break;

        // ========== ELIMINAR UN GRUPO ==========
        case 6:
            $idGrupo = $data['idGrupo'] ?? null;
            
            try {
                $conn->beginTransaction();

                // Eliminar alumnos asociados al grupo
                $stmtAlumnos = $conn->prepare("DELETE FROM grupos_alumnos WHERE Id_grupos = :idGrupo");
                $stmtAlumnos->execute([':idGrupo' => $idGrupo]);

                // Eliminar el grupo
                $stmtGrupo = $conn->prepare("DELETE FROM grupos WHERE Id = :idGrupo");
                $stmtGrupo->execute([':idGrupo' => $idGrupo]);

                $conn->commit();
                echo json_encode(["status" => "success", "message" => "Grupo eliminado correctamente"]);
            } catch (Exception $e) {
                $conn->rollBack();
                http_response_code(500);
                echo json_encode(["status" => "error", "message" => "Error al eliminar el grupo", "error" => $e->getMessage()]);
            }
        break;

        // ========== ACTUALIZAR UN GRUPO ==========
        case 7:
            try {
                $conn->beginTransaction();

                $Id = $data['Id'] ?? null;
                $Nombre_grupo = $data['Nombre_grupo'] ?? null;
                $Id_cursos = $data['Id_cursos'] ?? null;
                $Id_escuelas = $data['Id_escuelas'] ?? null;
                $Fecha_inicio = $data['Fecha_inicio'] ?? null;
                $Fecha_fin = $data['Fecha_fin'] ?? null;
                $Id_estatus = $data['Id_estatus'] ?? null;

                $consulta = "UPDATE grupos SET Nombre_grupo = :Nombre_grupo, Id_cursos = :Id_cursos, 
                                 Id_escuelas = :Id_escuelas, Fecha_inicio = :Fecha_inicio, 
                                 Fecha_fin = :Fecha_fin, Id_estatus = :Id_estatus WHERE Id = :id";
                $stmt = $conn->prepare($consulta);
                $stmt->execute([
                    ':Nombre_grupo' => $Nombre_grupo,
                    ':Id_cursos' => $Id_cursos,
                    ':Id_escuelas' => $Id_escuelas,
                    ':Fecha_inicio' => $Fecha_inicio,
                    ':Fecha_fin' => $Fecha_fin,
                    ':Id_estatus' => $Id_estatus,
                    ':id' => $Id
                ]);

                $conn->commit();

                echo json_encode(["status" => "ok", "message" => "Registro actualizado exitosamente"]);
            } catch (Exception $e) {
                $conn->rollBack();
                http_response_code(500);
                echo json_encode(["status" => "error", "message" => "Error al actualizar el grupo", "error" => $e->getMessage()]);
            }
        break;
        
        case 8:
            $idCurso = $data['id_curso'];

            try {
                $consulta = "SELECT gr.Id, gr.Nombre_grupo, gr.Id_escuelas, ce.nombre_escuelas, gr.Id_cursos, cc.nombre_cursos, 
                            gr.Fecha_inicio, gr.Fecha_fin, gr.Id_estatus FROM grupos gr
                            LEFT JOIN catalogo_escuelas ce ON gr.Id_escuelas = ce.id
                            LEFT JOIN catalogo_cursos cc ON gr.Id_cursos = cc.id WHERE gr.Id_cursos = :idCurso;";

                $stmt = $conn->prepare($consulta);
                $stmt->execute([':idCurso' => $idCurso]);

                $grupos = $stmt->fetchAll(PDO::FETCH_ASSOC);
                echo json_encode(["status" => "success", "datos" => $grupos]);
            } catch (Exception $e) {
                echo json_encode(["status" => "error", "mensaje" => "Falta el id del curso."]);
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
