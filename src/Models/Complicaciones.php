<?php

namespace SaludAsic\Models;

class Complicaciones extends Model
{
    // Nombre de la tabla
    protected $tabla = 'otras_complicaciones';

    

    /**
     * Obtener todas las complicaciones.
     */
    public function todos()
    {
        $sql = "SELECT * FROM {$this->tabla} ORDER BY {$this->pk} DESC";
        $resultado = $this->conn->query($sql);
        return $resultado->fetch_all(MYSQLI_ASSOC);
    }

    /**
     * Obtener una complicación por su ID.
     */
    public function uno($id)
    {
        $sql = "SELECT * FROM {$this->tabla} WHERE {$this->pk} = ?";
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("i", $id);
        $stmt->execute();
        $resultado = $stmt->get_result();
        return $resultado->fetch_assoc();
    }

    public function insertarComplicacion($data)
{
    $sql = "INSERT INTO {$this->tabla} 
        (fecha, infarto_miocardio, angina_inestable, angina_estable, angina_prinzmetal,
         crisis_hipertensiva, insuficiencia_cardiaca_hta, edema_agudo_pulmonar,
         accidente_cerebro_vascular)
        VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)";

    $stmt = $this->conn->prepare($sql);
    $stmt->bind_param(
        "sssssssss", // 9 columnas
        $data['fecha'],
        $data['infarto_miocardio'],
        $data['angina_inestable'],
        $data['angina_estable'],
        $data['angina_prinzmetal'],
        $data['crisis_hipertensiva'],
        $data['insuficiencia_cardiaca_hta'],
        $data['edema_agudo_pulmonar'],
        $data['accidente_cerebro_vascular']
    );

    return $stmt->execute();
}



    /**
     * Actualizar un registro existente.
     */
    public function actualizarComplicacion($id, $data)
    {
        $sql = "UPDATE {$this->tabla} SET 
            fecha = ?,
            infarto_miocardio = ?, 
            angina_inestable = ?, 
            angina_estable = ?, 
            angina_prinzmetal = ?, 
            crisis_hipertensiva = ?, 
            insuficiencia_cardiaca_hta = ?, 
            edema_agudo_pulmonar = ?, 
            accidente_cerebro_vascular = ?
        WHERE {$this->pk} = ?";

        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param(
            "ssssssssi",
            $data['fecha'],
            $data['infarto_miocardio'],
            $data['angina_inestable'],
            $data['angina_estable'],
            $data['angina_prinzmetal'],
            $data['crisis_hipertensiva'],
            $data['insuficiencia_cardiaca_hta'],
            $data['edema_agudo_pulmonar'],
            $data['accidente_cerebro_vascular'],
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
