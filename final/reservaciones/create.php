<?php
require 'db.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // Sanitizar y validar los datos del formulario
    $nombre = trim($_POST['nombre']);
    $apellido = trim($_POST['apellido']);
    $telefono = trim($_POST['telefono']);
    $habitacion = trim($_POST['habitacion']);
    $fecha_entrada = $_POST['fecha_entrada'];
    $fecha_salida = $_POST['fecha_salida'];
    $precio = floatval($_POST['precio']);

    // Validaciones adicionales
    if (empty($nombre) || empty($apellido) || empty($telefono) || empty($habitacion)) {
        header('Location: index.php?mensaje=' . urlencode('Error: Todos los campos son obligatorios'));
        exit;
    }

    // Validar longitud de campos
    if (strlen($nombre) > 100 || strlen($apellido) > 100) {
        header('Location: index.php?mensaje=' . urlencode('Error: Nombre y apellido no pueden exceder 100 caracteres'));
        exit;
    }

    if (strlen($telefono) > 20) {
        header('Location: index.php?mensaje=' . urlencode('Error: El teléfono no puede exceder 20 caracteres'));
        exit;
    }

    if (strlen($habitacion) > 50) {
        header('Location: index.php?mensaje=' . urlencode('Error: El nombre de la habitación no puede exceder 50 caracteres'));
        exit;
    }

    // Validar formato de teléfono
    if (!preg_match('/^[\d\s\-\(\)\+]+$/', $telefono)) {
        header('Location: index.php?mensaje=' . urlencode('Error: El teléfono contiene caracteres no válidos'));
        exit;
    }

    if ($precio <= 0) {
        header('Location: index.php?mensaje=' . urlencode('Error: El precio debe ser mayor a cero'));
        exit;
    }

    // Validar fechas
    if (!$fecha_entrada || !$fecha_salida) {
        header('Location: index.php?mensaje=' . urlencode('Error: Las fechas son obligatorias'));
        exit;
    }

    if (strtotime($fecha_entrada) >= strtotime($fecha_salida)) {
        header('Location: index.php?mensaje=' . urlencode('Error: La fecha de entrada debe ser anterior a la de salida'));
        exit;
    }

    // Validar que las fechas no sean anteriores a hoy
    if (strtotime($fecha_entrada) < strtotime(date('Y-m-d'))) {
        header('Location: index.php?mensaje=' . urlencode('Error: La fecha de entrada no puede ser anterior a hoy'));
        exit;
    }

    // Validar que la reservación no sea muy larga (máximo 365 días)
    $diferencia_dias = (strtotime($fecha_salida) - strtotime($fecha_entrada)) / (60 * 60 * 24);
    if ($diferencia_dias > 365) {
        header('Location: index.php?mensaje=' . urlencode('Error: La reservación no puede ser mayor a 1 año'));
        exit;
    }

    // Verificar disponibilidad de habitación usando prepared statements
    $check_availability = $conn->prepare(
        "SELECT id FROM reservaciones 
         WHERE habitacion = ? 
         AND (
             (fecha_entrada <= ? AND fecha_salida > ?) OR
             (fecha_entrada < ? AND fecha_salida >= ?) OR
             (fecha_entrada >= ? AND fecha_salida <= ?)
         )"
    );
    
    if (!$check_availability) {
        header('Location: index.php?mensaje=' . urlencode('Error en la preparación de la consulta'));
        exit;
    }

    $check_availability->bind_param("sssssss", 
        $habitacion, 
        $fecha_entrada, $fecha_entrada,
        $fecha_salida, $fecha_salida,
        $fecha_entrada, $fecha_salida
    );
    
    $check_availability->execute();
    $result = $check_availability->get_result();

    if ($result->num_rows > 0) {
        $check_availability->close();
        header('Location: index.php?mensaje=' . urlencode('Error: La habitación no está disponible en esas fechas'));
        exit;
    }
    $check_availability->close();

    // Insertar la reservación usando prepared statements
    $stmt = $conn->prepare("INSERT INTO reservaciones (nombre, apellido, telefono, habitacion, fecha_entrada, fecha_salida, precio) VALUES (?, ?, ?, ?, ?, ?, ?)");
    
    if (!$stmt) {
        header('Location: index.php?mensaje=' . urlencode('Error en la preparación de la consulta de inserción'));
        exit;
    }

    $stmt->bind_param("ssssssd", $nombre, $apellido, $telefono, $habitacion, $fecha_entrada, $fecha_salida, $precio);

    if ($stmt->execute()) {
        $stmt->close();
        header('Location: index.php?mensaje=' . urlencode('Reservación creada exitosamente'));
    } else {
        $stmt->close();
        header('Location: index.php?mensaje=' . urlencode('Error al crear la reservación: ' . $conn->error));
    }
} else {
    header('Location: index.php?mensaje=' . urlencode('Acceso no autorizado'));
}

mysqli_close($conn);
?>