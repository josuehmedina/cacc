<?php
$uploadDir = "documentos/";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $response = [];

    $fileKeys = ["ruta_ine", "ruta_curp", "ruta_pago"];

    foreach ($fileKeys as $key) {
        if (isset($_FILES[$key]) && $_FILES[$key]['error'] === 0) {
            $fileInfo = pathinfo($_FILES[$key]["name"]);
            $extension = isset($fileInfo['extension']) ? "." . $fileInfo['extension'] : "";

            $fileName = time() . "_" . $key . $extension;
            $targetFilePath = $uploadDir . $fileName;

            if (move_uploaded_file($_FILES[$key]["tmp_name"], $targetFilePath)) {
                $response[$key] = [
                    "status" => "ok",
                    "ruta" => $targetFilePath
                ];
            } else {
                $response[$key] = ["status" => "error", "message" => "Error al mover la imagen"];
            }
        } else {
            $response[$key] = ["status" => "error", "message" => "No se recibió la imagen $key"];
        }
    }

    echo json_encode($response);
}
?>