<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>CRUD de Facturación - Glamping</title>
    <link rel="stylesheet" href="styles.css">
</head>
<body>
<div class="container">
    <?php if (isset($_GET['mensaje'])): ?>
        <div class="success-message">
            <?php echo htmlspecialchars($_GET['mensaje']); ?>
        </div>
    <?php endif; ?>
    
    <h2>Crear Nueva Facturación</h2>
    <form action="create.php" method="POST" onsubmit="return validarFormulario()">
        <input type="text" name="nombre" placeholder="Nombre completo" required>
        <select name="tipo_doc" required>
            <option value="">Tipo de documento</option>
            <option value="CC">Cédula de Ciudadanía</option>
            <option value="CE">Cédula de Extranjería</option>
            <option value="PAS">Pasaporte</option>
            <option value="TI">Tarjeta de Identidad</option>
        </select>
        <input type="text" name="num_doc" placeholder="Número de documento" required>
        <input type="email" name="correo" placeholder="Correo electrónico" required>
        <input type="text" name="direccion" placeholder="Dirección" required>
        <input type="text" name="telefono" placeholder="Teléfono" required>
        <input type="text" name="ciudad" placeholder="Ciudad" required>
        <input type="date" name="fecha_creacion" required>
        <input type="date" name="fecha_salida" required>
        <input type="text" name="concepto" placeholder="Concepto del servicio" required>
        <input type="number" name="valor_noche" placeholder="Valor por noche" step="0.01" required>
        <input type="number" name="total" placeholder="Total" step="0.01" readonly>
        <button type="submit">Registrar Facturación</button>
    </form>

    <h2>Facturaciones Registradas</h2>
    <div class="table-container">
        <table>
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Nombre</th>
                    <th>Tipo Doc.</th>
                    <th>Número Doc.</th>
                    <th>Correo</th>
                    <th>Dirección</th>
                    <th>Teléfono</th>
                    <th>Ciudad</th>
                    <th>Fecha Ingreso</th>
                    <th>Fecha vencimiento</th>
                    <th>Concepto</th>
                    <th>Valor/Noche</th>
                    <th>Total</th>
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