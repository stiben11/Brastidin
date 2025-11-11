<?php
class Chef {
    private $conexion;

    public function __construct($conexion) {
        $this->conexion = $conexion;
    }

    /**
     * Listar órdenes en estado PENDIENTE o EN_PREPARACION con sus detalles
     */
    public function listarOrdenesCocina() {
        $sql = "SELECT o.idOrden, o.estado, m.numeroMesa, e.nombre AS mesero
                FROM Orden o
                INNER JOIN Mesa m ON o.idMesa = m.idMesa
                INNER JOIN Empleado e ON o.idMesero = e.idEmpleado
                WHERE o.estado IN ('PENDIENTE', 'EN_PREPARACION')
                ORDER BY o.fecha ASC";
        $res = $this->conexion->query($sql);
        $ordenes = [];

        if ($res) {
            while ($row = $res->fetch_assoc()) {
                // Cargar los detalles de la orden
                $detalles = $this->listarDetallesOrden($row['idOrden']);
                $row['detalles'] = $detalles;
                $ordenes[] = $row;
            }
        }
        return $ordenes;
    }

    /**
     * Listar detalles de una orden
     */
    private function listarDetallesOrden($idOrden) {
        $sql = "SELECT d.idDetalle, d.cantidad, d.estado, p.nombre AS plato
                FROM DetalleOrden d
                INNER JOIN Plato p ON d.idPlato = p.idPlato
                WHERE d.idOrden = ?";
        $stmt = $this->conexion->prepare($sql);
        $stmt->bind_param("i", $idOrden);
        $stmt->execute();
        $res = $stmt->get_result();
        return $res ? $res->fetch_all(MYSQLI_ASSOC) : [];
    }

    /**
     * Actualizar estado de un detalle de orden
     */
    public function actualizarEstadocDetalle($idDetalle, $nuevoEstado) {
        $this->conexion->begin_transaction();
        try {
            // 1️⃣ Cambiar estado del detalle
            $stmt = $this->conexion->prepare("UPDATE DetalleOrden SET estado=? WHERE idDetalle=?");
            $stmt->bind_param("si", $nuevoEstado, $idDetalle);
            $stmt->execute();

            // 2️⃣ Revisar si todos los detalles de la orden están LISTO
            $sqlOrden = "SELECT idOrden FROM DetalleOrden WHERE idDetalle=?";
            $stmtOrden = $this->conexion->prepare($sqlOrden);
            $stmtOrden->bind_param("i", $idDetalle);
            $stmtOrden->execute();
            $idOrden = $stmtOrden->get_result()->fetch_assoc()['idOrden'];

            $sqlCheck = "SELECT COUNT(*) AS pendientes 
                         FROM DetalleOrden 
                         WHERE idOrden=? AND estado!='LISTO'";
            $stmtCheck = $this->conexion->prepare($sqlCheck);
            $stmtCheck->bind_param("i", $idOrden);
            $stmtCheck->execute();
            $pendientes = $stmtCheck->get_result()->fetch_assoc()['pendientes'];

            if ($pendientes == 0) {
                // Todos listos → actualizar la orden a LISTO
                $stmtUpdate = $this->conexion->prepare("UPDATE Orden SET estado='LISTO' WHERE idOrden=?");
                $stmtUpdate->bind_param("i", $idOrden);
                $stmtUpdate->execute();
            } else {
                // Si no, la orden se queda en EN_PREPARACION
                $stmtUpdate = $this->conexion->prepare("UPDATE Orden SET estado='EN_PREPARACION' WHERE idOrden=?");
                $stmtUpdate->bind_param("i", $idOrden);
                $stmtUpdate->execute();
            }

            $this->conexion->commit();
            return true;
        } catch (Exception $e) {
            $this->conexion->rollback();
            return false;
        }
    }
}
