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
        // ========== CREAR UN NUEVO PAGO ==========
        case 1:
            try {
                $conn->beginTransaction();

                $Id_alumnos    = $data['Id_alumnos'] ?? null;
                $Id_cursos     = $data['Id_cursos'] ?? null;
                $Concepto      = $data['Concepto'] ?? null;
                $Monto         = $data['Monto'] ?? null;
                $FechaPago     = $data['FechaPago'] ?? null;
                $RutaPago      = $data['RutaPago'] ?? null;
                $Observaciones = $data['Observaciones'] ?? null;

                $consultaPago = "INSERT INTO inscritos_pagos (Id_alumnos, Id_cursos, Concepto, Monto, FechaPago, RutaPago, Observaciones) 
                                 VALUES (:Id_alumnos, :Id_cursos, :Concepto, :Monto, :FechaPago, :RutaPago, :Observaciones)";
                $stmtPago = $conn->prepare($consultaPago);
                $stmtPago->execute([
                    ':Id_alumnos'    => $Id_alumnos,
                    ':Id_cursos'     => $Id_cursos,
                    ':Concepto'      => $Concepto,
                    ':Monto'         => $Monto,
                    ':FechaPago'     => $FechaPago,
                    ':RutaPago'      => $RutaPago,
                    ':Observaciones' => $Observaciones
                ]);

                $conn->commit();

                echo json_encode(["status" => "ok", "message" => "Registro creado exitosamente", "idAlumno" => $Id_alumnos]);
            } catch (Exception $e) {
                $conn->rollBack();
                http_response_code(500);
                echo json_encode(["status" => "error", "message" => $e->getMessage()]);
            }
            break;

        // ========== LISTAR TODOS LOS GRUPOS ==========
        case 2:
            $consulta = "SELECT gr.Id, gr.Nombre_grupo, ce.nombre_escuelas, cc.nombre_cursos, gr.Fecha_inicio,
                        gr.Fecha_fin FROM grupos gr INNER JOIN catalogo_escuelas ce ON gr.Id_escuelas = ce.id
                        INNER JOIN catalogo_cursos cc ON gr.Id_cursos = cc.id";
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

        case 4:
            try {
                $idGrupo = $data['idGrupo'] ?? null;
                $alumnos = $data['alumnos'] ?? [];

                if (!$idGrupo || empty($alumnos)) {
                    echo json_encode(["status" => "error", "message" => "Faltan datos de grupo o alumnos"]);
                    exit;
                }

                $conn->beginTransaction();

                // Puedes ajustar el nombre de la tabla a la que estás insertando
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
