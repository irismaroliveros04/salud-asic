<?php

namespace SaludAsic\Models;

class Pacientes extends Model
{
    protected $tabla = 'censo_paciente';

    /**
     * Verifica si ya existe un paciente con la misma cédula
     */
    public function existePaciente($cedula, $id = null)
    {
        $sql = "SELECT * FROM {$this->tabla} WHERE cedula = ?";
        $types = "s";
        $params = [$cedula];

        // Excluir el ID actual en caso de actualización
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

    public function totalPacientes()
    {
        $sql = "SELECT COUNT(*) AS total FROM {$this->tabla}";
        $resultado = $this->conn->query($sql);
        $fila = $resultado->fetch_assoc();
        return $fila['total'] ?? 0;
    }

    /**
     * Inserta un paciente
     * No envía 'edad' a la base de datos, se calcula al leer
     */
    public function insertar($data)
    {
        // Normalizar nombres y dirección
        $data['nombre'] = strtolower($data['nombre']);
        $data['apellido'] = strtolower($data['apellido']);
        $data['direccion'] = strtolower($data['direccion']);
        $data['sexo'] = strtolower($data['sexo']);

        // Columnas que realmente existen en la DB
        $columnasPermitidas = ['cedula', 'nombre', 'apellido', 'fecha_nacimiento', 'sexo', 'peso', 'talla', 'direccion', 'creado_en'];

        $datosFinales = [];
        foreach ($columnasPermitidas as $col) {
            if (isset($data[$col])) {
                $datosFinales[$col] = $data[$col];
            }
        }

        return parent::insertar($datosFinales);
    }

    /**
     * Actualiza un paciente
     */
    public function actualizar($data, $id)
    {
        // Normalizar nombres y dirección
        if (isset($data['nombre'])) $data['nombre'] = strtolower($data['nombre']);
        if (isset($data['apellido'])) $data['apellido'] = strtolower($data['apellido']);
        if (isset($data['direccion'])) $data['direccion'] = strtolower($data['direccion']);
        if (isset($data['sexo'])) $data['sexo'] = strtolower($data['sexo']);

        // Columnas que realmente existen en la DB
        $columnasPermitidas = ['cedula', 'nombre', 'apellido', 'fecha_nacimiento', 'sexo', 'peso', 'talla', 'direccion', 'creado_en'];

        $datosFinales = [];
        foreach ($columnasPermitidas as $col) {
            if (isset($data[$col])) {
                $datosFinales[$col] = $data[$col];
            }
        }

        return parent::actualizar($datosFinales, $id);
    }

    /**
     * Devuelve todos los pacientes con edad calculada
     */
    public function todos()
    {
        $sql = "SELECT *, TIMESTAMPDIFF(YEAR, fecha_nacimiento, CURDATE()) AS edad_calculada
                FROM {$this->tabla}
                ORDER BY nombre ASC";

        $resultado = $this->conn->query($sql);
        $lista = $resultado->fetch_all(MYSQLI_ASSOC);

        // Agregar la edad calculada y eliminar la columna temporal
        foreach ($lista as &$paciente) {
            $paciente['edad'] = $paciente['edad_calculada'];
            unset($paciente['edad_calculada']);
        }

        return $lista;
    }

    /**
     * Devuelve un paciente por su ID con edad calculada
     */
    public function uno($id)
    {
        $sql = "SELECT *, TIMESTAMPDIFF(YEAR, fecha_nacimiento, CURDATE()) AS edad_calculada
                FROM {$this->tabla}
                WHERE {$this->pk} = ?";

        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("i", $id);
        $stmt->execute();
        $resultado = $stmt->get_result();
        $paciente = $resultado->fetch_assoc();

        if ($paciente) {
            $paciente['edad'] = $paciente['edad_calculada'];
            unset($paciente['edad_calculada']);
        }

        return $paciente;
    }

    public function todosConFiltros($parametros)
    {
        $sql = "SELECT * FROM {$this->tabla} WHERE 1=1";

        $types = "";
        $values = [];

        // Filtro por rango de fechas (solo si vienen)
        if (!empty($parametros['desde']) && !empty($parametros['hasta'])) {
            $sql .= " AND creado_en BETWEEN ? AND ?";
            $types .= "ss";
            $values[] = $parametros['desde'];
            $values[] = $parametros['hasta'];
        }

        // Filtro por sexo
        if (!empty($parametros['sexo']) && $parametros['sexo'] !== 'null') {
            $sql .= " AND LOWER(sexo) = LOWER(?)";
            $types .= "s";
            $values[] = $parametros['sexo'];
        }

        // Filtro por programa
        if (!empty($parametros['programa']) && $parametros['programa'] !== 'null') {
            $sql .= " AND programa = ?";
            $types .= "s";
            $values[] = $parametros['programa'];
        }

        $sql .= " ORDER BY apellido ASC";

        $stmt = $this->conn->prepare($sql);

        if (!empty($values)) {
            $stmt->bind_param($types, ...$values);
        }

        $stmt->execute();
        $resultado = $stmt->get_result();

        return $resultado->fetch_all(MYSQLI_ASSOC);
    }

   public function buscarPorCedula($cedula)
{
    $sql = "SELECT id, cedula, nombre, apellido, fecha_nacimiento, sexo, direccion,
                   TIMESTAMPDIFF(YEAR, fecha_nacimiento, CURDATE()) AS edad_calculada
            FROM {$this->tabla}
            WHERE cedula = ? LIMIT 1";

    $stmt = $this->conn->prepare($sql);
    $stmt->bind_param("s", $cedula);
    $stmt->execute();
    $resultado = $stmt->get_result();
    $paciente = $resultado->fetch_assoc();

    if ($paciente) {
        $paciente['edad'] = $paciente['edad_calculada'];
        unset($paciente['edad_calculada']);
    }

    return $paciente; // devuelve null si no existe
}

public function pacientesSinCardiovascular()
{
    $sql = "SELECT p.id, p.cedula, p.nombre, p.apellido
            FROM censo_paciente p
            LEFT JOIN censo_cardiovascular c
                ON p.id = c.id_censo_paciente
            WHERE c.id IS NULL
            ORDER BY p.nombre ASC";

    $resultado = $this->conn->query($sql);
    return $resultado->fetch_all(MYSQLI_ASSOC);
}

public function pacientesSinRenal() {
    $sql = "SELECT * FROM censo_paciente 
            WHERE id NOT IN (SELECT id_censo_paciente FROM censo_renal)";
    $resultado = $this->conn->query($sql);
    return $resultado->fetch_all(MYSQLI_ASSOC);
}


public function pacientesSinRespiratoria()
{
    $sql = "SELECT *
            FROM censo_paciente AS p
            WHERE p.id NOT IN (
                SELECT id_censo_paciente FROM censo_salud_respiratoria
            )";

    $resultado = $this->conn->query($sql);
    return $resultado->fetch_all(MYSQLI_ASSOC);
}



}
