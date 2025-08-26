<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sistema de Reservaciones - Glamping</title>
    <link rel="stylesheet" href="styles.css">
</head>
<body>
<div class="container">
    <?php if (isset($_GET['mensaje'])): ?>
        <div class="<?php echo (strpos($_GET['mensaje'], 'Error') === 0) ? 'error-message' : 'success-message'; ?>">
            <?php echo htmlspecialchars($_GET['mensaje']); ?>
        </div>
    <?php endif; ?>
    
    <h2>Gestión de Reservaciones - Glamping</h2>
    
    <!-- Estadísticas del negocio -->
    <div class="stats-container">
        <div class="stat-card">
            <h3>Total Reservaciones</h3>
            <p id="totalReservaciones">
                <?php 
                require 'db.php';
                $count_stmt = $conn->prepare("SELECT COUNT(*) as total FROM reservaciones");
                if ($count_stmt) {
                    $count_stmt->execute();
                    $count_result = $count_stmt->get_result();
                    $count_data = $count_result->fetch_assoc();
                    echo $count_data['total'];
                    $count_stmt->close();
                } else {
                    echo "0";
                }
                ?>
            </p>
        </div>
        <div class="stat-card">
            <h3>Ingresos Totales</h3>
            <p id="ingresosTotales">
                <?php 
                $income_stmt = $conn->prepare("SELECT SUM(precio) as total_ingresos FROM reservaciones");
                if ($income_stmt) {
                    $income_stmt->execute();
                    $income_result = $income_stmt->get_result();
                    $income_data = $income_result->fetch_assoc();
                    echo '$' . number_format($income_data['total_ingresos'] ?? 0, 0, ',', '.');
                    $income_stmt->close();
                } else {
                    echo "$0";
                }
                ?>
            </p>
        </div>
        <div class="stat-card">
            <h3>Reservaciones Activas</h3>
            <p id="reservacionesActivas">
                <?php 
                $active_stmt = $conn->prepare("SELECT COUNT(*) as activas FROM reservaciones WHERE fecha_salida >= CURDATE()");
                if ($active_stmt) {
                    $active_stmt->execute();
                    $active_result = $active_stmt->get_result();
                    $active_data = $active_result->fetch_assoc();
                    echo $active_data['activas'];
                    $active_stmt->close();
                } else {
                    echo "0";
                }
                ?>
            </p>
        </div>
    </div>
    
    <h3>Crear Nueva Reservación</h3>
    <form action="create.php" method="POST" onsubmit="return validarFormulario()">
        <input type="text" name="nombre" placeholder="Nombre del huésped" required maxlength="100" pattern="[A-Za-záéíóúñÑ\s]+" title="Solo se permiten letras y espacios">
        <input type="text" name="apellido" placeholder="Apellido del huésped" required maxlength="100" pattern="[A-Za-záéíóúñÑ\s]+" title="Solo se permiten letras y espacios">
        <input type="tel" name="telefono" placeholder="Teléfono (ej: 3001234567)" required maxlength="20" pattern="[\d\s\-\(\)\+]+" title="Solo números, espacios, guiones, paréntesis y símbolo +">
        <input type="text" name="habitacion" placeholder="Habitación/Cabaña (ej: Cabaña A1)" required maxlength="50">
        <input type="date" name="fecha_entrada" required min="<?php echo date('Y-m-d'); ?>" title="Fecha de entrada">
        <input type="date" name="fecha_salida" required title="Fecha de salida">
        <input type="number" name="precio" placeholder="Precio en COP (ej: 350000)" step="1" min="1" max="9999999" required title="Precio en pesos colombianos">
        <button type="submit">Crear Reservación</button>
    </form>

    <h3>Reservaciones Existentes</h3>
    <div class="table-container">
        <table>
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Huésped</th>
                    <th>Teléfono</th>
                    <th>Habitación</th>
                    <th>Check-in</th>
                    <th>Check-out</th>
                    <th>Precio</th>
                    <th>Estado</th>
                    <th>Acciones</th>
                </tr>
            </thead>
            <tbody>
                <?php include 'read.php'; ?>
            </tbody>
        </table>
    </div>
</div>

<!-- Modal para actualizar reservación -->
<div id="updateModal" class="update-form-overlay" style="display: none;">
    <div class="update-form-container">
        <h3>Actualizar Reservación</h3>
        <form id="updateForm" action="update.php" method="POST" onsubmit="return validarFormularioActualizar()">
            <input type="hidden" name="update_id" id="update_id">
            <input type="text" name="update_nombre" id="update_nombre" placeholder="Nombre" required maxlength="100" pattern="[A-Za-záéíóúñÑ\s]+" title="Solo se permiten letras y espacios">
            <input type="text" name="update_apellido" id="update_apellido" placeholder="Apellido" required maxlength="100" pattern="[A-Za-záéíóúñÑ\s]+" title="Solo se permiten letras y espacios">
            <input type="tel" name="update_telefono" id="update_telefono" placeholder="Teléfono" required maxlength="20" pattern="[\d\s\-\(\)\+]+" title="Solo números, espacios, guiones, paréntesis y símbolo +">
            <input type="text" name="update_habitacion" id="update_habitacion" placeholder="Habitación" required maxlength="50">
            <input type="date" name="update_fecha_entrada" id="update_fecha_entrada" required title="Fecha de entrada">
            <input type="date" name="update_fecha_salida" id="update_fecha_salida" required title="Fecha de salida">
            <input type="number" name="update_precio" id="update_precio" placeholder="Precio" step="1" min="1" max="9999999" required title="Precio en pesos colombianos">
            
            <div class="update-form-buttons">
                <button type="submit" name="update">Actualizar</button>
                <button type="button" onclick="cerrarFormularioActualizar()">Cancelar</button>
            </div>
        </form>
    </div>
</div>

<script src="script.js"></script>
</body>
</html>