<?php

namespace SaludAsic\Models;

use mysqli;

class Model
{
    protected $conn;
    protected $tabla;
    protected $pk = "id";
    protected $columnaEstado = "estado";
    protected $columnas;
    protected $relaciones;

    public function __construct()
    {
        $host = "127.0.0.1";
        $user = "root";
        $pass = "";
        $db = "salud_asic";

        $this->conn = new mysqli($host, $user, $pass, $db);
        if ($this->conn->connect_error) {
            die("error de conexión: " . $this->conn->connect_error);
        }
    }

    public function todos()
    {
        // SQL para hacer SELECT a todos los datos de la tabla
        $sql = "SELECT * FROM " . $this->tabla;
         if (!empty($this->relaciones)) {
            foreach ($this->relaciones as $relacion) {
                $sql .= " LEFT JOIN " . $relacion['tabla'] . " ON " . $this->tabla . "." . $relacion['fk'] . " = " . $relacion['tabla'] . "." . $relacion['pk'];
            }
        }

        // Ejecuta el SQL
        $resultado = $this->conn->query($sql);

        if ($resultado->num_rows == 0) {
            return [];
        }

        $lista = $resultado->fetch_all(MYSQLI_ASSOC);

        return $lista;
    }

    public function uno($id)
    {
        // Consulta para buscar el registro por su ID en la tabla deseada
        $sql = "SELECT * FROM " . $this->tabla . " WHERE " . $this->pk . " = ?";

        // Preparar la consulta
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("i", $id);

        // Ejecutar la consulta
        $stmt->execute();

        $resultado = $stmt->get_result();

        if ($resultado->num_rows === 0) {
            return null;
        }

        return $resultado->fetch_assoc();
    }

    public function insertar($data)
    {
        if (empty($data)) {
            return false;
        }

        $columns = [];
        foreach (array_keys($data) as $col) {
            $columns[] = '`' . preg_replace('/[^a-zA-Z0-9_]/', '', $col) . '`';
        }

        $columnSql = implode(', ', $columns);
        $placeholders = implode(', ', array_fill(0, count($data), '?'));

        $sql = "INSERT INTO `" . $this->tabla . "` (" . $columnSql . ") VALUES (" . $placeholders . ")";

        $stmt = $this->conn->prepare($sql);
        if ($stmt === false) {
            return false;
        }

        $values = array_values($data);
        $types = $this->determinarTipos($values);

        $stmt->bind_param($types, ...$values);
        $success = $stmt->execute();

        if (!$success) {
            $stmt->close();
            return false;
        }

         $id = $stmt->insert_id;
        $stmt->close();
        return $id;
    }

    public function actualizar($data, $id)
    {
        if (empty($data) || empty($id)) {
            return false;
        }

        $setPairs = [];
        foreach ($data as $column => $value) {
            $escapedCol = preg_replace('/[^a-zA-Z0-9_]/', '', $column);
            $setPairs[] = "`" . $escapedCol . "`" . " = ?";
        }

        $setSql = implode(', ', $setPairs);
        $sql = "UPDATE `" . $this->tabla . "` SET " . $setSql . " WHERE `" . $this->pk . "` = ?";

        $stmt = $this->conn->prepare($sql);
        if ($stmt === false) {
            return false;
        }

        $values = array_values($data);
        $values[] = $id;

        $types = $this->determinarTipos($values);

        $stmt->bind_param($types, ...$values);
        $success = $stmt->execute();

        $stmt->close();
        return $success;
    }

    public function eliminar($id)
    {
        if (empty($id)) {
            return false;
        }

        $sql = "DELETE FROM `" . $this->tabla . "` WHERE `" . $this->pk . "` = ?";

        $stmt = $this->conn->prepare($sql);
        if ($stmt === false) {
            return false;
        }

        $types = $this->determinarTipos([$id]);

        $stmt->bind_param($types, $id);

        $success = $stmt->execute();
        $stmt->close();
        return $success;
    }

    public function activar($id)
    {
        if (empty($id)) {
            return false;
        }

        $sql = "UPDATE `" . $this->tabla . "` SET `" . $this->columnaEstado . "` = ? WHERE `" . $this->pk . "` = ?";

        $stmt = $this->conn->prepare($sql);
        if ($stmt === false) {
            return false;
        }

        $estado= "activo";


        $types = $this->determinarTipos([$estado, $id]);

        $stmt->bind_param($types, $estado, $id);

        $success = $stmt->execute();
        $stmt->close();
        return $success;
    }

    public function desactivar($id)
    {
        if (empty($id)) {
            return false;
        }

        $sql = "UPDATE `" . $this->tabla . "` SET `" . $this->columnaEstado . "` = ? WHERE `" . $this->pk . "` = ?";

        $stmt = $this->conn->prepare($sql);
        if ($stmt === false) {
            return false;
        }
        $estado = "inactivo";
        $types = $this->determinarTipos([$estado , $id]);

        $stmt->bind_param($types, $estado, $id);

        $success = $stmt->execute();
        $stmt->close();
        return $success;
    }

    private function determinarTipos(array $values): string
    {
        $types = '';
        foreach ($values as $value) {
            if (is_int($value)) {
                $types .= 'i';
            } elseif (is_float($value)) {
                $types .= 'd';
            } else {
                $types .= 's';
            }
        }
        return $types;
    }
}
