<?php

class Empleado {
    private $db; 

    public function __construct($conexion) {
        $this->db = $conexion;
    }

    // Buscar un empleado  
    public function obtenerPorUsuario(string $usuario): ?array {
        $sql = "SELECT idEmpleado, nombre, usuario, contrasena, idRol
                FROM Empleado
                WHERE usuario = ? LIMIT 1";
        $stmt = $this->db->prepare($sql);
        if (!$stmt) return null;

        $stmt->bind_param("s", $usuario);
        $stmt->execute();
        $res  = $stmt->get_result();
        $fila = $res->fetch_assoc();
        $stmt->close();
        return $fila ?: null;
    }

    // Verificar contraseña
    public function verificarCredenciales(string $usuario, string $password) {
        $fila = $this->obtenerPorUsuario($usuario);
        if (!$fila) return false;

        //  (password_hash).
        if (password_verify($password, $fila['contrasena'])) {
            return $fila;
        }
        return false;
    }

    // Crea un registro de entrada 
    public function crearSesionActiva(int $idEmpleado) {
        $sql = "INSERT INTO Sesion (idEmpleado, horaEntrada) VALUES (?, NOW())";
        $stmt = $this->db->prepare($sql);
        if (!$stmt) return false;
        $stmt->bind_param("i", $idEmpleado);
        $ok = $stmt->execute();
        if (!$ok) {
            $stmt->close();
            return false;
        }
        $idSesion = $this->db->insert_id;
        $stmt->close();
        return $idSesion;
    }

    // Actualiza la sesión para cerrarla.
    public function cerrarSesionActiva(int $idEmpleado) {
        $sql = "UPDATE Sesion 
                SET horaSalida = NOW() 
                WHERE idEmpleado = ? AND horaSalida IS NULL";
        $stmt = $this->db->prepare($sql);
        if (!$stmt) return false;
        $stmt->bind_param("i", $idEmpleado);
        $ok = $stmt->execute();
        $stmt->close();
        return $ok;
    }
}
?>
