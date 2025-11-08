<?php

namespace App\controllers;

use App\config\responseHTTP;
use App\models\solicitudesModel;
use App\db\connectionDB;

class solicitudesController {
    
    private $method;
    private $data;
    
    public function __construct($method, $data) {
        $this->method = $method;
        $this->data = $data;
    }
    
    public function solicitarAcceso() {
        if ($this->method !== 'post') {
            echo json_encode(responseHTTP::status405());
            return;
        }
        
        if (empty($this->data['user_id']) || empty($this->data['area'])) {
            echo json_encode(responseHTTP::status400('Datos incompletos'));
            return;
        }
        
        $result = solicitudesModel::crearSolicitud(
            $this->data['user_id'],
            $this->data['area']
        );

        if ($result['success']) {
            // Devolver el id de la solicitud para polling en frontend
            echo json_encode(responseHTTP::status200($result['message'], ['id_solicitud' => $result['id_solicitud']]));
        } else {
            echo json_encode(responseHTTP::status400($result['message']));
        }
    }
    
    public function obtenerSolicitudesPendientes() {
        if ($this->method !== 'get') {
            echo json_encode(responseHTTP::status405());
            return;
        }
        
        $solicitudes = solicitudesModel::obtenerSolicitudesPendientes();
        echo json_encode(responseHTTP::status200('Solicitudes recuperadas', ['solicitudes' => $solicitudes]));
    }
    
    public function procesarSolicitud() {
        if ($this->method !== 'post') {
            echo json_encode(responseHTTP::status405());
            return;
        }
        
        if (empty($this->data['solicitud_id']) || empty($this->data['estado']) || empty($this->data['procesado_por'])) {
            echo json_encode(responseHTTP::status400('Datos incompletos'));
            return;
        }
        
        $result = solicitudesModel::procesarSolicitud(
            $this->data['solicitud_id'],
            $this->data['estado'],
            $this->data['procesado_por']
        );
        
        if ($result['success']) {
            echo json_encode(responseHTTP::status200($result['message']));
        } else {
            echo json_encode(responseHTTP::status400($result['message']));
        }
    }

    public function estadoSolicitud() {
        if ($this->method !== 'get') {
            echo json_encode(responseHTTP::status405());
            return;
        }

        $id = $_GET['id'] ?? null;
        if (empty($id)) {
            echo json_encode(responseHTTP::status400('ID de solicitud requerido'));
            return;
        }

        $result = solicitudesModel::obtenerEstadoSolicitud($id);
        if ($result['success']) {
            echo json_encode(responseHTTP::status200('Estado recuperado', ['solicitud' => $result['data']]));
        } else {
            echo json_encode(responseHTTP::status400($result['message']));
        }
    }
}