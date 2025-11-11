<?php

class Mesa {
    private $conexion;

    public function __construct($conexion) {
        $this->conexion = $conexion;
    }


    // LISTAR mesas

    public function listar() {
        $sql = "SELECT * FROM Mesa ORDER BY numeroMesa ASC";
        $res = $this->conexion->query($sql);
        return $res ? $res->fetch_all(MYSQLI_ASSOC) : [];
    }


    // VERIFICAR

    public function existeNumero($numeroMesa) {
        $stmt = $this->conexion->prepare("SELECT idMesa FROM Mesa WHERE numeroMesa=? LIMIT 1");
        $stmt->bind_param("i", $numeroMesa);
        $stmt->execute();
        $res = $stmt->get_result();
        $existe = $res->num_rows > 0;
        $stmt->close();
        return $existe;
    }


    // CREAR  mesa

    public function crear($numeroMesa) {
        // Validar si ya existe
        if ($this->existeNumero($numeroMesa)) {
            return false; 
        }


        $stmt = $this->conexion->prepare("INSERT INTO Mesa (numeroMesa, estado) VALUES (?, 'LIBRE')");
        $stmt->bind_param("i", $numeroMesa);
        $ok = $stmt->execute();
        $stmt->close();
        return $ok;
    }


    // ELIMINAR mesa

    public function eliminar($id) {
        $stmt = $this->conexion->prepare("DELETE FROM Mesa WHERE idMesa=?");
        $stmt->bind_param("i", $id);
        $ok = $stmt->execute();
        $stmt->close();
        return $ok;
    }
}
