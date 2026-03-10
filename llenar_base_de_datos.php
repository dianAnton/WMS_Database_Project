<?php 
    $host = "localhost";
    $db = "bodega_wms_test";
    $user = "postgres";
    $password = "TU_PASSWORD_AQUI";


    try {
        $conexion = new PDO ("pgsql:host=$host; port=5432; dbname=$db;", $user, $password);
        echo "Conexion Exitosa";

        $sentencia = $conexion->prepare("INSERT INTO ubicaciones (piso, pasillo, columna, nivel, posicion) VALUES (?, ?, ?, ?, ?);");

        $conexion->beginTransaction();

        for ($piso = 1; $piso <= 3; $piso++)
        {
            foreach (range('A', 'H') as $pasillo)
                {
                    for ($columna = 1; $columna <= 10; $columna++)
                        {
                            for ($nivel = 1; $nivel <= 5; $nivel++)
                                {
                                    for ($posicion = 1; $posicion <= 10; $posicion++)
                                        {
                                            $sentencia->execute([$piso, $pasillo, $columna, $nivel, $posicion]);
                                        }
                                }
                        }
                }
        }
        $conexion->commit();
    }
    catch (PDOException $e) {
        echo "Error: " . $e->getMessage();
    }

?>