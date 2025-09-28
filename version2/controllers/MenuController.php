<?php
require_once __DIR__ . '/../models/Usuario.php';
require_once __DIR__ . '/../models/Menu.php';

class MenuController {
    public static function obtenerMenu($id) {
        $conn = Database::conectar();

        $usuario = Usuario::obtenerPorId($conn, $id);
        if (!$usuario) {
            return ["status" => "error", "message" => "Usuario no encontrado"];
        }

        if ($usuario['Id_tipo_usuario'] == 4) {
            $menu = Menu::obtenerGeneral($conn);
        } else {
            $menu = Menu::obtenerPorPermisos($conn, $id);
        }

        return ["status" => "ok", "menu" => $menu];
    }
}
