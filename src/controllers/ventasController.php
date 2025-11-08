<?php

namespace App\controllers;

use App\config\responseHTTP;
use App\models\ventasModel;
use App\models\inventarioModel;

class ventasController {
    private $method;
    private $data;

    public function __construct($method, $data) {
        $this->method = $method;
        $this->data = $data;
    }

    public function procesarVenta() {
        if ($this->method !== 'post') {
            echo json_encode(responseHTTP::status405());
            return;
        }

        if (empty($this->data['user_id']) || empty($this->data['items']) || !is_array($this->data['items'])) {
            echo json_encode(responseHTTP::status400('Datos incompletos para procesar la venta'));
            return;
        }

        $total = $this->data['total'] ?? 0;
        $result = ventasModel::procesarVenta($this->data['user_id'], $this->data['items'], $total);

        if ($result['success']) {
            echo json_encode(responseHTTP::status200($result['message'], ['id_venta' => $result['id_venta']]));
        } else {
            echo json_encode(responseHTTP::status400($result['message']));
        }
    }

    public function listarProductos() {
        if ($this->method !== 'get') {
            echo json_encode(responseHTTP::status405());
            return;
        }

        $productos = inventarioModel::obtenerInventarioProductos();
        if ($productos['success']) {
            echo json_encode(responseHTTP::status200('Productos obtenidos', ['productos' => $productos['data']]));
        } else {
            echo json_encode(responseHTTP::status400('Error al obtener productos'));
        }
    }
}
