<?php
require 'db.php';

if (isset($_GET['delete_id']) && is_numeric($_GET['delete_id'])) {
    $delete_id = intval($_GET['delete_id']);
    
    // Verificar que la reservación existe usando prepared statement
    $check_stmt = $conn->prepare("SELECT id FROM reservaciones WHERE id = ?");
    if (!$check_stmt) {
        header("Location: index.php?mensaje=" . urlencode("Error en la preparación de la consulta"));
        exit;
    }

    $check_stmt->bind_param("i", $delete_id);
    $check_stmt->execute();
    $result = $check_stmt->get_result();
    
    if ($result->num_rows == 0) {
        $check_stmt->close();
        header("Location: index.php?mensaje=" . urlencode("Error: La reservación no existe"));
        exit;
    }
    $check_stmt->close();
    
    // Eliminar la reservación usando prepared statement
    $delete_stmt = $conn->prepare("DELETE FROM reservaciones WHERE id = ?");
    if (!$delete_stmt) {
        header("Location: index.php?mensaje=" . urlencode("Error en la preparación de la consulta de eliminación"));
        exit;
    }

    $delete_stmt->bind_param("i", $delete_id);

    if ($delete_stmt->execute()) {
        $delete_stmt->close();
        header("Location: index.php?mensaje=" . urlencode("Reservación eliminada exitosamente"));
    } else {
        $delete_stmt->close();
        header("Location: index.php?mensaje=" . urlencode("Error al eliminar la reservación"));
    }
} else {
    header("Location: index.php?mensaje=" . urlencode("ID de reservación inválido"));
}

mysqli_close($conn);
?>