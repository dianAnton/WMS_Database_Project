<?php 

// Configuracion de acceso a la base de datos.
$host = "localhost";
$db = "bodega_wms_test";
$user = "postgres";
$password = "TU_PASSWORD_AQUI";

// Inicializamos resultados como array vacio para evitar errores en el HTML si la consulta falla
$resultados = [];

try {

    // Conectar PHP con bases de datos de forma segura
    $conexion = new PDO ("pgsql:host=$host; port=5432; dbname=$db;", $user, $password);
    
    // Configuramos PDO para que lance excepciones en caso de error
    $conexion->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    // Capuramos los datos para los filtros de busqueda
    $busqueda = isset($_GET['busqueda']) ? trim($_GET['busqueda']) : '';
    $f_piso   = isset($_GET['piso'])     ? $_GET['piso']     : '';
    $f_pasillo = isset($_GET['pasillo'])  ? $_GET['pasillo']  : '';

    // Seleccionamos coordenadas de ubicaciones, nombre de producto y cantidad
    $sql = "SELECT 
                u.piso, u.pasillo, u.columna, u.nivel, u.posicion,
                p.nombre AS producto, 
                i.cantidad
            FROM ubicaciones u
            LEFT JOIN inventario i ON u.location_id = i.location_id
            LEFT JOIN productos p ON i.product_id = p.product_id";

    // Creamos un array para guardar las condiciones del WHERE
    // Y otro array para los parametros que se inyectaran de forma segura
    $condiciones = [];
    $params = [];

    // Filtro por texto para las ubicaciones vacias
    if ($busqueda !== "") {

        // Si el valor de la busqueda es vacia o vacias, guardamos la condicion p.nombre is NULL
        if (strtolower($busqueda) == 'vacia' || strtolower($busqueda) == 'vacias') {
            $condiciones[] = "p.nombre IS NULL";

        // En otro caso, guadamos la condicion como p.nombre ILIKE ?, not case sensitive    
        } else {
            $condiciones[] = "p.nombre ILIKE ?"; 

            // Utilizamos los % para buscar coincidencias parciales
            $params[] = "%$busqueda%";         
        }
    }

    // Filtro por piso 
    if ($f_piso !== "") {
        $condiciones[] = "u.piso = ?";
        $params[] = $f_piso;
    }

    // Filtro por pasillo
    if ($f_pasillo !== "") {
        $condiciones[] = "u.pasillo = ?";
        $params[] = $f_pasillo;
    }

    // Si hay condiciones, las unimos con AND y las pegamos al SQL. Utilizamos implode para unir las condiciones
    if (!empty($condiciones)) {
        $sql .= " WHERE " . implode(" AND ", $condiciones);
    }

    // Ordenamos los resultados de la consulta 
    $sql .= " ORDER BY u.piso ASC, u.pasillo ASC, u.columna ASC, u.nivel ASC, u.posicion ASC";
    
    $sql .= " LIMIT 500";

    // Preparamos la ejecucion de la consulta
    $stmt = $conexion->prepare($sql);

    // Ejecutamos la consulta, pasando los parametros sacados
    $stmt->execute($params);
    $resultados = $stmt->fetchAll(PDO::FETCH_ASSOC);

} catch (PDOException $e) {
    // Si hay error, lo guardamos para mostrarlo en el HTML
    $error_msg = $e->getMessage();
}
?>


<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>WMS - Dashboard de Bodega</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="container">
    <h1>Gestión de Inventario - WMS</h1>

    <!-- Guardamos la informacion de busqueda y filtro en un form para pasar la informacion usando el metodo GET -->
    <form action="index.php" class="filter_form" method="GET">
        
        <div>
            <label>Producto / Estado:</label>
            <input type="text" name="busqueda" placeholder="Ej: Chanel o 'vacia'" 
                   value="<?php echo htmlspecialchars($busqueda); ?>">
        </div>

        <!-- Seleccionar el filtro por piso -->
        <div>
            <label>Piso:</label>
            <select name="piso">
                <option value="">Todos</option>
                <option value="1" <?php if($f_piso == '1') echo 'selected'; ?>>Piso 1</option>
                <option value="2" <?php if($f_piso == '2') echo 'selected'; ?>>Piso 2</option>
                <option value="3" <?php if($f_piso == '3') echo 'selected'; ?>>Piso 3</option>
            </select>
        </div>

        <!-- Seleccionar el filtro por pasillo -->
        <div>
            <label>Pasillo:</label>
            <select name="pasillo">
                <option value="">Todos</option>
                <?php foreach(range('A','H') as $letra): ?>
                    <option value="<?php echo $letra; ?>" <?php if($f_pasillo == $letra) echo 'selected'; ?>>
                        Pasillo <?php echo $letra; ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </div>

        <button type="submit"> Aplicar Filtros</button>
        
        <!-- Verificamos si hay alguna busqueda, piso o pasillo seleccionado para limpiar -->
        <?php if($busqueda || $f_piso || $f_pasillo): ?>
            <a href="index.php" class="btn-clear">Limpiar</a>
        <?php endif; ?>
    </form>

    <?php if(isset($error_msg)): ?>
        <div style="color:red; text-align:center; padding:10px;">Error: <?php echo $error_msg; ?></div>
    <?php endif; ?>

    <table>+
        <thead>
            <tr>
                <th>Coordenada</th>
                <th>Artículo en Estantería</th>
                <th>Stock Disponible</th>
            </tr>
        </thead>
        <tbody>
            <?php if (empty($resultados)): ?>
                <tr><td colspan="3">No se encontraron ubicaciones con estos criterios.</td></tr>
            <?php else: ?>
                <?php foreach ($resultados as $fila): ?>
                    <tr>
                        <!-- Utilizar el formato deseado: Ej 1A001N1-01 -->
                        <td>
                            <strong>
                                <?php 
                                    echo $fila['piso'] . $fila['pasillo'] . 
                                         str_pad($fila['columna'], 3, "0", STR_PAD_LEFT) . 
                                         "N" . $fila['nivel'] . "-" . $fila['posicion']; 
                                ?>
                            </strong>
                        </td>
                        
                        <td>
                            <?php if ($fila['producto']): ?>
                                <?php echo htmlspecialchars($fila['producto']); ?>
                            <?php else: ?>
                                <span class="empty-text">-- Ubicación vacia --</span>
                            <?php endif; ?>
                        </td>

                        <td>
                            <?php if ($fila['cantidad'] !== null): ?>
                                <span class="badge <?php echo $fila['cantidad'] < 5 ? 'bg-danger' : 'bg-success'; ?>">
                                    <?php echo $fila['cantidad']; ?> unidades
                                </span>
                            <?php else: ?>
                                0
                            <?php endif; ?>
                        </td>
                    </tr>
                <?php endforeach; ?>
            <?php endif; ?>
        </tbody>
    </table>
</div>

</body>
</html>