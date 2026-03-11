<?php

namespace SaludAsic\Models;

class Cronicas extends Model
{
    protected $tabla = 'complicaciones_cronicas';

    
    public function todos()
    {
        $sql = "SELECT * FROM {$this->tabla} ORDER BY id DESC"; // tu PK es 'id'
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
        (cardiopatia_isquemica_cronica, nefropatia_hipertensiva, arritmias, valvulopatia, miocardiopatia_dilatada, fecha)
        VALUES (?, ?, ?, ?, ?, ?)";

    $stmt = $this->conn->prepare($sql);
    $stmt->bind_param(
        "ssssss",
        $data['cardiopatia_isquemica_cronica'],
        $data['nefropatia_hipertensiva'],
        $data['arritmias'],
        $data['valvulopatia'],
        $data['miocardiopatia_dilatada'],
        $data['fecha']
    );

    return $stmt->execute();
}

    
   public function actualizar($data, $id)
{
    $sql = "UPDATE {$this->tabla} SET 
        cardiopatia_isquemica_cronica = ?, 
        nefropatia_hipertensiva = ?, 
        arritmias = ?, 
        valvulopatia = ?, 
        miocardiopatia_dilatada = ?,
        fecha = ?
        WHERE id = ?";

    $stmt = $this->conn->prepare($sql);
    $stmt->bind_param(
        "ssssssi",
        $data['cardiopatia_isquemica_cronica'],
        $data['nefropatia_hipertensiva'],
        $data['arritmias'],
        $data['valvulopatia'],
        $data['miocardiopatia_dilatada'],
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
