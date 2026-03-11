<?php

namespace SaludAsic\Models;

class NumPacientesCenso extends Model
{
    protected $tabla = 'num_pacientes_censo';
    protected $pk = 'id';

    /** ===============================
     *  OBTENER TODOS
     *  =============================== */
    public function todos()
    {
        $sql = "SELECT * FROM {$this->tabla} ORDER BY {$this->pk} DESC";
        $resultado = $this->conn->query($sql);
        return $resultado ? $resultado->fetch_all(MYSQLI_ASSOC) : [];
    }

    /** ===============================
     *  OBTENER UNO
     *  =============================== */
    public function uno($id)
    {
        $sql = "SELECT * FROM {$this->tabla} WHERE {$this->pk} = ?";
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("i", $id);
        $stmt->execute();
        return $stmt->get_result()->fetch_assoc();
    }

    /** ===============================
     *  INSERTAR
     *  =============================== */
    public function insertar($data)
    {
        // Asegurar que id_consolidados_renal tenga valor
        $data['id_consolidados_renal'] = $data['id_consolidados_renal'] ?? 0;

        $sql = "INSERT INTO {$this->tabla} 
            (id_consolidados_renal, consultas_primera_m, consultas_primera_f, consultas_sucesivas_m, consultas_sucesivas_f, fecha)
            VALUES (?, ?, ?, ?, ?, ?)";

        $stmt = $this->conn->prepare($sql);

        // Convertir los campos vacíos en null
        $consultas_primera_m = $data['consultas_primera_m'] ?: null;
        $consultas_primera_f = $data['consultas_primera_f'] ?: null;
        $consultas_sucesivas_m = $data['consultas_sucesivas_m'] ?: null;
        $consultas_sucesivas_f = $data['consultas_sucesivas_f'] ?: null;
        $fecha = $data['fecha'] ?: null;

        $stmt->bind_param(
            "isssss",
            $data['id_consolidados_renal'],
            $consultas_primera_m,
            $consultas_primera_f,
            $consultas_sucesivas_m,
            $consultas_sucesivas_f,
            $fecha
        );

        return $stmt->execute();
    }

    /** ===============================
     *  ACTUALIZAR
     *  =============================== */
    public function actualizar($data, $id)
    {
        // Asegurar que id_consolidados_renal tenga valor
        $data['id_consolidados_renal'] = $data['id_consolidados_renal'] ?? 0;

        $sql = "UPDATE {$this->tabla} SET 
            id_consolidados_renal = ?,
            consultas_primera_m = ?,
            consultas_primera_f = ?,
            consultas_sucesivas_m = ?,
            consultas_sucesivas_f = ?,
            fecha = ?
            WHERE {$this->pk} = ?";

        $stmt = $this->conn->prepare($sql);

        // Convertir los campos vacíos en null
        $consultas_primera_m = $data['consultas_primera_m'] ?: null;
        $consultas_primera_f = $data['consultas_primera_f'] ?: null;
        $consultas_sucesivas_m = $data['consultas_sucesivas_m'] ?: null;
        $consultas_sucesivas_f = $data['consultas_sucesivas_f'] ?: null;
        $fecha = $data['fecha'] ?: null;

        $stmt->bind_param(
            "isssssi",
            $data['id_consolidados_renal'],
            $consultas_primera_m,
            $consultas_primera_f,
            $consultas_sucesivas_m,
            $consultas_sucesivas_f,
            $fecha,
            $id
        );

        return $stmt->execute();
    }
}
