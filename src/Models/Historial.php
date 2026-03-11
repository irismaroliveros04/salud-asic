<?php 

namespace SaludAsic\Models;


class Historial extends Model 
{
        protected $tabla = 'historial';
        protected $relaciones = [
                [
                        'tabla' => 'usuarios',
                        'fk' => 'usuario_id',
                        'pk' => 'id',
                ]
                ];

        public function registrarAccion($accion){

             if (!isset($_SESSION['usuario_id']) || empty($accion)) {
return;
       }
         $data = [
            'usuario_id' => $_SESSION['usuario_id'],
            'accion' => $accion,
        ];

        $this->insertar($data);

        }

        public function todos()
    {
        // SQL para hacer SELECT a todos los datos de la tabla
        $sql = "SELECT 
            historial.id as id, 
            historial.usuario_id as usuario_id, 
            historial.accion as accion, 
            historial.fecha as fecha,
            usuarios.nombre as nombre,
            usuarios.apellido as apellido,
            usuarios.cedula as cedula
            FROM " . $this->tabla;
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

    public function todosConFiltros($parametros)
{
    $sql = "
        SELECT h.id, h.accion, h.fecha, u.nombre, u.apellido
        FROM historial h
        INNER JOIN usuarios u ON u.id = h.usuario_id
        WHERE 1=1
    ";

    $types  = "";
    $values = [];

    // 👉 Filtro por rango de fechas
    if (!empty($parametros['fecha_inicio']) && !empty($parametros['fecha_fin'])) {
        $sql .= " AND DATE(h.fecha) BETWEEN ? AND ?";
        $types .= "ss";
        $values[] = $parametros['fecha_inicio'];
        $values[] = $parametros['fecha_fin'];
    }

    $sql .= " ORDER BY h.fecha DESC";

    $stmt = $this->conn->prepare($sql);

    if (!empty($values)) {
        $stmt->bind_param($types, ...$values);
    }

    $stmt->execute();
    $resultado = $stmt->get_result();

    return $resultado->fetch_all(MYSQLI_ASSOC);
}

        
    
}