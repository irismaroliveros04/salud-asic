<?php

namespace SaludAsic\Models;

class Total extends Model
{
    protected $tabla = 'otros_total_cardio';

    // Obtener todos los registros
    public function todos()
    {
        $sql = "SELECT * FROM {$this->tabla} ORDER BY id DESC";
        $resultado = $this->conn->query($sql);
        return $resultado ? $resultado->fetch_all(MYSQLI_ASSOC) : [];
    }

    // Obtener un registro por su ID
    public function uno($id)
    {
        $sql = "SELECT * FROM {$this->tabla} WHERE id = ?";
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("i", $id);
        $stmt->execute();
        $resultado = $stmt->get_result();
        return $resultado->fetch_assoc();
    }

    // Insertar un nuevo registro
    public function insertar($data)
    {
        $sql = "INSERT INTO {$this->tabla} 
            (hta_estadio_1, hta_estadio_2, chagas, hta_diabetes_tipo_1, hta_diabetes_tipo_2, fallecidos, pesquisados, fecha)
            VALUES (?, ?, ?, ?, ?, ?, ?, ?)";

        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param(
            "ssssssss",
            $data['hta_estadio_1'],
            $data['hta_estadio_2'],
            $data['chagas'],
            $data['hta_diabetes_tipo_1'],
            $data['hta_diabetes_tipo_2'],
            $data['fallecidos'],
            $data['pesquisados'],
            $data['fecha']
        );

        return $stmt->execute();
    }

    // Actualizar un registro existente
    public function actualizar($data, $id)
    {
        $sql = "UPDATE {$this->tabla} SET 
            hta_estadio_1 = ?, 
            hta_estadio_2 = ?, 
            chagas = ?, 
            hta_diabetes_tipo_1 = ?, 
            hta_diabetes_tipo_2 = ?, 
            fallecidos = ?, 
            pesquisados = ?, 
            fecha = ?
            WHERE id = ?";

        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param(
            "ssssssssi",
            $data['hta_estadio_1'],
            $data['hta_estadio_2'],
            $data['chagas'],
            $data['hta_diabetes_tipo_1'],
            $data['hta_diabetes_tipo_2'],
            $data['fallecidos'],
            $data['pesquisados'],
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
