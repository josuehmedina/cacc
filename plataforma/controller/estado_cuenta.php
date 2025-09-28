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
        case 2:
            $id_alumno = $data['id_alumno'];
            $stmt = $conn->prepare("CALL ObtenerPagos(:id)");
            $stmt->bindParam(':id', $id_alumno);
            $stmt->execute();
            $pagos = $stmt->fetchAll(PDO::FETCH_ASSOC);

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
                $alumnoCurso['restante'] = $alumnoCurso['costo_diplomado'] - $alumnoCurso['total_pagado'];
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
        // ========== LISTAR TODOS LOS PAGOS ==========
        case 1:
            $id_alumno = $data['id_alumno'];

            // 1) Obtenemos todos los pagos, junto con el alumno y el curso
            $consulta = "SELECT a.Id AS IdAlumno, a.Nombre AS NombreAlumno, cc.id AS IdCurso,
                         cc.nombre_cursos, cc.precio AS PrecioCurso, ip.Concepto AS PagoConcepto,
                         ip.Monto AS PagoMonto, ip.FechaPago AS PagoFecha, ip.RutaPago AS PagoRuta,
                         ip.Observaciones AS PagoObs, ip.Beca FROM inscritos_pagos ip INNER JOIN alumnos a 
                         ON ip.Id_alumnos = a.Id INNER JOIN catalogo_cursos cc ON ip.Id_cursos = cc.id
                         WHERE a.Id = :id_alumno
            ";
            $stmt = $conn->prepare($consulta);
            $stmt->bindParam(':id_alumno', $id_alumno, PDO::PARAM_INT);
            $stmt->execute();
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
                        'beca'             => (float)$fila['Beca'],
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
