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