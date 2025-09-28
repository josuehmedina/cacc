<?php
class Menu {
    public static function obtenerPorPermisos($conn, $id_usuario) {
        $stmt = $conn->prepare("
            SELECT m.Id, m.Seccion, m.Url 
            FROM menu m
            INNER JOIN permisos p ON m.Id = p.Id_menu
            WHERE p.Id_usuario = :Id
        ");
        $stmt->execute([':Id' => $id_usuario]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public static function obtenerGeneral($conn) {
        $stmt = $conn->query("SELECT * FROM menu WHERE Alumno != 1");
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
}