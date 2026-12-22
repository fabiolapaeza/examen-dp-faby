<!-- <!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>PHP</title>
    
</head>
<body>
    <h1>Gestión de productos</h1>
</body>
</html> -->

<?php 
    // Función de conexión a sql
    function conectaDb() {

        $host = 'localhost/SQLEXPRESS';
        $dbname = 'InventarioExamen';
        $user = 'fabiola';
        $pass = '';

        try {
            $pdo = new PDO('sqlrsv:server='.$host.';database='.$dbname, $user, $pass);
            $pdo->setAttribute( PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION );
            return $pdo;
        } catch (PDOException $e) {
            header('HTTP/1.0 500 Error interno del servidor');
            file_put_contents('PDOErrors.txt', $e->getMessage(), FILE_APPEND);
            die(json_encode(array('error' => 'Se ha producido un error al intentar conectar al servidor SQL: '.$e->getMessage())));
        }
    }


    function getData() {
        try {
            // Conexion a la bd
            $db = conectaDB();
            // Obtiene todos los empleados
            $STH = $db->query('CALL SP_ObtieneProductos();');
            $STH->setFetchMode(PDO::FETCH_OBJ);
            var_dump($STH);
            echo(json_encode($STH->fetchAll()));
            $STH = null;
        } catch (PDOException $err) {
            header('HTTP/1.0 500 Error interno del servidor');
            // Return error message
            die(json_encode(array('error' => 'PDO fel '.$err->getMessage())));
        }
    }

    getData()
?>
