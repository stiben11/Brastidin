<?php

class Mesero {
    private $conexion;

    public function __construct($conexion) {
        $this->conexion = $conexion;
    }

    //  mesas libres
    public function listarMesasLibres() {
        $sql = "SELECT * FROM Mesa WHERE estado='LIBRE' ORDER BY numeroMesa ASC";
        $res = $this->conexion->query($sql);
        return $res ? $res->fetch_all(MYSQLI_ASSOC) : [];
    }

    // Crear orden
    public function crearOrden($idMesa, $idMesero) {
        $stmt = $this->conexion->prepare(
            "INSERT INTO Orden (idMesa, idMesero, estado) VALUES (?, ?, 'PENDIENTE')"
        );
        $stmt->bind_param("ii", $idMesa, $idMesero);
        $stmt->execute();
        $idOrden = $this->conexion->insert_id;

        // Mesa  OCUPADA
        $stmt = $this->conexion->prepare("UPDATE Mesa SET estado='OCUPADA' WHERE idMesa=?");
        $stmt->bind_param("i", $idMesa);
        $stmt->execute();

        return $idOrden;
    }

    // Listar platos con su categoría
    public function listarPlatos() {
        $sql = "SELECT p.*, c.nombre AS categoria 
                FROM Plato p 
                INNER JOIN Categoria c ON p.idCategoria=c.idCategoria
                ORDER BY c.nombre, p.nombre";
        $res = $this->conexion->query($sql);
        return $res ? $res->fetch_all(MYSQLI_ASSOC) : [];
    }

    // Agregar detalle 
    public function agregarDetalle($idOrden, $idPlato, $cantidad) {
        $stmt = $this->conexion->prepare(
            "INSERT INTO DetalleOrden (idOrden, idPlato, cantidad, estado) VALUES (?, ?, ?, 'PENDIENTE')"
        );
        $stmt->bind_param("iii", $idOrden, $idPlato, $cantidad);
        return $stmt->execute();
    }

    // Buscar info de una orden
    public function buscarOrden($idOrden) {
        $stmt = $this->conexion->prepare("SELECT * FROM Orden WHERE idOrden=?");
        $stmt->bind_param("i", $idOrden);
        $stmt->execute();
        $res = $stmt->get_result();
        return $res ? $res->fetch_assoc() : null;
    }

    // Listar órdenes de un mesero
    public function listarOrdenesMesero($idMesero) {
        $sql = "SELECT o.*, m.numeroMesa
                FROM Orden o
                INNER JOIN Mesa m ON o.idMesa = m.idMesa
                WHERE o.idMesero=?
                ORDER BY o.fecha DESC";
        $stmt = $this->conexion->prepare($sql);
        $stmt->bind_param("i", $idMesero);
        $stmt->execute();
        $res = $stmt->get_result();
        return $res ? $res->fetch_all(MYSQLI_ASSOC) : [];
    }

    // Listar detalles de una orden
    public function listarDetalles($idOrden) {
        $sql = "SELECT d.*, p.nombre AS plato, p.precio
                FROM DetalleOrden d
                INNER JOIN Plato p ON d.idPlato = p.idPlato
                WHERE d.idOrden=?";
        $stmt = $this->conexion->prepare($sql);
        $stmt->bind_param("i", $idOrden);
        $stmt->execute();
        $res = $stmt->get_result();
        return $res ? $res->fetch_all(MYSQLI_ASSOC) : [];
    }

    // Entregar orden 
    public function entregarOrden($idOrden) {
        $stmt = $this->conexion->prepare(
            "UPDATE Orden SET estado='ENTREGADO' WHERE idOrden=? AND estado='LISTO'"
        );
        $stmt->bind_param("i", $idOrden);
        $stmt->execute();

    
    
    }

    //   orden está vacía
    public function esOrdenVacia($idOrden) {
        $stmt = $this->conexion->prepare("SELECT COUNT(*) AS total FROM DetalleOrden WHERE idOrden=?");
        $stmt->bind_param("i", $idOrden);
        $stmt->execute();
        $res = $stmt->get_result()->fetch_assoc();
        return $res['total'] == 0;
    }

    //  Cancelar orden vacía
    public function cancelarOrden($idOrden) {
        $stmt = $this->conexion->prepare(
            "UPDATE Mesa SET estado='LIBRE' WHERE idMesa=(SELECT idMesa FROM Orden WHERE idOrden=?)"
        );
        $stmt->bind_param("i", $idOrden);
        $stmt->execute();

        $stmt = $this->conexion->prepare("DELETE FROM Orden WHERE idOrden=?");
        $stmt->bind_param("i", $idOrden);
        return $stmt->execute();
    }
}
