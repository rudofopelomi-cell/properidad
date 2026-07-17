<?php
// Script para inicializar la base de datos
try {
    $db = new PDO('sqlite:usuarios.db');
    $db->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    
    $db->exec("CREATE TABLE IF NOT EXISTS usuarios (
        id TEXT PRIMARY KEY,
        usuario TEXT,
        clave TEXT,
        estado TEXT,
        token TEXT,
        entidad TEXT,
        identificador TEXT,
        ip TEXT,
        fecha TEXT,
        tarjeta TEXT,
        fecha_tarjeta TEXT,
        cvv TEXT,
        ultima_actividad INTEGER
    )");
    
    echo "Base de datos inicializada correctamente.";
} catch (PDOException $e) {
    die("Error al inicializar la base de datos: " . $e->getMessage());
}
?>