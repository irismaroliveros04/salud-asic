<?php

namespace SaludAsic\Models;

class Dialisis extends Model
{
    protected $tabla = 'peritoneal_hemodialisis';
    protected $pk = 'id';

    /** OBTENER TODOS */
    public function todos()
    {
        $sql = "SELECT * FROM {$this->tabla} ORDER BY {$this->pk} DESC";
        $resultado = $this->conn->query($sql);
        return $resultado->fetch_all(MYSQLI_ASSOC);
    }

    /** OBTENER UNO */
    public function uno($id)
    {
        $sql = "SELECT * FROM {$this->tabla} WHERE {$this->pk} = ?";
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("i", $id);
        $stmt->execute();
        return $stmt->get_result()->fetch_assoc();
    }

    /** INSERTAR */
    public function insertar($data)
    {
        $sql = "INSERT INTO {$this->tabla} (
            id_consolidados_renal,
            hemodialisis_peritoneal_f,
            hemodialisis_peritoneal_m,
            maquinas_hemodialisis_o,
            maquinas_hemodialisis_i,
            maquinas_peritoneal_o,
            maquinas_peritoneal_i,
            sillones_o,
            sillones_i,
            plantas_osmosis_o,
            plantas_osmosis_i,
            fecha
        ) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";

        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param(
            "isssssssssss",
            $data['id_consolidados_renal'],
            $data['hemodialisis_peritoneal_f'],
            $data['hemodialisis_peritoneal_m'],
            $data['maquinas_hemodialisis_o'],
            $data['maquinas_hemodialisis_i'],
            $data['maquinas_peritoneal_o'],
            $data['maquinas_peritoneal_i'],
            $data['sillones_o'],
            $data['sillones_i'],
            $data['plantas_osmosis_o'],
            $data['plantas_osmosis_i'],
            $data['fecha']
        );

        return $stmt->execute();
    }

    /** ACTUALIZAR */
    public function actualizar($data, $id)
    {
        $sql = "UPDATE {$this->tabla} SET
            hemodialisis_peritoneal_f = ?,
            hemodialisis_peritoneal_m = ?,
            maquinas_hemodialisis_o = ?,
            maquinas_hemodialisis_i = ?,
            maquinas_peritoneal_o = ?,
            maquinas_peritoneal_i = ?,
            sillones_o = ?,
            sillones_i = ?,
            plantas_osmosis_o = ?,
            plantas_osmosis_i = ?,
            fecha = ?
        WHERE {$this->pk} = ?";

        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param(
            "sssssssssssi",
            $data['hemodialisis_peritoneal_f'],
            $data['hemodialisis_peritoneal_m'],
            $data['maquinas_hemodialisis_o'],
            $data['maquinas_hemodialisis_i'],
            $data['maquinas_peritoneal_o'],
            $data['maquinas_peritoneal_i'],
            $data['sillones_o'],
            $data['sillones_i'],
            $data['plantas_osmosis_o'],
            $data['plantas_osmosis_i'],
            $data['fecha'],
            $id
        );

        return $stmt->execute();
    }

    /** FILTRO POR RANGO DE FECHAS */
    public function todosRangoFechas($desde = null, $hasta = null)
    {
        $sql = "SELECT * FROM {$this->tabla}";
        if ($desde && $hasta) {
            $sql .= " WHERE fecha BETWEEN ? AND ?";
            $stmt = $this->conn->prepare($sql);
            $stmt->bind_param("ss", $desde, $hasta);
        } else {
            $stmt = $this->conn->prepare($sql);
        }

        $stmt->execute();
        $resultado = $stmt->get_result();
        return $resultado->fetch_all(MYSQLI_ASSOC);
    }
}
