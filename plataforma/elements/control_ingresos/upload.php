<?php
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_FILES['rutaPago'])) {
    try {
        $archivo = $_FILES['rutaPago'];
        $directorioDestino = '../alumnos/documentos/';

        // Validar errores de subida
        if ($archivo['error'] !== UPLOAD_ERR_OK) {
            throw new Exception('Error al subir el archivo.');
        }

        // Validar tipo permitido
        $permitidos = ['application/pdf', 'image/jpeg', 'image/png'];
        if (!in_array($archivo['type'], $permitidos)) {
            throw new Exception('Tipo de archivo no permitido.');
        }

        // Crear directorio si no existe
        if (!file_exists($directorioDestino)) {
            mkdir($directorioDestino, 0777, true);
        }

        // Generar nombre único
        $extension = pathinfo($archivo['name'], PATHINFO_EXTENSION);
        $nombreFinal = uniqid('pago_') . '.' . $extension;
        $rutaCompleta = $directorioDestino . $nombreFinal;

        // Mover archivo
        if (!move_uploaded_file($archivo['tmp_name'], $rutaCompleta)) {
            throw new Exception('No se pudo guardar el archivo.');
        }

        echo json_encode([
            "status" => "ok",
            "rutaGuardada" => $rutaCompleta
        ]);
    } catch (Exception $e) {
        http_response_code(500);
        echo json_encode([
            "status" => "error",
            "message" => $e->getMessage()
        ]);
    }
}
?>
