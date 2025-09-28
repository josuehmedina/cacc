<?php

require '../conn/conexion.php'; 

function obtenerTotal($conn, $periodo) {
    $fecha_inicio = '';
    $fecha_fin = '';

    if ($periodo == 'ano') {
        $fecha_inicio = date('Y-01-01'); 
        $fecha_fin = date('Y-12-31');   
    } elseif ($periodo == 'mes') {
        $fecha_inicio = date('Y-m-01'); 
        $fecha_fin = date('Y-m-t');    
    } elseif ($periodo == 'semana') {
        // Obtenemos el primer día de la semana (lunes)
        $fecha_inicio = date('Y-m-d', strtotime('monday this week')); 
        // Obtenemos el último día de la semana (domingo)
        $fecha_fin = date('Y-m-d', strtotime('sunday this week'));  
    } elseif ($periodo == 'dia') {
        $fecha_inicio = date('Y-m-d'); 
        $fecha_fin = date('Y-m-d'); 
    }

    $query = "SELECT SUM(Monto) AS total FROM inscritos_pagos WHERE STR_TO_DATE(FechaPago, '%Y-%m-%d') BETWEEN :fecha_inicio AND :fecha_fin";
    $stmt = $conn->prepare($query);
    $stmt->bindParam(':fecha_inicio', $fecha_inicio, PDO::PARAM_STR);
    $stmt->bindParam(':fecha_fin', $fecha_fin, PDO::PARAM_STR);
    $stmt->execute();
    $row = $stmt->fetch(PDO::FETCH_ASSOC);
    return $row['total'] ?? 0;
}

// Totales por Año
$total_ano = obtenerTotal($conn, 'ano');

// Totales por Mes
$total_mes = obtenerTotal($conn, 'mes');

// Totales por Semana
$total_semana = obtenerTotal($conn, 'semana');

// Totales por Día
$total_dia = obtenerTotal($conn, 'dia');

// Comparativa mes actual vs mes pasado
$total_mes_pasado = obtenerTotal($conn, 'mes');
$comparativa_mes = ($total_mes_pasado > 0) ? (($total_mes - $total_mes_pasado) / $total_mes_pasado) * 100 : 0;

// Respuesta en formato JSON
$response = [
    "total_ano" => $total_ano,
    "total_mes" => $total_mes,
    "total_semana" => $total_semana,
    "total_dia" => $total_dia,
    "comparativa_mes" => round($comparativa_mes, 2)
];

// Devolver los resultados en formato JSON
echo json_encode($response);
?>
