<?php

namespace SaludAsic\Models;

class Riesgo extends Model
{
    protected $tabla = 'alto_riesgo_hta';

    public function todos()
    {
        $sql = "SELECT * FROM {$this->tabla} ORDER BY id DESC";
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
        $sql = "INSERT INTO {$this->tabla} 
            (total_m, total_f, consulta_primera, consulta_sucesivas, fecha)
            VALUES (?, ?, ?, ?, ?)";

        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param(
            "sssss",
            $data['total_m'],
            $data['total_f'],
            $data['consulta_primera'],
            $data['consulta_sucesivas'],
            $data['fecha']
        );

        return $stmt->execute();
    }

    public function actualizar($data, $id)
    {
        $sql = "UPDATE {$this->tabla} SET 
            total_m = ?, 
            total_f = ?, 
            consulta_primera = ?, 
            consulta_sucesivas = ?,
            fecha = ?
            WHERE id = ?";

        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param(
            "sssssi",
            $data['total_m'],
            $data['total_f'],
            $data['consulta_primera'],
            $data['consulta_sucesivas'],
            $data['fecha'],
            $id
        );

        return $stmt->execute();
    }

    public function todosRangoFechas($fechaInicio = null, $fechaFin = null)
{
    $sql = "SELECT * FROM {$this->tabla}";
    $params = [];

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
