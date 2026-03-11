<?php

namespace SaludAsic\Models;

class Medicamento extends Model
{
    protected $tabla = 'entrega_medicamento';

    public function totalMedicamentos()
    {
        $sql = "SELECT COUNT(*) AS total FROM {$this->tabla}";
        $resultado = $this->conn->query($sql);
        $fila = $resultado->fetch_assoc();
        return $fila['total'] ?? 0;
    }



    public function existeEntrega($cedula, $medicamento, $id = null)
    {
        $sql = "SELECT * FROM {$this->tabla} WHERE cedula = ? AND medicamento = ?";
        $types = "ss";
        $params = [$cedula, $medicamento];

        // Si es actualización, excluimos el registro actual
        if ($id !== null) {
            $sql .= " AND {$this->pk} != ?";
            $types .= "i";
            $params[] = $id;
        }

        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param($types, ...$params);
        $stmt->execute();
        $resultado = $stmt->get_result();

        return $resultado->num_rows > 0;
    }


    public function todos()
    {
        $sql = "SELECT * FROM {$this->tabla} ORDER BY fecha DESC";
        $resultado = $this->conn->query($sql);
        return $resultado->fetch_all(MYSQLI_ASSOC);
    }


    public function uno($id)
    {
        $sql = "SELECT * FROM {$this->tabla} WHERE {$this->pk} = ?";
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("i", $id);
        $stmt->execute();
        $resultado = $stmt->get_result();
        return $resultado->fetch_assoc();
    }
   public function buscarPorCedula($cedula)
{
    $sql = "
        SELECT 
            cedula,
            nombre,
            apellido,
            sexo,
            direccion,
            TIMESTAMPDIFF(YEAR, fecha_nacimiento, CURDATE()) AS edad_calculada
        FROM censo_paciente
        WHERE cedula = ?
        LIMIT 1
    ";

    $stmt = $this->conn->prepare($sql);
    $stmt->bind_param("s", $cedula);
    $stmt->execute();
    $resultado = $stmt->get_result();

    return $resultado->fetch_assoc();
}


    public function todosConFiltros($parametros)
    {
        $sql = "
        SELECT 
            em.*,
            cp.nombre,
            cp.apellido,
            cp.sexo,
            cp.direccion,
            TIMESTAMPDIFF(YEAR, cp.fecha_nacimiento, CURDATE()) AS edad
        FROM {$this->tabla} em
        INNER JOIN censo_paciente cp ON em.cedula = cp.cedula
        WHERE 1=1
    ";

        $types  = "";
        $values = [];

        // Filtro por rango de fecha
        if (!empty($parametros['fecha_inicio']) && !empty($parametros['fecha_fin'])) {
            $sql .= " AND em.fecha BETWEEN ? AND ?";
            $types .= "ss";
            $values[] = $parametros['fecha_inicio'];
            $values[] = $parametros['fecha_fin'];
        }

        $sql .= " ORDER BY em.fecha DESC";

        $stmt = $this->conn->prepare($sql);

        if (!empty($values)) {
            $stmt->bind_param($types, ...$values);
        }

        $stmt->execute();
        $resultado = $stmt->get_result();

        return $resultado->fetch_all(MYSQLI_ASSOC);
    }
}
