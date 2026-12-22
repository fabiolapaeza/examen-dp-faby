<?php   
 include '../config/database/conexion.php';

class Producto {

    private $Id;
    private $Nombre;
    private $Descripcion;
    private $Precio;
    private $Stock;


     public function __construct($id = null, $nombre = null, $descripcion = null, $precio = null, $stock = null) {
        $this->Id = $id;
        $this->Nombre = $nombre;
        $this->Descripcion = $descripcion;
        $this->Precio = $precio;
        $this->Stock = $stock;
    }


    function getData() {
        try {
            // Conexion a la bd
            $db = conectaDB();
            // Obtiene todos los productos
            $STH = $db->query('exec SP_ObtieneProductos');
            $STH->setFetchMode(PDO::FETCH_OBJ);
            return $STH->fetchAll();
            
        } catch (PDOException $err) {
            header('HTTP/1.0 500 Error interno del servidor');
            // Return error message
            die(json_encode(array('error' => 'PDO fel '.$err->getMessage())));
        }
    }

    function addData() {
        try {
            $db = conectaDB();
             $sql = "EXEC dbo.SP_CrearProductos
                @Nombre = :Nombre,
                @Descripcion = :Descripcion,
                @Precio = :Precio,
                @Stock = :Stock";

            $STH = $db->prepare($sql);

            return $STH->execute([
                ':Nombre' => $this->Nombre,
                ':Descripcion' => $this->Descripcion,
                ':Precio' => $this->Precio,
                ':Stock' => $this->Stock
            ]);
        } catch (PDOException $err) {
            header('HTTP/1.0 500 Error interno del servidor');
            // Return error message
            die(json_encode(array('error' => 'PDO fel '.$err->getMessage())));
        }
       
    }

    function updateData() {
        try {
            $db = conectaDB();
             $sql = "EXEC dbo.SP_ModificarProducto
                @Nombre = :Nombre,
                @Descripcion = :Descripcion,
                @Precio = :Precio,
                @Stock = :Stock,
                @Id = :Id";

            $STH = $db->prepare($sql);

            return $STH->execute([
                ':Nombre' => $this->Nombre,
                ':Descripcion' => $this->Descripcion,
                ':Precio' => $this->Precio,
                ':Stock' => $this->Stock,
                ':Id' => $this->Id
            ]);
        } catch (PDOException $err) {
            header('HTTP/1.0 500 Error interno del servidor');
            // Return error message
            die(json_encode(array('error' => 'PDO fel '.$err->getMessage())));
        }
       
    }

    function deleteData() {
        try {
            $db = conectaDB();
            $sql = "EXEC dbo.SP_EliminaProducto @Id = :Id";

            $STH = $db->prepare($sql);

            return $STH->execute([
                ':Id' => $this->Id
            ]);
        } catch (PDOException $err) {
            header('HTTP/1.0 500 Error interno del servidor');
            // Return error message
            die(json_encode(array('error' => 'PDO fel '.$err->getMessage())));
        }
       
    }
}
?>