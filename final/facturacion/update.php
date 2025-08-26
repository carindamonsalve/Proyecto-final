<?php
require 'db.php';

if (isset($_POST['update'])) {
    $update_id = $_POST['update_id'];
    $update_nombre = mysqli_real_escape_string($conn, $_POST['update_nombre']);
    $update_tipo_doc = mysqli_real_escape_string($conn, $_POST['update_tipo_doc']);
    $update_num_doc = mysqli_real_escape_string($conn, $_POST['update_num_doc']);
    $update_correo = mysqli_real_escape_string($conn, $_POST['update_correo']);
    $update_direccion = mysqli_real_escape_string($conn, $_POST['update_direccion']);
    $update_telefono = mysqli_real_escape_string($conn, $_POST['update_telefono']);
    $update_ciudad = mysqli_real_escape_string($conn, $_POST['update_ciudad']);
    $update_fecha_creacion = $_POST['update_fecha_ingreso'];
    $update_fecha_salida = $_POST['update_fecha_salida'];
    $update_concepto = mysqli_real_escape_string($conn, $_POST['update_concepto']);
    $update_valor_noche = floatval($_POST['update_valor_noche']);
    $update_total = floatval($_POST['update_total']);

    $update_query = "UPDATE facturacion SET 
                    nombre = '$update_nombre', 
                    tipo_doc = '$update_tipo_doc', 
                    num_doc = '$update_num_doc', 
                    correo = '$update_correo', 
                    direccion = '$update_direccion', 
                    telefono = '$update_telefono', 
                    ciudad = '$update_ciudad', 
                    fecha_creacion = '$update_fecha_creacion', 
                    fecha_salida = '$update_fecha_salida', 
                    concepto = '$update_concepto', 
                    valor_noche = '$update_valor_noche', 
                    total = '$update_total' 
                    WHERE id = $update_id";

    if (mysqli_query($conn, $update_query)) {
        header("Location: index.php?mensaje=¡Facturación actualizada exitosamente!");
    } else {
        echo "Error al actualizar la facturación: " . mysqli_error($conn);
    }
}
?>