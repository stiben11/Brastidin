<?php
// models/Categoria.php
class Categoria {
    private $conexion;

    public function __construct($conexion) {
        $this->conexion = $conexion;
    }

    public function listar() {
        $sql = "SELECT * FROM Categoria ORDER BY idCategoria DESC";
        $res = $this->conexion->query($sql);
        return $res ? $res->fetch_all(MYSQLI_ASSOC) : [];
    }

    public function crear($nombre) {
        $stmt = $this->conexion->prepare("INSERT INTO Categoria (nombre) VALUES (?)");
        $stmt->bind_param("s", $nombre);
        return $stmt->execute();
    }

    public function eliminar($id) {
        $stmt = $this->conexion->prepare("DELETE FROM Categoria WHERE idCategoria=?");
        $stmt->bind_param("i", $id);
        return $stmt->execute();
    }
}
