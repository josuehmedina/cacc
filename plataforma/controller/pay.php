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

        // ========== LISTAR TODOS LOS PAGOS ==========
        case 2:
            // 1) Obtenemos todos los pagos, junto con el alumno y el curso
            $consulta = "SELECT a.Id AS IdAlumno, a.Nombre AS NombreAlumno, cc.id AS IdCurso,
                         cc.nombre_cursos, cc.precio AS PrecioCurso, ip.Concepto AS PagoConcepto,
                         ip.Monto AS PagoMonto, ip.FechaPago AS PagoFecha, ip.RutaPago AS PagoRuta,
                         ip.Observaciones AS PagoObs, ip.Beca FROM inscritos_pagos ip INNER JOIN alumnos a 
                         ON ip.Id_alumnos = a.Id INNER JOIN catalogo_cursos cc ON ip.Id_cursos = cc.id
            ";
            $stmt = $conn->query($consulta);
            $pagos = $stmt->fetchAll(PDO::FETCH_ASSOC);

            // 2) Creamos un array intermedio donde agrupamos por alumno+curso
            $resumen = [];

            foreach ($pagos as $fila) {
                // Clave única: IdAlumno_IdCurso
                $clave = $fila['IdAlumno'] . '_' . $fila['IdCurso'];

                if (!isset($resumen[$clave])) {
                    // Inicializamos la estructura para este alumno-curso
                    $resumen[$clave] = [
                        'id_alumno'        => (int)$fila['IdAlumno'],
                        'id_curso'         => (int)$fila['IdCurso'],
                        'nombre'           => $fila['NombreAlumno'],
                        'diplomado'        => $fila['nombre_cursos'],
                        'costo_diplomado'  => (float)$fila['PrecioCurso'],
                        'total_pagado'     => 0.0,
                        'beca'             => (int)$fila['Beca'],
                        'pagos'            => []  // aquí iremos empujando cada pago individual
                    ];
                }

                // Acumulamos el monto en total_pagado
                $resumen[$clave]['total_pagado'] += (float)$fila['PagoMonto'];

                // Agregamos un elemento al array de pagos con los detalles
                $resumen[$clave]['pagos'][] = [
                    'concepto'      => $fila['PagoConcepto'],
                    'monto'         => (float)$fila['PagoMonto'],
                    'fecha_pago'    => $fila['PagoFecha'],
                    'ruta_pago'     => $fila['PagoRuta'],
                    'observaciones' => $fila['PagoObs']
                ];
            }

            // 3) Calculamos el restante para cada agrupación (alumno-curso)
            foreach ($resumen as &$alumnoCurso) {
                $alumnoCurso['restante'] = $alumnoCurso['costo_diplomado'] - $alumnoCurso['total_pagado'] - $alumnoCurso['beca'];
            }
            unset($alumnoCurso);

            // 4) Reindexamos para devolver un array numérico en lugar de asociativo
            $resultado_final = array_values($resumen);

            // 5) Emitimos JSON
            echo json_encode([
                "status" => "success",
                "datos"  => $resultado_final
            ], JSON_UNESCAPED_UNICODE | JSON_NUMERIC_CHECK);
            break;

        // ========== ACTUALIZAR USUARIO ==========
        case 3:
            $idUsuario = $data['Id'] ?? null;
            $Nombre    = $data['Nombre'] ?? null;
            $Usuario   = $data['Usuario'] ?? null;
            $Password  = $data['Password'] ?? null;
            $Activo    = $data['Activo'] ?? 0;
            $Fecha_alta = $data['fechaAlta'] ?? null;
            $Id_tipo_usuario = $data['Id_tipo_usuario'] ?? null;
            $Tipo_usuario = $data['Tipo_usuario_text'] ?? null;
            $Ruta_foto   = $data['Ruta_foto'] ?? null;

            if (!$idUsuario) {
                http_response_code(400);
                echo json_encode(["status" => "error", "message" => "Falta el ID del usuario"]);
                exit;
            }

            $consulta = "UPDATE usuarios SET Nombre = :Nombre, Usuario = :Usuario, Password = :Password, Activo = :Activo,
                        Fecha_alta = :Fecha_alta, Id_tipo_usuario = :Id_tipo_usuario, Tipo_usuario = :Tipo_usuario,
                        Ruta_foto = :Ruta_foto WHERE Id = :idUsuario";

            $stmt = $conn->prepare($consulta);
            $resultado = $stmt->execute([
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

            echo json_encode(["status" => $resultado ? "ok" : "error"]);
            break;

        // ========== ELIMINAR USUARIO ==========
        case 4:
            $idUsuario = $data['Id'] ?? null;

            if (!$idUsuario) {
                http_response_code(400);
                echo json_encode(["status" => "error", "message" => "Falta el ID del usuario"]);
                exit;
            }

            $consulta = "DELETE FROM usuarios WHERE Id = :idUsuario";
            $stmt = $conn->prepare($consulta);
            $resultado = $stmt->execute([':idUsuario' => $idUsuario]);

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
