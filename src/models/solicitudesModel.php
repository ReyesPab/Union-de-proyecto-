<?php

namespace App\models;

use App\config\responseHTTP;
use App\db\connectionDB;
use PDO;

class solicitudesModel {
    
    public static function crearSolicitud($userId, $area) {
        try {
            $con = connectionDB::getConnection();
            
            $sql = "INSERT INTO TBL_SOLICITUDES_ACCESO (
                        ID_USUARIO,
                        AREA_SOLICITADA,
                        ESTADO_SOLICITUD,
                        FECHA_SOLICITUD,
                        CREADO_POR
                    ) VALUES (
                        :id_usuario,
                        :area,
                        'PENDIENTE',
                        NOW(),
                        :creado_por
                    )";
            
            $query = $con->prepare($sql);
            $result = $query->execute([
                'id_usuario' => $userId,
                'area' => $area,
                'creado_por' => $userId
            ]);

            if ($result) {
                $id = $con->lastInsertId();
                return [
                    'success' => true,
                    'message' => 'Solicitud creada correctamente',
                    'id_solicitud' => $id
                ];
            } else {
                return [
                    'success' => false,
                    'message' => 'Error al crear la solicitud'
                ];
            }
            
        } catch (\PDOException $e) {
            error_log("solicitudesModel::crearSolicitud -> " . $e->getMessage());
            return [
                'success' => false,
                'message' => 'Error en el servidor'
            ];
        }
    }
    
    public static function obtenerSolicitudesPendientes() {
        try {
            $con = connectionDB::getConnection();
            
            $sql = "SELECT 
                        S.*,
                        U.NOMBRE_USUARIO,
                        U.CORREO_ELECTRONICO,
                        U.USUARIO
                    FROM TBL_SOLICITUDES_ACCESO S
                    INNER JOIN TBL_MS_USUARIOS U ON S.ID_USUARIO = U.ID_USUARIO
                    WHERE S.ESTADO_SOLICITUD = 'PENDIENTE'
                    ORDER BY S.FECHA_SOLICITUD DESC";
            
            $query = $con->query($sql);
            return $query->fetchAll(PDO::FETCH_ASSOC);
            
        } catch (\PDOException $e) {
            error_log("solicitudesModel::obtenerSolicitudesPendientes -> " . $e->getMessage());
            return [];
        }
    }
    
    public static function procesarSolicitud($solicitudId, $estado, $procesadoPor) {
        try {
            $con = connectionDB::getConnection();
            
            $sql = "UPDATE TBL_SOLICITUDES_ACCESO 
                    SET ESTADO_SOLICITUD = :estado,
                        FECHA_PROCESAMIENTO = NOW(),
                        PROCESADO_POR = :procesado_por
                    WHERE ID_SOLICITUD = :id_solicitud";
            
            $query = $con->prepare($sql);
            $result = $query->execute([
                'estado' => $estado,
                'procesado_por' => $procesadoPor,
                'id_solicitud' => $solicitudId
            ]);
            
            if ($result) {
                return [
                    'success' => true,
                    'message' => 'Solicitud procesada correctamente'
                ];
            } else {
                return [
                    'success' => false,
                    'message' => 'Error al procesar la solicitud'
                ];
            }
            
        } catch (\PDOException $e) {
            error_log("solicitudesModel::procesarSolicitud -> " . $e->getMessage());
            return [
                'success' => false,
                'message' => 'Error en el servidor'
            ];
        }
    }

    public static function obtenerEstadoSolicitud($idSolicitud) {
        try {
            $con = connectionDB::getConnection();
            $sql = "SELECT ID_SOLICITUD, ID_USUARIO, AREA_SOLICITADA, ESTADO_SOLICITUD FROM TBL_SOLICITUDES_ACCESO WHERE ID_SOLICITUD = :id";
            $query = $con->prepare($sql);
            $query->execute(['id' => $idSolicitud]);
            $row = $query->fetch(PDO::FETCH_ASSOC);
            if ($row) {
                return [
                    'success' => true,
                    'data' => $row
                ];
            }
            return [
                'success' => false,
                'message' => 'Solicitud no encontrada'
            ];
        } catch (\PDOException $e) {
            error_log("solicitudesModel::obtenerEstadoSolicitud -> " . $e->getMessage());
            return [
                'success' => false,
                'message' => 'Error en el servidor'
            ];
        }
    }
}