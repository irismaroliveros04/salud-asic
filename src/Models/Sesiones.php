<?php

namespace SaludAsic\Models;

class Sesiones extends Model
{
    protected $tabla = 'sesiones_educativas';

    public function totalSesiones()
    {
        $sql = "SELECT COUNT(*) AS total FROM {$this->tabla}";
        $resultado = $this->conn->query($sql);
        $fila = $resultado->fetch_assoc();
        return $fila['total'] ?? 0;
    }


    /**
     *  Verifica si ya existe una sesión educativa con el mismo programa y fecha
     */
    public function existeSesion($programa_salud, $fecha_actividad, $id = null)
    {
        $sql = "SELECT * FROM {$this->tabla} WHERE programa_salud = ? AND fecha_actividad = ?";
        $types = "ss";
        $params = [$programa_salud, $fecha_actividad];

        // Si es actualización, excluye el registro actual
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
        $sql = "SELECT * FROM {$this->tabla} ORDER BY fecha_actividad DESC";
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

    public function obtenerSesionesPorFecha($fecha = null)
    {
        $sql = "SELECT * FROM sesiones_educativas";
        if ($fecha) {
            $sql .= " WHERE fecha_actividad = ?";
            $stmt = $this->conn->prepare($sql);
            $stmt->bind_param('s', $fecha);
            $stmt->execute();
            $resultado = $stmt->get_result();
            return $resultado->fetch_all(MYSQLI_ASSOC);
        } else {
            $resultado = $this->conn->query($sql);
            return $resultado->fetch_all(MYSQLI_ASSOC);
        }
    }

    public function cancelarSesion($id, $motivo)
    {
        // Usamos el estilo MySQLi que ya maneja tu clase
        // Nota: He mantenido el CONCAT en la descripción por si no has creado la columna de motivo aún.
        $sql = "UPDATE {$this->tabla} SET 
            estado = 'cancelada', 
            descripcion_actividad = CONCAT(descripcion_actividad, ' (MOTIVO: ', ?, ')') 
            WHERE {$this->pk} = ?";

        $stmt = $this->conn->prepare($sql);

        // "si" significa: string (motivo) e integer (id)
        $stmt->bind_param("si", $motivo, $id);

        return $stmt->execute();
    }

    public function cambiarEstado($id, $estado)
    {
        if ($estado === 'programada') {
            // Al reactivar, quitamos la parte de " (MOTIVO: ...)" de la descripción
            // SUBSTRING_INDEX toma todo lo que está antes de " (MOTIVO: "
            $sql = "UPDATE {$this->tabla} SET 
                estado = ?, 
                descripcion_actividad = SUBSTRING_INDEX(descripcion_actividad, ' (MOTIVO:', 1) 
                WHERE {$this->pk} = ?";
        } else {
            $sql = "UPDATE {$this->tabla} SET estado = ? WHERE {$this->pk} = ?";
        }

        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("si", $estado, $id);

        return $stmt->execute();
    }
}
