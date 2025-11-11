<?php

class Menu {
    private $conexion;


    public function __construct($conexion) {
        $this->conexion = $conexion;
    }


    // Listar todos los platillos con su categoría

    public function listar() {
        $sql = "SELECT p.idPlato, p.nombre, p.precio, p.idCategoria, c.nombre AS categoria
                FROM Plato p
                INNER JOIN Categoria c ON p.idCategoria = c.idCategoria
                ORDER BY p.idPlato DESC";
        $res = $this->conexion->query($sql);
        return $res ? $res->fetch_all(MYSQLI_ASSOC) : [];
    }


    // Crear un platillo

    public function crear($nombre, $precio, $idCategoria) {
        $stmt = $this->conexion->prepare(
            "INSERT INTO Plato (nombre, precio, idCategoria) VALUES (?, ?, ?)"
        );
        $stmt->bind_param("sdi", $nombre, $precio, $idCategoria);
        return $stmt->execute();
    }


    // Buscar un platillo por su ID

    public function buscar($id) {
        $stmt = $this->conexion->prepare("SELECT * FROM Plato WHERE idPlato = ?");
        $stmt->bind_param("i", $id);
        $stmt->execute();
        return $stmt->get_result()->fetch_assoc();
    }


    // Actualizar un platillo

    public function actualizar($id, $nombre, $precio, $idCategoria) {
        $stmt = $this->conexion->prepare(
            "UPDATE Plato SET nombre=?, precio=?, idCategoria=? WHERE idPlato=?"
        );
        $stmt->bind_param("sdii", $nombre, $precio, $idCategoria, $id);
        return $stmt->execute();
    }


    // Eliminar un platillo

    public function eliminar($id) {
        $stmt = $this->conexion->prepare("DELETE FROM Plato WHERE idPlato=?");
        $stmt->bind_param("i", $id);
        return $stmt->execute();
    }
}
