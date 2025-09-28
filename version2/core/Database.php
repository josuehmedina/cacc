<?php
class Database {
    public static function conectar() {
        require __DIR__ . '/../conn/conexion.php';
        return $conn; // Asegúrate que $conn está definido en conexion.php
    }
}