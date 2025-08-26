<?php
require 'db.php';

$consulta_inventario = mysqli_query($conn, "SELECT * FROM inventario ORDER BY fecha_entrada DESC");

$total_items = 0;
$valor_total = 0;
$stock_bajo = 0;

if (mysqli_num_rows($consulta_inventario) > 0) {
    while ($row = mysqli_fetch_assoc($consulta_inventario)) {
        // Escapar datos para evitar problemas con comillas
        $nombre = htmlspecialchars($row['nombre']);
        $serie = htmlspecialchars($row['serie']);
        $observaciones = htmlspecialchars($row['observaciones']);
        $cantidad = intval($row['cantidad']);
        $precio = floatval($row['precio']);
        $valor_item = $cantidad * $precio;
        
        // Calcular estadísticas
        $total_items += $cantidad;
        $valor_total += $valor_item;
        if ($cantidad <= 5 && $cantidad > 0) {
            $stock_bajo++;
        }
        
        // Determinar clase CSS según el stock
        $clase_fila = '';
        if ($cantidad == 0) {
            $clase_fila = 'sin-stock';
        } elseif ($cantidad <= 5) {
            $clase_fila = 'stock-bajo';
        }
        
        $fecha_salida_display = $row['fecha_salida'] ? $row['fecha_salida'] : 'N/A';
        
        echo "<tr class='{$clase_fila}'>
                <td>{$row['id']}</td>
                <td>{$nombre}</td>
                <td>{$serie}</td>
                <td>{$cantidad}</td>
                <td>{$row['fecha_entrada']}</td>
                <td>{$fecha_salida_display}</td>
                <td>$" . number_format($precio, 2) . "</td>
                <td>$" . number_format($valor_item, 2) . "</td>
                <td>{$observaciones}</td>
                <td>
                    <button class='action-btn delete-btn' onclick='eliminarInventario({$row['id']})'>Eliminar</button>
                    <button class='action-btn edit-btn' onclick='mostrarFormularioActualizar({$row['id']}, \"{$nombre}\", \"{$serie}\", \"{$cantidad}\", \"{$row['fecha_entrada']}\", \"{$row['fecha_salida']}\", \"{$precio}\", \"{$observaciones}\")'>Editar</button>
                </td>
            </tr>";
    }
    
    // Agregar scripts para actualizar las estadísticas
    echo "<script>
            document.addEventListener('DOMContentLoaded', function() {
                document.getElementById('totalItems').textContent = '{$total_items}';
                document.getElementById('valorTotal').textContent = '$" . number_format($valor_total, 2) . "';
                document.getElementById('stockBajo').textContent = '{$stock_bajo}';
            });
          </script>";
    
} else {
    echo "<tr><td colspan='10'>No hay items en el inventario.</td></tr>";
    echo "<script>
            document.addEventListener('DOMContentLoaded', function() {
                document.getElementById('totalItems').textContent = '0';
                document.getElementById('valorTotal').textContent = '$0.00';
                document.getElementById('stockBajo').textContent = '0';
            });
          </script>";
}
?>