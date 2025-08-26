<?php
require 'db.php';

if (isset($_POST['update'])) {
    $update_id = intval($_POST['update_id']);
    $update_nombre = mysqli_real_escape_string($conn, $_POST['update_nombre']);
    $update_serie = mysqli_real_escape_string($conn, $_POST['update_serie']);
    $update_cantidad = intval($_POST['update_cantidad']);
    $update_fecha_entrada = $_POST['update_fecha_entrada'];
    $update_fecha_salida = $_POST['update_fecha_salida'];
    $update_precio = floatval($_POST['update_precio']);
    $update_observaciones = mysqli_real_escape_string($conn, $_POST['update_observaciones']);

    $update_query = "UPDATE inventario SET 
                    nombre = '$update_nombre', 
                    serie = '$update_serie', 
                    cantidad = '$update_cantidad', 
                    fecha_entrada = '$update_fecha_entrada', 
                    fecha_salida = '$update_fecha_salida', 
                    precio = '$update_precio', 
                    observaciones = '$update_observaciones' 
                    WHERE id = $update_id";

    if (mysqli_query($conn, $update_query)) {
        header("Location: index.php?mensaje=¡Inventario actualizado exitosamente!");
    } else {
        echo "Error al actualizar el inventario: " . mysqli_error($conn);
    }
}
?>