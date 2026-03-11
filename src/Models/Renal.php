<?php

namespace SaludAsic\Models;

class Renal extends Model
{
    protected $tabla = 'censo_renal';

    public function peritonealTodosRangoFechas($inicio = null, $fin = null)
    {
        $sql = "SELECT * FROM peritoneal_hemodialisis WHERE 1=1";
        $params = [];
        $types = '';

        if ($inicio) {
            $sql .= " AND fecha >= ?";
            $params[] = $inicio;
            $types .= 's';
        }

        if ($fin) {
            $sql .= " AND fecha <= ?";
            $params[] = $fin;
            $types .= 's';
        }

        $sql .= " ORDER BY fecha DESC";

        if ($params) {
            $stmt = $this->conn->prepare($sql);
            $stmt->bind_param($types, ...$params);
            $stmt->execute();
            return $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
        } else {
            $resultado = $this->conn->query($sql);
            return $resultado->fetch_all(MYSQLI_ASSOC);
        }
    }

    /**
 * Obtiene todos los registros del censo renal junto con los datos del paciente
 */
public function todos()
{
    $sql = "SELECT 
                r.id,
                p.cedula,
                p.nombre,
                p.apellido,
                p.fecha_nacimiento,
                TIMESTAMPDIFF(YEAR, p.fecha_nacimiento, CURDATE()) AS edad,
                p.sexo,
                p.direccion,
                r.tipo_dialisis,
                r.etiologia,
                r.fecha_ingreso,
                r.fecha_egreso,
                r.causa_egreso
            FROM censo_renal AS r
            INNER JOIN censo_paciente AS p
                ON p.id = r.id_censo_paciente
            ORDER BY r.id DESC";

    $resultado = $this->conn->query($sql);
    return $resultado->fetch_all(MYSQLI_ASSOC);
}


    
    public function numPacientesTodosRangoFechas($inicio = null, $fin = null)
    {
        $sql = "SELECT * FROM num_pacientes_censo WHERE 1=1";
        $params = [];
        $types = '';

        if ($inicio) {
            $sql .= " AND fecha >= ?";
            $params[] = $inicio;
            $types .= 's';
        }

        if ($fin) {
            $sql .= " AND fecha <= ?";
            $params[] = $fin;
            $types .= 's';
        }

        $sql .= " ORDER BY fecha DESC";

        if ($params) {
            $stmt = $this->conn->prepare($sql);
            $stmt->bind_param($types, ...$params);
            $stmt->execute();
            return $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
        } else {
            $resultado = $this->conn->query($sql);
            return $resultado->fetch_all(MYSQLI_ASSOC);
        }
    }

    /**
     * Obtiene todos los registros de Causas en un rango de fechas
     */
    public function causasTodosRangoFechas($inicio = null, $fin = null)
    {
        $sql = "SELECT * FROM causa WHERE 1=1";
        $params = [];
        $types = '';

        if ($inicio) {
            $sql .= " AND fecha >= ?";
            $params[] = $inicio;
            $types .= 's';
        }

        if ($fin) {
            $sql .= " AND fecha <= ?";
            $params[] = $fin;
            $types .= 's';
        }

        $sql .= " ORDER BY fecha DESC";

        if ($params) {
            $stmt = $this->conn->prepare($sql);
            $stmt->bind_param($types, ...$params);
            $stmt->execute();
            return $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
        } else {
            $resultado = $this->conn->query($sql);
            return $resultado->fetch_all(MYSQLI_ASSOC);
        }
    }

    public function obtenerReporte($tipo_dialisis = null, $etiologia = null, $fecha_ingreso = null)
{
    $sql = "SELECT 
                r.id,
                p.cedula,
                p.nombre,
                p.apellido,
                p.sexo,
                TIMESTAMPDIFF(YEAR, p.fecha_nacimiento, CURDATE()) AS edad,
                r.tipo_dialisis,
                r.etiologia,
                r.fecha_ingreso,
                r.fecha_egreso,
                r.causa_egreso
            FROM censo_renal AS r
            INNER JOIN censo_paciente AS p
                ON p.id = r.id_censo_paciente
            WHERE 1=1";

    $params = [];
    $types = '';

    if ($tipo_dialisis) {
        $sql .= " AND r.tipo_dialisis = ?";
        $params[] = strtolower($tipo_dialisis);
        $types .= 's';
    }

    if ($etiologia) {
        $sql .= " AND r.etiologia = ?";
        $params[] = strtolower($etiologia);
        $types .= 's';
    }

    if ($fecha_ingreso) {
        $sql .= " AND r.fecha_ingreso = ?";
        $params[] = $fecha_ingreso;
        $types .= 's';
    }

    $sql .= " ORDER BY r.fecha_ingreso DESC, p.nombre ASC";

    if ($params) {
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param($types, ...$params);
        $stmt->execute();
        return $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
    } else {
        $resultado = $this->conn->query($sql);
        return $resultado->fetch_all(MYSQLI_ASSOC);
    }
}

}
