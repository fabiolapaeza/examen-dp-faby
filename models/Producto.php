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
            $employee = json_decode($_POST['data']);
            $data = new Producto($employee[0], $employee[1], $employee[2], $employee[3], $employee[4]);
            $STH = $db->prepare("exec SP_CrearProductos(:name, :address, :age, :gender, :salary);");
            echo $STH->execute((array)$data);
            $STH = null;
        } catch (PDOException $err) {
            header('HTTP/1.0 500 Error interno del servidor');
            // Return error message
            die(json_encode(array('error' => 'PDO fel '.$err->getMessage())));
        }
       
    }

    

}
?>