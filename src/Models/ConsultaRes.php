<?php

namespace SaludAsic\Models;

class ConsultaRes extends Model
{
    protected $tabla = 'consulta_res';

    /** Obtener todos los registros */
    public function todos()
    {
        $sql = "SELECT * FROM {$this->tabla} ORDER BY fecha DESC, id DESC";
        $resultado = $this->conn->query($sql);
        return $resultado ? $resultado->fetch_all(MYSQLI_ASSOC) : [];
    }

    /** Obtener un registro por su ID */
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
            (id_consolidados_salud, primera, sucesiva, fecha)
            VALUES (?, ?, ?, ?)";

        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param(
            "isss",
            $id_consolidados,
            $data['primera'],
            $data['sucesiva'],
            $data['fecha']
        );

        return $stmt->execute();
    }

    public function actualizar($data, $id)
    {
        $sql = "UPDATE {$this->tabla} SET 
            primera = ?, 
            sucesiva = ?, 
            fecha = ?
            WHERE id = ?";

        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param(
            "sssi",
            $data['primera'],
            $data['sucesiva'],
            $data['fecha'],
            $id
        );

        return $stmt->execute();
    }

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
}
