<?php

// Archivo con todas las funciones para el CRUD de reservaciones de hotel (optimizado para no duplicar registros)

/* Conexión a la base de datos */
function conectarDB() {
    $host = "localhost";      
    $usuario = "root";         
    $baseDatos = "hotel";     

    $conexion = new mysqli($host, $usuario, $password, $baseDatos);

    if ($conexion->connect_error) {
        die("Conexión fallida: " . $conexion->connect_error);
    }

    return $conexion;
}

/* Crear nueva reservación */
function crearReservacion($nombreCliente, $habitacion, $fechaEntrada, $fechaSalida) {
    $conexion = conectarDB();

    $stmt = $conexion->prepare("INSERT INTO reservaciones (nombreCliente, habitacion, fechaEntrada, fechaSalida, activo) VALUES (?, ?, ?, ?, 1)");
    $stmt->bind_param("ssss", $nombreCliente, $habitacion, $fechaEntrada, $fechaSalida);

    $resultado = $stmt->execute();
    $stmt->close();
    $conexion->close();

    return $resultado;
}

/* Editar reservación existente */
function editarReservacion($id, $nombreCliente, $habitacion, $fechaEntrada, $fechaSalida) {
    $conexion = conectarDB();

    $stmt = $conexion->prepare("UPDATE reservaciones SET nombreCliente=?, habitacion=?, fechaEntrada=?, fechaSalida=? WHERE id=?");
    $stmt->bind_param("ssssi", $nombreCliente, $habitacion, $fechaEntrada, $fechaSalida, $id);

    $resultado = $stmt->execute();
    $stmt->close();
    $conexion->close();

    return $resultado;
}

/* Eliminar reservación (marcar como inactiva) */
function eliminarReservacion($id) {
    $conexion = conectarDB();

    // Optimización: no borramos físicamente, solo cambiamos estado
    $stmt = $conexion->prepare("UPDATE reservaciones SET activo=0 WHERE id=?");
    $stmt->bind_param("i", $id);

    $resultado = $stmt->execute();
    $stmt->close();
    $conexion->close();

    return $resultado;
}

/* Recuperar reservación eliminada*/
function recuperarReservacion($id) {
    $conexion = conectarDB();

    $stmt = $conexion->prepare("UPDATE reservaciones SET activo=1 WHERE id=?");
    $stmt->bind_param("i", $id);

    $resultado = $stmt->execute();
    $stmt->close();
    $conexion->close();

    return $resultado;
}

/* Listar reservaciones activas*/
function listarReservaciones() {
    $conexion = conectarDB();

    $resultado = $conexion->query("SELECT * FROM reservaciones WHERE activo=1 ORDER BY fechaEntrada ASC");

    $reservaciones = [];
    while ($fila = $resultado->fetch_assoc()) {
        $reservaciones[] = $fila;
    }

    $conexion->close();
    return $reservaciones;
}

/* Listar reservaciones eliminadas (papelera)*/
function listarReservacionesEliminadas() {
    $conexion = conectarDB();

    $resultado = $conexion->query("SELECT * FROM reservaciones WHERE activo=0 ORDER BY fechaEntrada ASC");

    $reservaciones = [];
    while ($fila = $resultado->fetch_assoc()) {
        $reservaciones[] = $fila;
    }

    $conexion->close();
    return $reservaciones;
}
?>
