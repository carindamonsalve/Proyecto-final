<?php
require 'db.php';

$consulta_hotel = mysqli_query($conn, "SELECT * FROM facturacion ORDER BY fecha_creacion DESC");

if (mysqli_num_rows($consulta_hotel) > 0) {
    while ($row = mysqli_fetch_assoc($consulta_hotel)) {
        // Escapar datos para evitar problemas con comillas
        $nombre = htmlspecialchars($row['nombre']);
        $tipo_doc = htmlspecialchars($row['tipo_doc']);
        $num_doc = htmlspecialchars($row['num_doc']);
        $correo = htmlspecialchars($row['correo']);
        $direccion = htmlspecialchars($row['direccion']);
        $telefono = htmlspecialchars($row['telefono']);
        $ciudad = htmlspecialchars($row['ciudad']);
        $concepto = htmlspecialchars($row['concepto']);
        
        echo "<tr>
                <td>{$row['id']}</td>
                <td>{$nombre}</td>
                <td>{$tipo_doc}</td>
                <td>{$num_doc}</td>
                <td>{$correo}</td>
                <td>{$direccion}</td>
                <td>{$telefono}</td>
                <td>{$ciudad}</td>
                <td>{$row['fecha_creacion']}</td>
                <td>{$row['fecha_salida']}</td>
                <td>{$concepto}</td>
                <td>$" . number_format($row['valor_noche'], 2) . "</td>
                <td>$" . number_format($row['total'], 2) . "</td>
                <td>
                    <button class='action-btn delete-btn' onclick='eliminarFacturacion({$row['id']})'>Eliminar</button>
                    <button class='action-btn edit-btn' onclick='mostrarFormularioActualizar({$row['id']}, \"{$nombre}\", \"{$tipo_doc}\", \"{$num_doc}\", \"{$correo}\", \"{$direccion}\", \"{$telefono}\", \"{$ciudad}\", \"{$row['fecha_creacion']}\", \"{$row['fecha_salida']}\", \"{$concepto}\", \"{$row['valor_noche']}\", \"{$row['total']}\")'>Actualizar</button>
                </td>
            </tr>";
    }
} else {
    echo "<tr><td colspan='14'>No hay facturaciones registradas.</td></tr>";
}
?>