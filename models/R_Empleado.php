<?php

class R_Empleado {
    private $db;

    public function __construct($conexion) {
        $this->db = $conexion;
    }

    // Crear
    public function crear(string $nombre, string $usuario, string $contrasena, int $rol, int $estado = 1): bool {
        $hash = password_hash($contrasena, PASSWORD_DEFAULT);
        $sql = "INSERT INTO Empleado (nombre, usuario, contrasena, idRol, estado) VALUES (?,?,?,?,?)";
        $stmt = $this->db->prepare($sql);
        $stmt->bind_param("sssii", $nombre, $usuario, $hash, $rol, $estado);
        $ok = $stmt->execute();
        $stmt->close();
        return $ok;
    }

    // Listar
    public function listar(): array {
        $sql = "SELECT e.idEmpleado, e.nombre, e.usuario, e.estado, e.idRol, r.nombre AS rol
                FROM Empleado e
                JOIN Rol r ON e.idRol = r.idRol
                ORDER BY e.idEmpleado DESC";
        $res = $this->db->query($sql);
        $list = [];
        if ($res) {
            while ($row = $res->fetch_assoc()) {
                $list[] = $row;
            }
        }
        return $list;
    }

    // Buscar
    public function buscar(int $id): ?array {
        $sql = "SELECT * FROM Empleado WHERE idEmpleado = ?";
        $stmt = $this->db->prepare($sql);
        $stmt->bind_param("i", $id);
        $stmt->execute();
        $res = $stmt->get_result();
        $empleado = $res->fetch_assoc();
        $stmt->close();
        return $empleado ?: null;
    }

    // Actualizar
    public function actualizar(int $id, string $nombre, string $usuario, int $rol, int $estado): bool {
        $sql = "UPDATE Empleado SET nombre=?, usuario=?, idRol=?, estado=? WHERE idEmpleado=?";
        $stmt = $this->db->prepare($sql);
        $stmt->bind_param("ssiii", $nombre, $usuario, $rol, $estado, $id);
        $ok = $stmt->execute();
        $stmt->close();
        return $ok;
    }

    // Eliminar
    public function eliminar(int $id): bool {
        $sql = "DELETE FROM Empleado WHERE idEmpleado=?";
        $stmt = $this->db->prepare($sql);
        $stmt->bind_param("i", $id);
        $ok = $stmt->execute();
        $stmt->close();
        return $ok;
    }
}
?>
