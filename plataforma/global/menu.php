<?php
    require '../conn/conexion.php';
    header('Content-Type: application/json');

    $Id = filter_input(INPUT_POST, 'Id', FILTER_SANITIZE_NUMBER_INT);

    try{
        $consulta = "SELECT * FROM usuarios WHERE Id = :Id";
        $stmt = $conn->prepare($consulta);
        $stmt->execute([':Id' => $Id]);
        $usuario = $stmt->fetch(PDO::FETCH_ASSOC);

        $menu = [];

        $Id_tipo_usuario = $usuario['Id_tipo_usuario'];

        if($Id_tipo_usuario == 4){

            $query = "SELECT * FROM menu WHERE Alumno != 1";
            $stmt_menu = $conn->prepare($query);
            $stmt_menu->execute();

        } else{

            $query = "SELECT m.Id, m.Seccion, m.Url 
                    FROM menu m
                    INNER JOIN permisos p ON m.Id = p.Id_menu
                    WHERE p.Id_usuario = ?";
            $stmt_menu = $conn->prepare($query);
            $stmt_menu->execute([$Id]);

        }

        $menu = $stmt_menu->fetchAll(PDO::FETCH_ASSOC);

        echo json_encode(["status" => "ok", "menu" => $menu]);
    } catch(Exception $e){
        echo json_encode(["status" => "error", "menu" => $e]);
    } 
?>