<?php

require_once '../models/Producto.php';

$producto = new Producto();

if ($_SERVER['REQUEST_METHOD'] === 'GET') {

    try {
        $productos = $producto->getData();

        header('Content-Type: application/json; charset=utf-8');

        echo json_encode($productos);

    } catch (PDOException $e) {

        http_response_code(500);

        echo json_encode([
            'error' => $e->getMessage()
        ]);
    }
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    try {
        $producto = json_decode($_POST['data']);

        $nProducto = new Producto(
                null,
                $producto[0],
                $producto[1],
                $producto[2],
                $producto[3]
            );
        $productos = $nProducto->addData();

        header('Content-Type: application/json; charset=utf-8');

        echo json_encode($productos);

    } catch (PDOException $e) {

        http_response_code(500);

        echo json_encode([
            'error' => $e->getMessage()
        ]);
    }
}

if ($_SERVER['REQUEST_METHOD'] === 'PUT') {

    try {
        $data = file_get_contents('php://input');
        parse_str($data, $params);
        $producto = json_decode($params['data'], true);
        $nProducto = new Producto(
                $producto[4],
                $producto[0],
                $producto[1],
                $producto[2],
                $producto[3]
            );
        $productos = $nProducto->updateData();

        header('Content-Type: application/json; charset=utf-8');

        echo json_encode($producto);

    } catch (PDOException $e) {

        http_response_code(500);

        echo json_encode([
            'error' => $e->getMessage()
        ]);
    }
}


if ($_SERVER['REQUEST_METHOD'] === 'DELETE') {

    try {
        $data = file_get_contents('php://input');
        parse_str($data, $params);
        $id = $params['id'];
        $nProducto = new Producto(
                $id
            );
        $productos = $nProducto->deleteData();

        header('Content-Type: application/json; charset=utf-8');

        echo json_encode($producto);

    } catch (PDOException $e) {

        http_response_code(500);

        echo json_encode([
            'error' => $e->getMessage()
        ]);
    }
}