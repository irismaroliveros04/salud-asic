<?php

namespace SaludAsic\Models;

class Causa extends Model
{
    protected $tabla = 'causa';
    protected $pk = 'id';


    public function todos()
    {
        $sql = "SELECT * FROM {$this->tabla} ORDER BY {$this->pk} DESC";
        $resultado = $this->conn->query($sql);
        return $resultado->fetch_all(MYSQLI_ASSOC);
    }

    
    public function uno($id)
    {
        $sql = "SELECT * FROM {$this->tabla} WHERE {$this->pk} = ?";
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("i", $id);
        $stmt->execute();
        return $stmt->get_result()->fetch_assoc();
    }


    public function insertar($data)
    {
        $sql = "INSERT INTO {$this->tabla} (
            calculos_renales,
            anomalias_congenitas,
            trastornos_autoinmunitarios,
            lesion,
            infeccion,
            glomerulonefritis,
            nefropatia_obstructiva,
            nefroangioesclerosis,
            poliquistosis_renal,
            nefropatia_diabetica,
            reacciones_adversas,
            trastornos_cardiovasculares,
            hiperplasia_prostatica,
            ca_prostata,
            ca_utero,
            diabetes,
            toxicos,
            otros,
            fecha
        ) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";

        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param(
            "sssssssssssssssssss",
            $data['calculos_renales'],
            $data['anomalias_congenitas'],
            $data['trastornos_autoinmunitarios'],
            $data['lesion'],
            $data['infeccion'],
            $data['glomerulonefritis'],
            $data['nefropatia_obstructiva'],
            $data['nefroangioesclerosis'],
            $data['poliquistosis_renal'],
            $data['nefropatia_diabetica'],
            $data['reacciones_adversas'],
            $data['trastornos_cardiovasculares'],
            $data['hiperplasia_prostatica'],
            $data['ca_prostata'],
            $data['ca_utero'],
            $data['diabetes'],
            $data['toxicos'],
            $data['otros'],
            $data['fecha']
        );

        return $stmt->execute();
    }

    public function actualizar($data, $id)
    {
        $sql = "UPDATE {$this->tabla} SET
            calculos_renales = ?,
            anomalias_congenitas = ?,
            trastornos_autoinmunitarios = ?,
            lesion = ?,
            infeccion = ?,
            glomerulonefritis = ?,
            nefropatia_obstructiva = ?,
            nefroangioesclerosis = ?,
            poliquistosis_renal = ?,
            nefropatia_diabetica = ?,
            reacciones_adversas = ?,
            trastornos_cardiovasculares = ?,
            hiperplasia_prostatica = ?,
            ca_prostata = ?,
            ca_utero = ?,
            diabetes = ?,
            toxicos = ?,
            otros = ?,
            fecha = ?
        WHERE {$this->pk} = ?";

        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param(
            "sssssssssssssssssssi",
            $data['calculos_renales'],
            $data['anomalias_congenitas'],
            $data['trastornos_autoinmunitarios'],
            $data['lesion'],
            $data['infeccion'],
            $data['glomerulonefritis'],
            $data['nefropatia_obstructiva'],
            $data['nefroangioesclerosis'],
            $data['poliquistosis_renal'],
            $data['nefropatia_diabetica'],
            $data['reacciones_adversas'],
            $data['trastornos_cardiovasculares'],
            $data['hiperplasia_prostatica'],
            $data['ca_prostata'],
            $data['ca_utero'],
            $data['diabetes'],
            $data['toxicos'],
            $data['otros'],
            $data['fecha'],
            $id
        );

        return $stmt->execute();
    }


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
