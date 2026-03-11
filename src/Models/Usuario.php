<?php 

namespace SaludAsic\Models;


class Usuario extends Model 
{
        protected $tabla = 'usuarios';
        protected $columnas = [
            'cedula', 
            'nombre',
            'apellido', 
            'telefono',
            'correo', 
            'clave', 
            'rol',
        ];

    public function totalUsuarios()
{
    $sql = "SELECT COUNT(*) AS total FROM {$this->tabla}";
    $resultado = $this->conn->query($sql);
    $fila = $resultado->fetch_assoc();
    return $fila['total'] ?? 0;
}

    public function autenticar($correo, $clave){

         $stmt = $this->conn->prepare("SELECT * FROM usuarios WHERE estado = 'activo' AND correo = ?");
        $stmt->bind_param("s", $correo);
        $stmt->execute();
        $resultado = $stmt->get_result();


//si el usuario no existe, vamos a devolver un error con:

        if ($resultado->num_rows === 0) {
            return [
                'usuario' => null,
                'error' => 'Correo no registrado.'
            ];
        }
        //Despues, si el usuario existe, vamos a guardarlo en $usuario con:

        $usuario = $resultado->fetch_assoc();

//Y vamos a comprobar si la contraseña en $clave es igual a la contraseña del usuario en $usuario['clave'] con:


        if (!password_verify($clave, $usuario['clave'])) {
            return [
                'usuario' => null,
                'error' => 'Contraseña incorrecta.'
            ];
        }


//si la clave no coincide, devolvemos un error
$rol = trim($usuario['rol']);         // quitar espacios
$rol = ucwords(strtolower($rol));     // normalizar mayúsculas/minúsculas

$_SESSION['usuario_id']     = $usuario['id'];
$_SESSION['usuario_nombre'] = $usuario['nombre'];
$_SESSION['rol']            = $rol; // 👈 Este es el que vamos a usar

        return [
            'usuario' => $usuario,
            'error' => null
        ];
    }

    public function correoExiste($correo, $id = null)
    {
        $sql = "SELECT * FROM usuarios WHERE correo = ?";
        $types = "s";
        $params = [$correo];

        if ($id !== null) {
            $sql .= " AND " . $this->pk . " != ?";
            $types .= "i";
            $params[] = $id;
        }

        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param($types, ...$params);
        $stmt->execute();
        $resultado = $stmt->get_result();

        return $resultado->num_rows > 0;
    }


     public function cedulaExiste($cedula, $id = null)
    {
        $sql = "SELECT * FROM usuarios WHERE cedula = ?";
        $types = "s";
        $params = [$cedula];

        if ($id !== null) {
            $sql .= " AND " . $this->pk . " != ?";
            $types .= "i";
            $params[] = $id;
        }

        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param($types, ...$params);
        $stmt->execute();
        $resultado = $stmt->get_result();

        return $resultado->num_rows > 0;
    }


    public function telefonoExiste($telefono, $id = null)
{
    $sql = "SELECT * FROM usuarios WHERE telefono = ?";
    $types = "s"; 
    $params = [$telefono];

    if ($id !== null) {
        $sql .= " AND " . $this->pk . " != ?";
        $types .= "i"; 
        $params[] = $id;
    }

    $stmt = $this->conn->prepare($sql);
    $stmt->bind_param($types, ...$params);
    $stmt->execute();
    $resultado = $stmt->get_result();

    return $resultado->num_rows > 0;
}

public function todosConFiltros($filtros = [])
{
    $sql = "SELECT * FROM usuarios WHERE 1=1";
    $types = "";
    $values = [];

    // Filtro por rol
    if (!empty($filtros['rol'])) {
        $sql .= " AND rol = ?";
        $types .= "s";
        $values[] = $filtros['rol'];
    }

    // Filtro por estado
    if (!empty($filtros['estado'])) {
        $sql .= " AND estado = ?";
        $types .= "s";
        $values[] = $filtros['estado'];
    }

    // Filtro por rango de fechas de registro
    if (!empty($filtros['fecha_inicio']) && !empty($filtros['fecha_fin'])) {
        $sql .= " AND DATE(creado_en) BETWEEN ? AND ?";
        $types .= "ss";
        $values[] = $filtros['fecha_inicio'];
        $values[] = $filtros['fecha_fin'];
    }

    $sql .= " ORDER BY creado_en DESC";

    $stmt = $this->conn->prepare($sql);

    if (!empty($values)) {
        $stmt->bind_param($types, ...$values);
    }

    $stmt->execute();
    $resultado = $stmt->get_result();

    return $resultado->fetch_all(MYSQLI_ASSOC);
}

public function getUsuarioById($id) {
    // Añadimos 'rol' a la consulta para que se pueda mostrar en la vista
    $stmt = $this->conn->prepare("SELECT cedula, nombre, apellido, telefono, correo, rol FROM {$this->tabla} WHERE id=?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $resultado = $stmt->get_result();
    return $resultado->fetch_assoc();
}


public function actualizarPerfil($id, $datos) {
    $cedula   = trim($datos['cedula']);
    $telefono = trim($datos['telefono']);
    // ... resto de variables ...

    // 1. Validar Cédula Duplicada
    if ($this->cedulaExiste($cedula, $id)) {
        return "error_cedula";
    }

    // 2. Validar Teléfono Duplicado
    if ($this->telefonoExiste($telefono, $id)) {
        return "error_telefono";
    }

    // Si pasa las validaciones, procedemos al UPDATE
    if (!empty($datos['clave'])) {
        $clave_hash = password_hash($datos['clave'], PASSWORD_DEFAULT);
        $stmt = $this->conn->prepare("UPDATE {$this->tabla} SET cedula=?, nombre=?, apellido=?, telefono=?, correo=?, clave=? WHERE id=?");
        $stmt->bind_param("ssssssi", $cedula, $datos['nombre'], $datos['apellido'], $telefono, $datos['correo'], $clave_hash, $id);
    } else {
        $stmt = $this->conn->prepare("UPDATE {$this->tabla} SET cedula=?, nombre=?, apellido=?, telefono=?, correo=? WHERE id=?");
        $stmt->bind_param("sssssi", $cedula, $datos['nombre'], $datos['apellido'], $telefono, $datos['correo'], $id);
    }

    return $stmt->execute() ? "ok" : "error_db";
}
}








