<?php
require 'db.php';

$stmt = $conn->prepare("SELECT id, nombre, apellido, telefono, habitacion, fecha_entrada, fecha_salida, precio FROM reservaciones ORDER BY fecha_entrada DESC");

if (!$stmt) {
    echo "<tr><td colspan='9' class='text-center'>Error al preparar la consulta.</td></tr>";
    mysqli_close($conn);
    exit;
}

$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
        
        // Determinar el estado de la reservación
        $fecha_actual = date('Y-m-d');
        $fecha_entrada = $row['fecha_entrada'];
        $fecha_salida = $row['fecha_salida'];
        
        if ($fecha_actual < $fecha_entrada) {
            $estado = "<span class='estado pendiente'>Próxima</span>";
        } elseif ($fecha_actual >= $fecha_entrada && $fecha_actual <= $fecha_salida) {
            $estado = "<span class='estado activa'>Activa</span>";
        } else {
            $estado = "<span class='estado finalizada'>Finalizada</span>";
        }
        
        // Formatear precio
        $precio_formateado = '$' . number_format($row['precio'], 0, ',', '.');
        
        // Escapar datos para JavaScript (prevenir XSS)
        $nombre_js = htmlspecialchars($row['nombre'], ENT_QUOTES, 'UTF-8');
        $apellido_js = htmlspecialchars($row['apellido'], ENT_QUOTES, 'UTF-8');
        $telefono_js = htmlspecialchars($row['telefono'], ENT_QUOTES, 'UTF-8');
        $habitacion_js = htmlspecialchars($row['habitacion'], ENT_QUOTES, 'UTF-8');
        
        echo "<tr>
                <td>" . htmlspecialchars($row['id']) . "</td>
                <td>" . htmlspecialchars($row['nombre'] . ' ' . $row['apellido']) . "</td>
                <td>" . htmlspecialchars($row['telefono']) . "</td>
                <td>" . htmlspecialchars($row['habitacion']) . "</td>
                <td>" . date('d/m/Y', strtotime($row['fecha_entrada'])) . "</td>
                <td>" . date('d/m/Y', strtotime($row['fecha_salida'])) . "</td>
                <td>{$precio_formateado}</td>
                <td>{$estado}</td>
                <td class='action-buttons'>
                    <button class='action-btn edit-btn' onclick='mostrarFormularioActualizar({$row['id']}, \"{$nombre_js}\", \"{$apellido_js}\", \"{$telefono_js}\", \"{$habitacion_js}\", \"{$row['fecha_entrada']}\", \"{$row['fecha_salida']}\", \"{$row['precio']}\")'>Editar</button>
                    <button class='action-btn delete-btn' onclick='eliminarReservacion({$row['id']})'>Eliminar</button>
                </td>
            </tr>";
    }
} else {
    echo "<tr><td colspan='9' class='text-center'>No hay reservaciones registradas.</td></tr>";
}

$stmt->close();
mysqli_close($conn);
?>