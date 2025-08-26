<?php
require 'db.php';

if (isset($_POST['update']) && isset($_POST['update_id']) && is_numeric($_POST['update_id'])) {
    $update_id = intval($_POST['update_id']);
    $update_nombre = trim($_POST['update_nombre']);
    $update_apellido = trim($_POST['update_apellido']);
    $update_telefono = trim($_POST['update_telefono']);
    $update_habitacion = trim($_POST['update_habitacion']);
    $update_fecha_entrada = $_POST['update_fecha_entrada'];
    $update_fecha_salida = $_POST['update_fecha_salida'];
    $update_precio = floatval($_POST['update_precio']);

    // Validaciones básicas
    if (empty($update_nombre) || empty($update_apellido) || empty($update_telefono) || empty($update_habitacion)) {
        header('Location: index.php?mensaje=' . urlencode('Error: Todos los campos son obligatorios'));
        exit;
    }

    // Validar longitud de campos
    if (strlen($update_nombre) > 100 || strlen($update_apellido) > 100) {
        header('Location: index.php?mensaje=' . urlencode('Error: Nombre y apellido no pueden exceder 100 caracteres'));
        exit;
    }

    if (strlen($update_telefono) > 20) {
        header('Location: index.php?mensaje=' . urlencode('Error: El teléfono no puede exceder 20 caracteres'));
        exit;
    }

    if (strlen($update_habitacion) > 50) {
        header('Location: index.php?mensaje=' . urlencode('Error: El nombre de la habitación no puede exceder 50 caracteres'));
        exit;
    }

    // Validar formato de teléfono
    if (!preg_match('/^[\d\s\-\(\)\+]+$/', $update_telefono)) {
        header('Location: index.php?mensaje=' . urlencode('Error: El teléfono contiene caracteres no válidos'));
        exit;
    }

    if ($update_precio <= 0) {
        header('Location: index.php?mensaje=' . urlencode('Error: El precio debe ser mayor a cero'));
        exit;
    }

    // Validar fechas
    if (!$update_fecha_entrada || !$update_fecha_salida) {
        header('Location: index.php?mensaje=' . urlencode('Error: Las fechas son obligatorias'));
        exit;
    }

    if (strtotime($update_fecha_entrada) >= strtotime($update_fecha_salida)) {
        header('Location: index.php?mensaje=' . urlencode('Error: La fecha de entrada debe ser anterior a la de salida'));
        exit;
    }

    // Validar que la reservación no sea muy larga (máximo 365 días)
    $diferencia_dias = (strtotime($update_fecha_salida) - strtotime($update_fecha_entrada)) / (60 * 60 * 24);
    if ($diferencia_dias > 365) {
        header('Location: index.php?mensaje=' . urlencode('Error: La reservación no puede ser mayor a 1 año'));
        exit;
    }

    // Verificar que la reservación existe
    $check_exists = $conn->prepare("SELECT id FROM reservaciones WHERE id = ?");
    if (!$check_exists) {
        header('Location: index.php?mensaje=' . urlencode('Error en la preparación de la consulta'));
        exit;
    }

    $check_exists->bind_param("i", $update_id);
    $check_exists->execute();
    $result = $check_exists->get_result();

    if ($result->num_rows == 0) {
        $check_exists->close();
        header('Location: index.php?mensaje=' . urlencode('Error: La reservación no existe'));
        exit;
    }
    $check_exists->close();

    // Verificar disponibilidad de habitación (excluyendo la reservación actual)
    $check_availability = $conn->prepare(
        "SELECT id FROM reservaciones 
         WHERE habitacion = ? 
         AND id != ?
         AND (
             (fecha_entrada <= ? AND fecha_salida > ?) OR
             (fecha_entrada < ? AND fecha_salida >= ?) OR
             (fecha_entrada >= ? AND fecha_salida <= ?)
         )"
    );

    if (!$check_availability) {
        header('Location: index.php?mensaje=' . urlencode('Error en la preparación de la consulta de disponibilidad'));
        exit;
    }

    $check_availability->bind_param("sissssss", 
        $update_habitacion, 
        $update_id,
        $update_fecha_entrada, $update_fecha_entrada,
        $update_fecha_salida, $update_fecha_salida,
        $update_fecha_entrada, $update_fecha_salida
    );

    $check_availability->execute();
    $availability_result = $check_availability->get_result();

    if ($availability_result->num_rows > 0) {
        $check_availability->close();
        header('Location: index.php?mensaje=' . urlencode('Error: La habitación no está disponible en esas fechas'));
        exit;
    }
    $check_availability->close();

    // Actualizar la reservación usando prepared statement
    $update_stmt = $conn->prepare("UPDATE reservaciones SET 
                    nombre = ?, 
                    apellido = ?, 
                    telefono = ?, 
                    habitacion = ?, 
                    fecha_entrada = ?, 
                    fecha_salida = ?, 
                    precio = ?
                    WHERE id = ?");

    if (!$update_stmt) {
        header('Location: index.php?mensaje=' . urlencode('Error en la preparación de la consulta de actualización'));
        exit;
    }

    $update_stmt->bind_param("sssssdi", 
        $update_nombre, 
        $update_apellido, 
        $update_telefono, 
        $update_habitacion, 
        $update_fecha_entrada, 
        $update_fecha_salida, 
        $update_precio,
        $update_id
    );

    if ($update_stmt->execute()) {
        $update_stmt->close();
        header("Location: index.php?mensaje=" . urlencode("Reservación actualizada exitosamente"));
    } else {
        $update_stmt->close();
        header("Location: index.php?mensaje=" . urlencode("Error al actualizar la reservación: " . $conn->error));
    }
} else {
    header("Location: index.php?mensaje=" . urlencode("Datos de actualización inválidos"));
}

mysqli_close($conn);
?>