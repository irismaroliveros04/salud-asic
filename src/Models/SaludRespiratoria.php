<?php

namespace SaludAsic\Models;

class SaludRespiratoria extends Model
{
    protected $tabla = 'censo_salud_respiratoria';
    protected $tablaConsultas = 'consulta_res';
    protected $tablaIngresos  = 'ingresos_tb';
    protected $tablaEgresos   = 'egresos';

    public function actualizar($data, $id)
    {
        $camposNormalizar = ['diagnostico', 'tratamiento_actual', 'observacion'];
        foreach ($camposNormalizar as $campo) {
            if (isset($data[$campo])) {
                $data[$campo] = strtolower(trim($data[$campo]));
            }
        }

        $sqlCheck = "SELECT id FROM censo_salud_respiratoria WHERE id_censo_paciente = ? AND id != ?";
        $stmtCheck = $this->conn->prepare($sqlCheck);
        $stmtCheck->bind_param("ii", $data['id_censo_paciente'], $id);
        $stmtCheck->execute();
        $resCheck = $stmtCheck->get_result();
        if ($resCheck->num_rows > 0) return false;

        $columnasPermitidas = ['id_censo_paciente','diagnostico','tratamiento_actual','observacion','fecha'];
        $datosFinales = [];
        foreach ($columnasPermitidas as $col) {
            if (isset($data[$col])) $datosFinales[$col] = $data[$col];
        }

        return parent::actualizar($datosFinales, $id);
    }

    public function uno($id)
    {
        $sql = "SELECT c.id, p.id AS id_censo_paciente, p.cedula, p.nombre, p.apellido,
                       p.fecha_nacimiento, TIMESTAMPDIFF(YEAR, p.fecha_nacimiento, CURDATE()) AS edad,
                       p.sexo, p.direccion, c.diagnostico, c.tratamiento_actual, c.observacion, c.fecha
                FROM censo_salud_respiratoria AS c
                INNER JOIN censo_paciente AS p ON p.id = c.id_censo_paciente
                WHERE c.id = ? LIMIT 1";

        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("i", $id);
        $stmt->execute();
        $resultado = $stmt->get_result();
        return $resultado->fetch_assoc();
    }

    public function todos()
    {
        $sql = "SELECT c.id, p.id AS id_censo_paciente, p.cedula, p.nombre, p.apellido,
                       p.fecha_nacimiento, TIMESTAMPDIFF(YEAR, p.fecha_nacimiento, CURDATE()) AS edad,
                       p.sexo, p.direccion, c.diagnostico, c.tratamiento_actual, c.observacion, c.fecha
                FROM censo_salud_respiratoria AS c
                INNER JOIN censo_paciente AS p ON p.id = c.id_censo_paciente
                ORDER BY c.id DESC";

        $resultado = $this->conn->query($sql);
        return $resultado->fetch_all(MYSQLI_ASSOC);
    }

  
    public function consultasTodosRangoFechas($inicio = null, $fin = null)
    {
        return $this->rangoFechas($this->tablaConsultas, $inicio, $fin);
    }

    public function ingresosTodosRangoFechas($inicio = null, $fin = null)
    {
        return $this->rangoFechas($this->tablaIngresos, $inicio, $fin);
    }

    public function egresosTodosRangoFechas($inicio = null, $fin = null)
    {
        return $this->rangoFechas($this->tablaEgresos, $inicio, $fin);
    }

    private function rangoFechas($tabla, $inicio = null, $fin = null)
    {
        $sql = "SELECT * FROM {$tabla} WHERE 1";
        $params = [];
        $types  = '';

        if ($inicio && $fin) {
            $sql .= " AND fecha BETWEEN ? AND ?";
            $params = [$inicio, $fin];
            $types  = 'ss';
        }

        $stmt = $this->conn->prepare($sql);
        if ($params) {
            $stmt->bind_param($types, ...$params);
        }
        $stmt->execute();
        $resultado = $stmt->get_result();
        return $resultado->fetch_all(MYSQLI_ASSOC);
    }

    
    public function consultasRangoFechas($inicio = null, $fin = null)
    {
        return $this->consultasTodosRangoFechas($inicio, $fin);
    }

    public function ingresosRangoFechas($inicio = null, $fin = null)
    {
        return $this->ingresosTodosRangoFechas($inicio, $fin);
    }

    public function egresosRangoFechas($inicio = null, $fin = null)
    {
        return $this->egresosTodosRangoFechas($inicio, $fin);
    }

    public function obtenerReporte($inicio = null, $fin = null)
{
    $sql = "SELECT c.id, p.cedula, p.nombre, p.apellido,
                   c.diagnostico, c.tratamiento_actual,
                   c.observacion, c.fecha
            FROM censo_salud_respiratoria c
            INNER JOIN censo_paciente p ON p.id = c.id_censo_paciente
            WHERE 1";

    $params = [];
    $types  = '';

    if ($inicio && $fin) {
        $sql .= " AND c.fecha BETWEEN ? AND ?";
        $params = [$inicio, $fin];
        $types  = 'ss';
    }

    $sql .= " ORDER BY c.fecha DESC";

    $stmt = $this->conn->prepare($sql);

    if ($params) {
        $stmt->bind_param($types, ...$params);
    }

    $stmt->execute();
    $resultado = $stmt->get_result();

    return $resultado->fetch_all(MYSQLI_ASSOC);
}

}
