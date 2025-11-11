<?php
// Modelo de Caja
class Caja {
    private $conexion;

    public function __construct($conexion) {
        $this->conexion = $conexion;
    }

    /**
     * Listar todas las órdenes en estado ENTREGADO (listas para cobrar)
     */
    public function listarOrdenesPendientes() {
        $sql = "SELECT o.idOrden, m.numeroMesa, e.nombre AS mesero, o.fecha, o.estado,
                       IFNULL(SUM(d.cantidad * p.precio), 0) AS total
                FROM Orden o
                INNER JOIN Mesa m ON o.idMesa = m.idMesa
                INNER JOIN Empleado e ON o.idMesero = e.idEmpleado
                LEFT JOIN DetalleOrden d ON o.idOrden = d.idOrden
                LEFT JOIN Plato p ON d.idPlato = p.idPlato
                WHERE o.estado = 'ENTREGADO'
                GROUP BY o.idOrden, m.numeroMesa, e.nombre, o.fecha, o.estado
                ORDER BY o.fecha ASC";
        $res = $this->conexion->query($sql);
        return $res ? $res->fetch_all(MYSQLI_ASSOC) : [];
    }

    /**
     * Registrar un pago: crea factura, inserta pago y cierra la orden
     */
    public function registrarPago($idOrden, $metodo) {
        $this->conexion->begin_transaction();
        try {
            // 1️⃣ Verificar si ya existe factura para esa orden
            $check = $this->conexion->prepare("SELECT idFactura FROM Factura WHERE idOrden=?");
            $check->bind_param("i", $idOrden);
            $check->execute();
            if ($check->get_result()->num_rows > 0) {
                return false; // Ya existe factura → no permitir doble pago
            }

            // 2️⃣ Calcular total de la orden
            $sqlTotal = "SELECT IFNULL(SUM(d.cantidad * p.precio),0) AS total
                         FROM DetalleOrden d
                         INNER JOIN Plato p ON d.idPlato = p.idPlato
                         WHERE d.idOrden = ?";
            $stmt = $this->conexion->prepare($sqlTotal);
            $stmt->bind_param("i", $idOrden);
            $stmt->execute();
            $total = $stmt->get_result()->fetch_assoc()['total'];

            // 3️⃣ Crear factura
            $stmtFactura = $this->conexion->prepare("INSERT INTO Factura (idOrden, total) VALUES (?, ?)");
            $stmtFactura->bind_param("id", $idOrden, $total);
            $stmtFactura->execute();
            $idFactura = $stmtFactura->insert_id;

            // 4️⃣ Registrar pago
            $stmtPago = $this->conexion->prepare("INSERT INTO Pago (idFactura, metodo, monto) VALUES (?, ?, ?)");
            $stmtPago->bind_param("isd", $idFactura, $metodo, $total);
            $stmtPago->execute();

            // 5️⃣ Cambiar estado de la orden a CERRADO
            $stmtOrden = $this->conexion->prepare("UPDATE Orden SET estado='CERRADO' WHERE idOrden=?");
            $stmtOrden->bind_param("i", $idOrden);
            $stmtOrden->execute();

            // 6️⃣ Liberar mesa automáticamente
            $stmtMesa = $this->conexion->prepare("UPDATE Mesa SET estado='LIBRE' 
                                                 WHERE idMesa=(SELECT idMesa FROM Orden WHERE idOrden=?)");
            $stmtMesa->bind_param("i", $idOrden);
            $stmtMesa->execute();

            $this->conexion->commit();
            return true;

        } catch (Exception $e) {
            $this->conexion->rollback();
            return false;
        }
    }
}
