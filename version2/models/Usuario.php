<?php
class Usuario {
    public static function obtenerPorId($conn, $id) {
        $stmt = $conn->prepare("SELECT * FROM usuarios WHERE Id = :Id");
        $stmt->execute([':Id' => $id]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }
}