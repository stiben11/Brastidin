<?php


class Estadisticas {
    private $db; 

    
    public function __construct($conexion) {
        $this->db = $conexion;
    }

    //  Contar pedidos activos 
    public function contarPedidosActivos(): int {
        $sql = "SELECT COUNT(*) as total FROM Orden WHERE estado <> 'CERRADO'";
        $res = $this->db->query($sql);
        $row = $res ? $res->fetch_assoc() : null;
        return (int)($row['total'] ?? 0);
    }

    //  mesas ocupadas 
    public function contarMesasOcupadas(): int {
        $sql = "SELECT COUNT(*) as total FROM Mesa WHERE estado = 'OCUPADA'";
        $res = $this->db->query($sql);
        $row = $res ? $res->fetch_assoc() : null;
        return (int)($row['total'] ?? 0);
    }

    //  mesas libres
    public function contarMesasLibres(): int {
        $sql = "SELECT COUNT(*) as total FROM Mesa WHERE estado = 'LIBRE'";
        $res = $this->db->query($sql);
        $row = $res ? $res->fetch_assoc() : null;
        return (int)($row['total'] ?? 0);
    }

    //   ventas del día 
    public function ventasHoy(): float {
        $sql = "SELECT IFNULL(SUM(total),0) as total FROM Factura WHERE DATE(fecha) = CURDATE()";
        $res = $this->db->query($sql);
        $row = $res ? $res->fetch_assoc() : null;
        return (float)($row['total'] ?? 0);
    }

    //  Empleados con sesión abierta 
    public function empleadosActivos(): array {
        $sql = "SELECT e.idEmpleado, e.nombre, r.nombre AS rol
                FROM Sesion s
                JOIN Empleado e ON s.idEmpleado = e.idEmpleado
                JOIN Rol r ON e.idRol = r.idRol
                WHERE s.horaSalida IS NULL";
        $res = $this->db->query($sql);
        $list = [];
        if ($res) {
            while ($row = $res->fetch_assoc()) {
                $list[] = $row;
            }
        }
        return $list;
    }

    // Ventas últimos 7 días 
    public function ventasUltimos7Dias(): array {
        $labels = [];
        $dates = [];
        for ($i = 6; $i >= 0; $i--) {
            $d = date('Y-m-d', strtotime("-$i days"));
            $labels[] = date('d/m', strtotime($d)); 
            $dates[] = $d; 
        }

        //sumas agrupadas por día 
        $sql = "SELECT DATE(fecha) as dia, IFNULL(SUM(total),0) as total
                FROM Factura
                WHERE fecha >= DATE_SUB(CURDATE(), INTERVAL 6 DAY)
                GROUP BY DATE(fecha)";
        $res = $this->db->query($sql);

        $map = [];
        if ($res) {
            while ($r = $res->fetch_assoc()) {
                $map[$r['dia']] = (float)$r['total'];
            }
        }

        // Alinear valores 
        foreach ($dates as $d) {
            $values[] = $map[$d] ?? 0;
        }

        return ['labels' => $labels, 'values' => $values];
    }

    // Contar órdenes por estado 
    public function pedidosPorEstado(): array {
        $estados = [
            'PENDIENTE' => 0,
            'EN_PREPARACION' => 0,
            'LISTO' => 0,
            'ENTREGADO' => 0,
            'CERRADO' => 0
        ];

        $sql = "SELECT estado, COUNT(*) as total FROM Orden GROUP BY estado";
        $res = $this->db->query($sql);
        if ($res) {
            while ($r = $res->fetch_assoc()) {
                // Asignamos el conteo al estado correspondiente
                $estados[$r['estado']] = (int)$r['total'];
            }
        }
        return $estados;
    }

    // Pedidos recientes 
    public function pedidosRecientes(int $limit = 10): array {
        $limit = (int)$limit;
        $sql = "SELECT o.idOrden, m.numeroMesa, e.nombre AS mesero,
                    (SELECT COUNT(*) FROM DetalleOrden d WHERE d.idOrden = o.idOrden) AS items,
                    (SELECT f.total FROM Factura f WHERE f.idOrden = o.idOrden LIMIT 1) AS total,
                    o.estado, o.fecha
                FROM Orden o
                LEFT JOIN Mesa m ON o.idMesa = m.idMesa
                LEFT JOIN Empleado e ON o.idMesero = e.idEmpleado
                ORDER BY o.fecha DESC
                LIMIT $limit";
        $res = $this->db->query($sql);
        $list = [];
        if ($res) {
            while ($r = $res->fetch_assoc()) {
                $list[] = $r;
            }
        }
        return $list;
    }
}
?>
