<?php

namespace SaludAsic\Models;

class Egreso extends Model
{
    protected $tabla = 'egresos';

    public function todos()
    {
        $sql = "SELECT * FROM {$this->tabla} ORDER BY fecha DESC, id DESC";
        $resultado = $this->conn->query($sql);
        return $resultado ? $resultado->fetch_all(MYSQLI_ASSOC) : [];
    }

    public function uno($id)
    {
        $sql = "SELECT * FROM {$this->tabla} WHERE id = ?";
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("i", $id);
        $stmt->execute();
        $resultado = $stmt->get_result();
        return $resultado->fetch_assoc();
    }

    public function insertar($data)
    {
        $id_consolidados = $data['id_consolidados_salud'] ?? 0;

        $sql = "INSERT INTO {$this->tabla} 
            (id_consolidados_salud, curacion, defuncion, abandono, transferencia, fracasos, fecha)
            VALUES (?, ?, ?, ?, ?, ?, ?)";

        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param(
            "iiiiiis",
            $id_consolidados,
            $data['curacion'],
            $data['defuncion'],
            $data['abandono'],
            $data['transferencia'],
            $data['fracasos'],
            $data['fecha']
        );

        return $stmt->execute();
    }

    public function actualizar($data, $id)
    {
        $sql = "UPDATE {$this->tabla} SET 
            curacion = ?, 
            defuncion = ?, 
            abandono = ?, 
            transferencia = ?, 
            fracasos = ?, 
            fecha = ?
            WHERE id = ?";

        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param(
            "iiiiisi",
            $data['curacion'],
            $data['defuncion'],
            $data['abandono'],
            $data['transferencia'],
            $data['fracasos'],
            $data['fecha'],
            $id
        );

        return $stmt->execute();
    }

    /** Filtrar por rango de fechas */
    public function filtrarRangoFechas($fechaInicio = null, $fechaFin = null)
    {
        $sql = "SELECT * FROM {$this->tabla}";
        
        if ($fechaInicio && $fechaFin) {
            $sql .= " WHERE fecha BETWEEN ? AND ?";
            $stmt = $this->conn->prepare($sql);
            $stmt->bind_param("ss", $fechaInicio, $fechaFin);
        } else {
            $stmt = $this->conn->prepare($sql);
        }

        $stmt->execute();
        $resultado = $stmt->get_result();
        return $resultado->fetch_all(MYSQLI_ASSOC);
    }

    public function reporteConsolidado($inicio = null, $fin = null)
    {
        $sql = "SELECT 
                    SUM(curacion) AS total_curacion,
                    SUM(defuncion) AS total_defuncion,
                    SUM(abandono) AS total_abandono,
                    SUM(transferencia) AS total_transferencia,
                    SUM(fracasos) AS total_fracasos
                FROM {$this->tabla}
                WHERE 1=1";

        $params = [];
        $tipos = '';

        if ($inicio) {
            $sql .= " AND fecha >= ?";
            $params[] = $inicio;
            $tipos .= 's';
        }

        if ($fin) {
            $sql .= " AND fecha <= ?";
            $params[] = $fin;
            $tipos .= 's';
        }

        $stmt = $this->conn->prepare($sql);

        if ($params) {
            $stmt->bind_param($tipos, ...$params);
        }

        $stmt->execute();
        $resultado = $stmt->get_result();
        return $resultado->fetch_assoc();
    }
}
