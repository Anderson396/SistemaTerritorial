<?php
require_once 'config.php';

function conectar() {
    global $DATABASE_CONFIG;
    
    try {
        $dsn = "pgsql:host={$DATABASE_CONFIG['host']};port={$DATABASE_CONFIG['port']};dbname={$DATABASE_CONFIG['database']}";
        $pdo = new PDO($dsn, $DATABASE_CONFIG['username'], $DATABASE_CONFIG['password'], [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES => false,
        ]);
        
        return $pdo;
    } catch (PDOException $e) {
        if (DEVELOPMENT_MODE) {
            die("Error de conexión: " . $e->getMessage());
        } else {
            die("Error de conexión a la base de datos");
        }
    }
}

function ejecutar($conexion, $sql, $parametros = []) {
    try {
        $stmt = $conexion->prepare($sql);
        $result = $stmt->execute($parametros);
        return $result;
    } catch (PDOException $e) {
        if (DEVELOPMENT_MODE) {
            error_log("Error SQL: " . $e->getMessage() . " - Query: " . $sql);
        }
        return false;
    }
}

function consultar($conexion, $sql, $parametros = []) {
    try {
        $stmt = $conexion->prepare($sql);
        $stmt->execute($parametros);
        return $stmt->fetchAll();
    } catch (PDOException $e) {
        if (DEVELOPMENT_MODE) {
            error_log("Error SQL: " . $e->getMessage() . " - Query: " . $sql);
        }
        return [];
    }
}

function obtenerUno($conexion, $sql, $parametros = []) {
    try {
        $stmt = $conexion->prepare($sql);
        $stmt->execute($parametros);
        return $stmt->fetch();
    } catch (PDOException $e) {
        if (DEVELOPMENT_MODE) {
            error_log("Error SQL: " . $e->getMessage() . " - Query: " . $sql);
        }
        return null;
    }
}

function ultimoId($conexion) {
    try {
        return $conexion->lastInsertId();
    } catch (PDOException $e) {
        return null;
    }
}
?>
