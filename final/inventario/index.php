<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sistema de Inventario - Glamping</title>
    <link rel="stylesheet" href="styles.css">
</head>
<body>
<div class="container">
    <?php if (isset($_GET['mensaje'])): ?>
        <div class="success-message">
            <?php echo htmlspecialchars($_GET['mensaje']); ?>
        </div>
    <?php endif; ?>
    
    <h2>Gestión de Inventario</h2>
    
    <div class="stats-container">
        <div class="stat-card">
            <h3>Total Items</h3>
            <p id="totalItems">-</p>
        </div>
        <div class="stat-card">
            <h3>Valor Total</h3>
            <p id="valorTotal">-</p>
        </div>
        
    </div>
    
    <h3>Agregar Nuevo Item</h3>
    <form action="create.php" method="POST" onsubmit="return validarFormulario()">
        <input type="text" name="nombre" placeholder="Nombre del producto" required>
        <input type="text" name="serie" placeholder="Número de serie" required>
        <input type="number" name="cantidad" placeholder="Cantidad" min="0" required>
        <input type="date" name="fecha_entrada" required>
        <input type="date" name="fecha_salida" placeholder="Fecha de salida (opcional)">
        <input type="number" name="precio" placeholder="Precio en COP" step="0.01" min="0" required>
        <textarea name="observaciones" placeholder="Observaciones" rows="2" required></textarea>
        <button type="submit">Agregar al Inventario</button>
    </form>

    <h3>Inventario Actual</h3>
    <div class="table-container">
        <table>
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Nombre</th>
                    <th>Serie</th>
                    <th>Cantidad</th>
                    <th>Fecha Entrada</th>
                    <th>Fecha Salida</th>
                    <th>Precio Unitario</th>
                    <th>Valor Total</th>
                    <th>Observaciones</th>
                    <th>Acciones</th>
                </tr>
            </thead>
            <tbody>
                <?php include 'read.php'; ?>
            </tbody>
        </table>
    </div>
</div>
<script src="script.js"></script>
</body>
</html>