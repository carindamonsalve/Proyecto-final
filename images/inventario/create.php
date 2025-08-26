
<?php
// Archivo: create.php
require 'db.php'; // Incluir conexión a la base de datos

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // Sanitizar los datos del formulario
    $nombre = mysqli_real_escape_string($conn, $_POST['nombre']);
    $serie = mysqli_real_escape_string($conn, $_POST['serie']);
    $cantidad = floatval($_POST['cantidad']);
    $fecha_entrada = $_POST['fecha_entrada'];
    $fecha_salida = $_POST['fecha_salida'];
    $precio = floatval($_POST['precio']);
    $observaciones = mysqli_real_escape_string($conn, $_POST['observaciones']);

    // Consulta SQL para insertar los datos
    $sql = "INSERT INTO inventario (nombre, serie, cantidad, fecha_entrada, fecha_salida, precio, observaciones) 
            VALUES ('$nombre', '$serie', '$cantidad', '$fecha_entrada', '$fecha_salida', '$precio', '$observaciones')";

    // Ejecutar la consulta
    if (mysqli_query($conn, $sql)) {
        echo json_encode(['status' => 'success', 'message' => 'Inventario registrado exitosamente']);
        header('Location: index.php?mensaje=Inventario registrada exitosamente');
    } else {
        echo json_encode(['status' => 'error', 'message' => 'Error al registrar: ' . mysqli_error($conn)]);
    }
}

// Cerrar la conexión
mysqli_close($conn);
?>