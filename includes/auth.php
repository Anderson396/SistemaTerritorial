<?php
/**
 * Authentication functions - Updated to include config credentials
 */

function login($usuario, $clave) {
    global $db;
    
    // Include config file to access credentials - fixed path
    $config_path = __DIR__ . '/../attached_assets/config.php';
    if (file_exists($config_path)) {
        require_once $config_path;
    } else {
        error_log("Config file not found: " . $config_path);
        return false;
    }
    
    // Ensure database connection is available
    if (!isset($db)) {
        // Try to initialize database connection if not available
        require_once __DIR__ . '/../config/database.php';
        $db = conectar();
        if (!$db) {
            error_log("Database connection failed in auth.php");
            return false;
        }
    }
    
    // First check against config credentials
    if ($usuario === $USUARIO_APP && $clave === $CLAVE_APP) {
        // Config credentials match - create admin session
        $_SESSION['loggedin'] = true;
        $_SESSION['usuario'] = $USUARIO_APP;
        $_SESSION['esAdmin'] = true;
        $_SESSION['esUsuario'] = false;
        $_SESSION['idPersona'] = 0; // No ID in database for config user
        $_SESSION['nombreCompleto'] = 'Administrador del Sistema';
        $_SESSION['departamentoLabora'] = null;
        return true;
    }
    
    // If config credentials don't match, check database users
    $sql = "SELECT p.*, r.nombre_rol FROM persona p 
            LEFT JOIN rol r ON p.id_rol = r.id_rol 
            WHERE p.correo_persona = ?";
    
    $usuario_db = obtenerUno($db, $sql, [$usuario]);
    
   if ($usuario_db && isset($usuario_db['clave_persona']) && password_verify($clave, $usuario_db['clave_persona'])) {
        $_SESSION['loggedin'] = true;
        $_SESSION['usuario'] = $usuario_db['correo_persona'];
        $_SESSION['esAdmin'] = (strtolower($usuario_db['nombre_rol']) === 'administrador');
        $_SESSION['esUsuario'] = !$_SESSION['esAdmin'];
        $_SESSION['idPersona'] = $usuario_db['id_persona'];
        $_SESSION['nombreCompleto'] = $usuario_db['nombre_persona'] . ' ' . $usuario_db['apellido_persona'];
        $_SESSION['departamentoLabora'] = $usuario_db['id_departamento_labora'];
        return true;
    }
    
    return false;
}

function logout() {
    $_SESSION = array();
    
    if (ini_get("session.use_cookies")) {
        $params = session_get_cookie_params();
        setcookie(session_name(), '', time() - 42000,
            $params["path"], $params["domain"],
            $params["secure"], $params["httponly"]
        );
    }
    
    session_destroy();
}

function isLoggedIn() {
    return isset($_SESSION['loggedin']) && $_SESSION['loggedin'] === true;
}

function isAdmin() {
    return isLoggedIn() && isset($_SESSION['esAdmin']) && $_SESSION['esAdmin'] === true;
}

function isUser() {
    return isLoggedIn() && isset($_SESSION['esUsuario']) && $_SESSION['esUsuario'] === true;
}

function requireLogin() {
    if (!isLoggedIn()) {
        redirect('./?contenido=login');
    }
}

function requireAdmin() {
    if (!isAdmin()) {
        redirect('./?contenido=dashboard');
    }
}

function getCurrentUser() {
    if (!isLoggedIn()) return null;
    
    return [
        'id' => $_SESSION['idPersona'] ?? 0,
        'usuario' => $_SESSION['usuario'] ?? '',
        'nombre' => $_SESSION['nombreCompleto'] ?? '',
        'es_admin' => $_SESSION['esAdmin'] ?? false,
        'es_usuario' => $_SESSION['esUsuario'] ?? false,
        'departamento_labora' => $_SESSION['departamentoLabora'] ?? null
    ];
}
?>
