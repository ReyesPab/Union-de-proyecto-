<?php

namespace App\models;

use App\config\responseHTTP;
use App\db\connectionDB;
use PDO;
use App\models\inventarioModel;

class ventasModel {
    
    public static function procesarVenta($userId, $items, $total) {
        try {
            $con = connectionDB::getConnection();
            $con->beginTransaction();

            // Insertar venta
            $sql = "INSERT INTO TBL_VENTAS (ID_USUARIO, TOTAL, FECHA_VENTA, CREADO_POR) VALUES (:id_usuario, :total, NOW(), :creado_por)";
            $query = $con->prepare($sql);
            $query->execute([
                'id_usuario' => $userId,
                'total' => $total,
                'creado_por' => $userId
            ]);
            $idVenta = $con->lastInsertId();

            // Insertar detalle y ajustar inventario
            foreach ($items as $item) {
                $sqlDet = "INSERT INTO TBL_VENTAS_DETALLE (ID_VENTA, ID_PRODUCTO, CANTIDAD, PRECIO_UNITARIO, SUBTOTAL) VALUES (:id_venta, :id_producto, :cantidad, :precio_unitario, :subtotal)";
                $qdet = $con->prepare($sqlDet);
                $subtotal = $item['cantidad'] * $item['precio_unitario'];
                $qdet->execute([
                    'id_venta' => $idVenta,
                    'id_producto' => $item['id_producto'],
                    'cantidad' => $item['cantidad'],
                    'precio_unitario' => $item['precio_unitario'],
                    'subtotal' => $subtotal
                ]);

                // Ajustar inventario (SALIDA)
                $ajuste = [
                    'id_producto' => $item['id_producto'],
                    'cantidad' => $item['cantidad'],
                    'tipo_movimiento' => 'SALIDA',
                    'descripcion' => 'Venta ID: ' . $idVenta,
                    'id_usuario' => $userId,
                    'actualizado_por' => $userId
                ];

                $ajustResult = inventarioModel::ajustarInventarioProducto($ajuste);
                if (!$ajustResult['success']) {
                    $con->rollBack();
                    return ['success' => false, 'message' => 'Error al ajustar inventario: ' . $ajustResult['message']];
                }
            }

            $con->commit();
            return ['success' => true, 'message' => 'Venta registrada correctamente', 'id_venta' => $idVenta];

        } catch (\PDOException $e) {
            if ($con && $con->inTransaction()) $con->rollBack();
            error_log("ventasModel::procesarVenta -> " . $e->getMessage());
            return ['success' => false, 'message' => 'Error en el servidor: ' . $e->getMessage()];
        }
    }
}
