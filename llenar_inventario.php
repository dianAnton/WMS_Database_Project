<?php 
    $host = "localhost";
    $db = "bodega_wms_test";
    $user = "postgres";
    $password = "TU_PASSWORD_AQUI";


    try {
        $conexion = new PDO ("pgsql:host=$host; port=5432; dbname=$db;", $user, $password);
        echo "Conexion Exitosa";

        $sentencia = $conexion->prepare("INSERT INTO inventario (location_id, product_id, cantidad) VALUES (?, ?, ?);");    

        $ubicaciones_disponibles = range(1, 12000);
        shuffle($ubicaciones_disponibles);

        $ubicaciones_seleccionadas = array_slice($ubicaciones_disponibles, 0, 1000);

        $conexion->beginTransaction();

        foreach ($ubicaciones_seleccionadas as $id_ubicacion)
            {
                $id_producto = rand(1, 100);
                $cantidad = rand(1, 20);

                $sentencia->execute([$id_ubicacion, $id_producto, $cantidad]);
            }
        
        
        $conexion->commit();
    }
    catch (PDOException $e) {
        echo "Error: " . $e->getMessage();
    }

?>