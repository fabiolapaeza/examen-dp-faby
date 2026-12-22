<?php 
    // Función de conexión a sql
    function conectaDb() {

        $host = 'localhost\\SQLEXPRESS';
        $dbname = 'InventarioExamen';
        $user = null;
        $pass = null;

        try {
            $pdo = new PDO('sqlsrv:Server='.$host.';Database='.$dbname.';Encrypt=true;TrustServerCertificate=true', $user, $pass);
            $pdo->setAttribute( PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION );
            return $pdo;
        } catch (PDOException $e) {
            header('HTTP/1.0 500 Error interno del servidor');
            file_put_contents('PDOErrors.txt', $e->getMessage(), FILE_APPEND);
            die(json_encode(array('error' => 'Se ha producido un error al intentar conectar al servidor MySQL: '.$e->getMessage())));
        }
    }

    return conectaDb();
?>