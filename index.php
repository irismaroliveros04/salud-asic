

<?php


header("Cache-Control: no-store, no-cache, must-revalidate, max-age=0");
header("Pragma: no-cache");
header("Expires: Sat, 26 Jul 1997 05:00:00 GMT");



require __DIR__ . '/vendor/autoload.php';



session_start();

function html(string $text)
{
    return htmlspecialchars($text ?? '', ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

function assets($ruta)
{
    return "/assets/" . $ruta;
}

function roles()
{
    return [
        'coordinador' => 'Coordinador(a)',
        'jefe' => 'Jefe(a) de Programas',
        'doctor' => 'Doctor(a) en Jefe'
    ];
}

function permisosPorRol()
{
    return [
        'coordinador' => [
            'censo',
            'medicamentos',
            'programas',
            'sesiones',
        ],

        'doctor' => [
            'usuarios',
            'historial',
            'censo',
            'medicamentos',
            'programas',
            'sesiones',
            'pacientes',
        ],

        'jefe' => [
            'censo',
            'medicamentos',
            'programas',
            'sesiones',
            'pacientes',
            'historial',
        ],
    ];
}

function normalizarRol($rolBD)
{
    if (!$rolBD) {
        return '';
    }

    $rol = strtolower(trim($rolBD));

    return match (true) {
        str_contains($rol, 'doctor')      => 'doctor',
        str_contains($rol, 'coordinador') => 'coordinador',
        str_contains($rol, 'jefe')        => 'jefe',
        default                           => ''
    };
}

function tienePermiso(string $modulo): bool
{
    if (!isset($_SESSION['rol'])) {
        return false;
    }

    $rol = normalizarRol($_SESSION['rol']);
    $permisos = permisosPorRol();

    return in_array($modulo, $permisos[$rol] ?? []);
}



    function nombreRol($rol)
    {
        return match ($rol) {
            'coordinador' => 'Coordinador(a)',
            'jefe' => 'Jefe(a) de Programas' , 
            'doctor' => 'Doctor(a) en Jefe' , 
            default => $rol
        };
        
    }

    function formatoFecha ($timestamp)
    {
        $dt = new DateTime($timestamp);
        return $dt->format('d/m/Y h:i A');
    }

require __DIR__ . '/rutas.php';





