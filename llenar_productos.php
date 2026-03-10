<?php 
    $host = "localhost";
    $db = "bodega_wms_test";
    $user = "postgres";
    $password = "TU_PASSWORD_AQUI";


    try {
        $conexion = new PDO ("pgsql:host=$host; port=5432; dbname=$db;", $user, $password);
        echo "Conexion Exitosa";

        $sentencia = $conexion->prepare("INSERT INTO productos (marca, tipo, nombre) VALUES (?, ?, ?);");    

        $categorias = ["Perfume", "Maquillaje", "Crema", "Ropa", "Accesorio"];
        $marcas = ["Chanel", "Dior", "L'Oreal", "Adidas", "Zara"];

        $conexion->beginTransaction();

        for ($i = 1; $i <= 100; $i++) {
            
            $indice_categoria = array_rand($categorias);
            $categoria_elegida = $categorias[$indice_categoria];

            $indice_marca = array_rand($marcas);
            $marca_elegida = $marcas[$indice_marca];

            $nombre_elegido = "Producto de Prueba " .$i;

            $sentencia->execute([$marca_elegida, $categoria_elegida, $nombre_elegido]);

        }
        
        $conexion->commit();
    }
    catch (PDOException $e) {
        echo "Error: " . $e->getMessage();
    }

?>