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
        // ========== CREAR UN NUEVO REGISTRO ==========
        case 1:
            try {
                $conn->beginTransaction();

                $Nombre       = $data['Nombre'] ?? null;
                $Correo       = $data['Correo'] ?? null;
                $Celular      = $data['Celular'] ?? null;
                $Direccion    = $data['Direccion'] ?? null;
                $Ciudad       = $data['Ciudad'] ?? null;
                $Estado       = $data['Estado'] ?? null;
                $Num_ref1     = $data['Num_ref1'] ?? null;
                $Num_ref2     = $data['Num_ref2'] ?? null;
                $Iden_oficial = $data['Iden_oficial'] ?? null;
                $Curp         = $data['Curp'] ?? null;
                $Id_asesor    = $data['Id_asesor'] ?? null;
                $Id_estatus   = 4;

                $Id_cursos     = $data['Id_cursos'] ?? null;
                $Concepto      = $data['Concepto'] ?? null;
                $Monto         = $data['Monto'] ?? null;
                $Beca          = $data['Beca'] ?? null;
                $FechaPago     = $data['FechaPago'] ?? null;
                $RutaPago      = $data['RutaPago'] ?? null;
                $Observaciones = $data['Observaciones'] ?? null;

                $Id_grupos = $data['Id_grupos'] ?? null;

                $consulta = "INSERT INTO alumnos (Nombre, Correo, Celular, Direccion, Ciudad, Estado, Num_ref1, Num_ref2, Iden_oficial, Curp, Id_asesor, Id_estatus)
                             VALUES (:Nombre, :Correo, :Celular, :Direccion, :Ciudad, :Estado, :Num_ref1, :Num_ref2, :Iden_oficial, :Curp, :Id_asesor, :Id_estatus)";
                $stmt = $conn->prepare($consulta);
                $stmt->execute([
                    ':Nombre'       => $Nombre,
                    ':Correo'       => $Correo,
                    ':Celular'      => $Celular,
                    ':Direccion'    => $Direccion,
                    ':Ciudad'       => $Ciudad,
                    ':Estado'       => $Estado,
                    ':Num_ref1'     => $Num_ref1,
                    ':Num_ref2'     => $Num_ref2,
                    ':Iden_oficial' => $Iden_oficial,
                    ':Curp'         => $Curp,
                    ':Id_asesor'    => $Id_asesor,
                    ':Id_estatus'   => $Id_estatus
                ]);

                $idAlumno = $conn->lastInsertId();

                $consultaPago = "INSERT INTO inscritos_pagos (Id_alumnos, Id_cursos, Concepto, Monto, Beca, FechaPago, RutaPago, Observaciones) 
                                 VALUES (:Id_alumnos, :Id_cursos, :Concepto, :Monto, :Beca, :FechaPago, :RutaPago, :Observaciones)";
                $stmtPago = $conn->prepare($consultaPago);
                $stmtPago->execute([
                    ':Id_alumnos'    => $idAlumno,
                    ':Id_cursos'     => $Id_cursos,
                    ':Concepto'      => $Concepto,
                    ':Monto'         => $Monto,
                    ':Beca'         => $Beca,
                    ':FechaPago'     => $FechaPago,
                    ':RutaPago'      => $RutaPago,
                    ':Observaciones' => $Observaciones
                ]);
                
                // Insertar en usuarios
                $usuario = $Correo;
                $password = 'CACC' . str_pad($idAlumno, 3, '0', STR_PAD_LEFT);

                $consultaUsuario = "INSERT INTO usuarios (Id_alumno, Nombre, Usuario, Password, Activo, Id_tipo_usuario, 
                                    Tipo_usuario, Id_es_alumno, Fecha_alta) VALUES (:Id_alumno, :Nombre, :usuario, :password, :Activo,
                                    :Id_tipo_usuario, :Tipo_usuario, :Id_es_alumno, :Fecha_alta)";
                $stmtUsuario = $conn->prepare($consultaUsuario);
                $stmtUsuario->execute([
                    ':Id_alumno'       => $idAlumno,
                    ':Nombre'          => $Nombre,
                    ':usuario'         => $usuario,
                    ':password'        => $password,
                    ':Activo'          => 1,
                    ':Id_tipo_usuario' => 3,
                    ':Tipo_usuario'    => 'Alumno',
                    ':Id_es_alumno'    => 1,
                    ':Fecha_alta'      => $FechaPago
                ]);
                
                // Insertar en grupos_alumnos
                $consultaCurso = "INSERT INTO grupos_alumnos (Id_grupos, Id_alumnos, Nombre_alumno, Fecha_alta) 
                                  VALUES (:Id_grupos, :Id_alumnos, :Nombre_alumno, :Fecha_alta)";
                $stmtCurso = $conn->prepare($consultaCurso);
                $stmtCurso->execute([
                    ':Id_grupos' => $Id_grupos,
                    ':Id_alumnos'  => $idAlumno,
                    ':Nombre_alumno' => $Nombre,
                    ':Fecha_alta' => $FechaPago
                ]);

                $conn->commit();

                echo json_encode(["status" => "ok", "message" => "Registro creado exitosamente", "idAlumno" => $idAlumno]);
            } catch (Exception $e) {
                $conn->rollBack();
                http_response_code(500);
                echo json_encode(["status" => "error", "message" => $e->getMessage()]);
            }
            break;

        // ========== LISTAR TODOS LOS ALUMNOS ==========
        case 2:
            $idAsesor = $data['idAsesor'] ?? null;
            $filtro_asesor = "";
            if($idAsesor != 0){
                $filtro_asesor = " WHERE Id_asesor =".$idAsesor;
            }
            $consulta = "WITH PrimerPago AS ( SELECT *, ROW_NUMBER() OVER (PARTITION BY Id_alumnos ORDER BY FechaPago ASC) AS rn FROM inscritos_pagos )
                        SELECT a.*, ip.Concepto, ip.Monto, ip.FechaPago, ip.RutaPago, ip.Observaciones AS Observacion_pago,
                            cc.id AS IdCurso, cc.nombre_cursos, cc.nom, cc.precio, ce.Nom AS EstatusNombre, ce.Color
                        FROM alumnos a
                        LEFT JOIN PrimerPago ip ON a.Id = ip.Id_alumnos AND ip.rn = 1
                        LEFT JOIN catalogo_cursos cc ON ip.Id_cursos = cc.Id
                        LEFT JOIN catalogo_estatus ce ON ce.Id = a.Id_estatus".$filtro_asesor;
            $stmt = $conn->query($consulta);
            $alumnos = $stmt->fetchAll(PDO::FETCH_ASSOC);
            echo json_encode(["status" => "success", "datos" => $alumnos]);
            break;

        // ========== ACTUALIZAR ALUMNO ==========
        case 3:
            $Nombre       = $data['Nombre'] ?? null;
            $Correo       = $data['Correo'] ?? null;
            $Celular      = $data['Celular'] ?? null;
            $Direccion    = $data['Direccion'] ?? null;
            $Ciudad       = $data['Ciudad'] ?? null;
            $Estado       = $data['Estado'] ?? null;
            $Num_ref1     = $data['Num_ref1'] ?? null;
            $Num_ref2     = $data['Num_ref2'] ?? null;
            $Iden_oficial = $data['Iden_oficial'] ?? null;
            $Curp         = $data['Curp'] ?? null;
            $Id_asesor    = $data['Id_asesor'] ?? null;
            $idAlumno     = $data['Id'] ?? null;

            $Id_cursos     = $data['Id_cursos'] ?? null;
            $Concepto      = $data['Concepto'] ?? null;
            $Monto         = $data['Monto'] ?? null;
            $FechaPago     = $data['FechaPago'] ?? null;
            $RutaPago      = $data['RutaPago'] ?? null;
            $Observaciones = $data['Observaciones'] ?? null;

            $consulta = "UPDATE alumnos SET Nombre = :Nombre, Correo = :Correo, Celular = :Celular, Direccion = :Direccion,
                         Ciudad = :Ciudad, Estado = :Estado, Num_ref1 = :Num_ref1, Num_ref2 = :Num_ref2,Iden_oficial = :Iden_oficial, 
                         Curp = :Curp, Id_asesor = :Id_asesor WHERE Id = :idAlumno";

            $stmt = $conn->prepare($consulta);
            $resultado = $stmt->execute([
                ':Nombre'       => $Nombre,
                ':Correo'       => $Correo,
                ':Celular'      => $Celular,
                ':Direccion'    => $Direccion,
                ':Ciudad'       => $Ciudad,
                ':Estado'       => $Estado,
                ':Num_ref1'     => $Num_ref1,
                ':Num_ref2'     => $Num_ref2,
                ':Iden_oficial' => $Iden_oficial,
                ':Curp'         => $Curp,
                ':Id_asesor'    => $Id_asesor,
                ':idAlumno'     => $idAlumno
            ]);

            $consultaPago = "UPDATE inscritos_pagos SET Id_cursos = :Id_cursos, Concepto = :Concepto, Monto = :Monto, FechaPago = :FechaPago, 
                             RutaPago = :RutaPago, Observaciones = :Observaciones WHERE Id_alumnos = :Id_alumnos";
                             
            $stmtPago = $conn->prepare($consultaPago);
            $stmtPago->execute([
                ':Id_alumnos'    => $idAlumno,
                ':Id_cursos'     => $Id_cursos,
                ':Concepto'      => $Concepto,
                ':Monto'         => $Monto,
                ':FechaPago'     => $FechaPago,
                ':RutaPago'      => $RutaPago,
                ':Observaciones' => $Observaciones
            ]);

            echo json_encode(["status" => $resultado ? "ok" : "error"]);
            break;

        // ========== ELIMINAR ALUMNO ==========
        case 4:
            $id = $data['Id'] ?? null;

            try {
                $conn->beginTransaction();

                // Eliminar alumnos
                $stmtAlumnos = $conn->prepare("DELETE FROM alumnos WHERE Id = :id");
                $stmtAlumnos->execute([':id' => $id]);

                // Eliminar tambien el pago del alumno
                $stmtGrupo = $conn->prepare("DELETE FROM inscritos_pagos WHERE Id_alumnos = :id");
                $stmtGrupo->execute([':id' => $id]);

                $conn->commit();
                echo json_encode(["status" => "success", "message" => "Grupo eliminado correctamente"]);
            } catch (Exception $e) {
                $conn->rollBack();
                http_response_code(500);
                echo json_encode(["status" => "error", "message" => "Error al eliminar el grupo", "error" => $e->getMessage()]);
            }
            break;
        
        // ========== VALIDAR ALUMNO ==========
        case 5:    
            $idAlumno = $data['Id_alumnos'] ?? null;
            $Id_cursos = $data['Id_cursos'] ?? null;
            $Id_estatus = $data['Id_estatus'] ?? null;
            $Observaciones = $data['Observaciones'] ?? null;

            $consulta = "UPDATE alumnos SET Id_estatus = :Id_estatus, Observaciones = :Observaciones 
                         WHERE Id = :idAlumno";
            $stmt = $conn->prepare($consulta);
            $resultado = $stmt->execute([
                ':idAlumno' => $idAlumno,
                ':Id_estatus' => $Id_estatus,
                ':Observaciones' => $Observaciones
            ]);

            $consultaCurso = "INSERT INTO inscritos_cursos (Id_alumnos, Id_cursos, Id_estatus) 
                              VALUES (:Id_alumnos, :Id_cursos, :Id_estatus)"; 
                             
            $stmtCurso = $conn->prepare($consultaCurso);
            $stmtCurso->execute([
                ':Id_alumnos'    => $idAlumno,
                ':Id_cursos'     => $Id_cursos,
                ':Id_estatus'      => $Id_estatus,
            ]);

            echo json_encode(["status" => $resultado ? "ok" : "error"]);
            break;
        
        // ========== CORRECCION ALUMNO ==========
        case 6:
            $idAlumno = $data['Id_alumnos'] ?? null;
            $Id_estatus = $data['Id_estatus'] ?? null;
            $Observaciones = $data['Observaciones'] ?? null;

            $consulta = "UPDATE alumnos SET Id_estatus = :Id_estatus, Observaciones = :Observaciones 
                         WHERE Id = :idAlumno";
            $stmt = $conn->prepare($consulta);
            $resultado = $stmt->execute([
                ':idAlumno' => $idAlumno,
                ':Id_estatus' => $Id_estatus,
                ':Observaciones' => $Observaciones
            ]);

            echo json_encode(["status" => $resultado ? "ok" : "error"]);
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
