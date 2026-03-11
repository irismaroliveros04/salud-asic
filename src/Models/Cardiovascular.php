<?php

namespace SaludAsic\Models;

class Cardiovascular extends Model
{
    protected $tabla = 'censo_cardiovascular';



    /**
     * Actualiza un registro cardiovascular existente
     */
    public function actualizar($data, $id)
    {
        $camposNormalizar = ['clasificacion_hta', 'municipio',  'centro_salud'];
        foreach ($camposNormalizar as $campo) {
            if (isset($data[$campo])) {
                $data[$campo] = strtolower(trim($data[$campo]));
            }
        }

        $columnasPermitidas = [
            'p.id',
            'clasificacion_hta',
            'complicaciones',
            'medicamentos',
            'dosis',
            'municipio',
            'centro_salud',
            'observaciones',
            'fecha'
        ];

        $datosFinales = [];
        foreach ($columnasPermitidas as $col) {
            if (isset($data[$col])) {
                $datosFinales[$col] = $data[$col];
            }
        }

        return parent::actualizar($datosFinales, $id);
    }


    public function todos()
    {
        $sql = "SELECT 
                c.id,
                p.cedula,
                p.nombre,
                p.apellido,
                p.fecha_nacimiento,
                TIMESTAMPDIFF(YEAR, p.fecha_nacimiento, CURDATE()) AS edad,
                p.sexo,
                p.direccion,
                c.clasificacion_hta,
                c.complicaciones,
                c.medicamentos,
                c.dosis,
                c.municipio,
                c.centro_salud,
                c.observaciones,
                c.fecha

            FROM censo_cardiovascular AS c
            INNER JOIN censo_paciente AS p 
                ON p.id = c.id_censo_paciente
            ORDER BY p.nombre ASC";

        $resultado = $this->conn->query($sql);
        return $resultado->fetch_all(MYSQLI_ASSOC);
    }



    public function uno($id)
    {
        $sql = "SELECT 
                p.id AS id_paciente,
                    p.cedula,
                    p.nombre,
                    p.apellido,
                    p.fecha_nacimiento,
                    TIMESTAMPDIFF(YEAR, p.fecha_nacimiento, CURDATE()) AS edad,
                    p.sexo,
                    p.direccion,
                    c.id,
                    c.clasificacion_hta,
                    c.complicaciones,
                    c.medicamentos,
                    c.dosis,
                    c.municipio,
                    c.centro_salud,
                    c.observaciones,
                    c.fecha

                 FROM censo_paciente AS p
            LEFT JOIN censo_cardiovascular AS c 
                ON p.id = c.id_censo_paciente
            WHERE c.id = ?";

        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("i", $id);
        $stmt->execute();

        $resultado = $stmt->get_result();
        return $resultado->fetch_assoc();
    }

    /**
     * Filtra censos por municipio o centro de salud (opcional)
     */
    public function filtrar($filtros = [])
    {
        $sql = "SELECT 
                    p.cedula, p.nombre, p.apellido, p.sexo,
                    c.id, c.clasificacion_hta, c.municipio, c.centro_salud
                FROM censo_paciente AS p
                INNER JOIN censo_cardiovascular AS c
                    ON p.id_censo_paciente = c.id_censo_paciente
                WHERE 1=1";

        $params = [];
        $types = '';

        if (!empty($filtros['municipio'])) {
            $sql .= " AND c.municipio LIKE ?";
            $params[] = '%' . $filtros['municipio'] . '%';
            $types .= 's';
        }

        if (!empty($filtros['centro_salud'])) {
            $sql .= " AND c.centro_salud LIKE ?";
            $params[] = '%' . $filtros['centro_salud'] . '%';
            $types .= 's';
        }

        $stmt = $this->conn->prepare($sql);
        if ($params) {
            $stmt->bind_param($types, ...$params);
        }
        $stmt->execute();

        $resultado = $stmt->get_result();
        return $resultado->fetch_all(MYSQLI_ASSOC);
    }

    public function obtenerReporte($centro_salud = null, $clasificacion_hta = null, $fecha = null)
    {
        $sql = "SELECT 
                c.id,
                p.cedula,
                p.nombre,
                p.apellido,
                p.sexo,
                TIMESTAMPDIFF(YEAR, p.fecha_nacimiento, CURDATE()) AS edad,
                c.clasificacion_hta,
                c.municipio,
                c.centro_salud,
                c.medicamentos,
                c.dosis,
                c.observaciones,
                c.fecha
            FROM censo_cardiovascular AS c
            INNER JOIN censo_paciente AS p
                ON p.id = c.id_censo_paciente
            WHERE 1=1";

        $params = [];
        $types  = '';

        if ($centro_salud) {
            $sql .= " AND c.centro_salud = ?";
            $params[] = strtolower($centro_salud);
            $types .= 's';
        }

        if ($clasificacion_hta) {
            $sql .= " AND c.clasificacion_hta = ?";
            $params[] = strtolower($clasificacion_hta);
            $types .= 's';
        }

        if ($fecha) {
            $sql .= " AND c.fecha = ?";
            $params[] = $fecha;
            $types .= 's';
        }

        $sql .= " ORDER BY c.fecha DESC, p.nombre ASC";

        if ($params) {
            $stmt = $this->conn->prepare($sql);
            $stmt->bind_param($types, ...$params);
            $stmt->execute();
            $resultado = $stmt->get_result();
            return $resultado->fetch_all(MYSQLI_ASSOC);
        } else {
            $resultado = $this->conn->query($sql);
            return $resultado->fetch_all(MYSQLI_ASSOC);
        }
    }
}
