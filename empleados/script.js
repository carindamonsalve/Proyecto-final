//JAVASCRIPT

// Validar el formulario antes de enviar
function validarFormulario() {
    const nombre = document.querySelector('input[name="nombre"]').value.trim();
    const apellido = document.querySelector('input[name="apellido"]').value.trim();
    const telefono = document.querySelector('input[name="telefono"]').value.trim();
    const correo = document.querySelector('input[name="correo"]').value.trim();
    const fechaEntrada = document.querySelector('input[name="fecha_entrada"]').value;
    const fechaSalida = document.querySelector('input[name="fecha_salida"]').value;
    const salario = document.querySelector('input[name="salario"]').value.trim();

    if (!nombre || !apellido || !telefono || !correo || !fechaEntrada || !fechaSalida || !salario) {
        alert("Por favor, completa todos los campos.");
        return false;
    }

    if (isNaN(salario) || salario <= 0) {
        alert("El salario debe ser un número positivo.");
        return false;
    }

    if (new Date(fechaEntrada) >= new Date(fechaSalida)) {
        alert("La fecha de entrada debe ser anterior a la fecha de salida.");
        return false;
    }

    return true;
}

// Confirmación antes de eliminar una reservación
function eliminarEmpleado(id) {
    if (confirm("¿Estás seguro de que deseas eliminar este empleado?")) {
        window.location.href = `delete.php?delete_id=${id}`;
    }
}

// Mostrar el formulario de actualización con los datos cargados
function mostrarFormularioActualizar(id, nombre, apellido, telefono, correo, fecha_entrada, fecha_salida, salario) {
    // Cerrar formulario anterior si existe
    cerrarFormularioActualizar();
    
    const overlay = document.createElement('div');
    overlay.className = 'update-form-overlay';
    overlay.id = 'updateFormOverlay';
    
    overlay.innerHTML = `
        <div class="update-form-container">
            <h3>Actualizar Empleado</h3>
            <form action="update.php" method="POST" onsubmit="return validarFormularioActualizar()">
                <input type="hidden" name="update_id" value="${id}">
                <input type="text" name="update_nombre" value="${nombre}" placeholder="Nombre" required>
                <input type="text" name="update_apellido" value="${apellido}" placeholder="Apellido" required>
                <input type="text" name="update_telefono" value="${telefono}" placeholder="Teléfono" required>
                <input type="email" name="update_correo" value="${correo}" placeholder="Correo" required>
                <input type="date" name="update_fecha_entrada" value="${fecha_entrada}" required>
                <input type="date" name="update_fecha_salida" value="${fecha_salida}" required>
                <input type="number" name="update_salario" value="${salario}" placeholder="Salario en COP" required>
                <div class="update-form-buttons">
                    <button type="submit" name="update">Actualizar</button>
                    <button type="button" onclick="cerrarFormularioActualizar()">Cancelar</button>
                </div>
            </form>
        </div>
    `;

    document.body.appendChild(overlay);
    
    // Cerrar formulario al hacer clic en el overlay
    overlay.addEventListener('click', function(e) {
        if (e.target === overlay) {
            cerrarFormularioActualizar();
        }
    });
    
    // Cerrar formulario con ESC
    document.addEventListener('keydown', function(e) {
        if (e.key === 'Escape') {
            cerrarFormularioActualizar();
        }
    });
}

// Cerrar el formulario de actualización
function cerrarFormularioActualizar() {
    const overlay = document.getElementById('updateFormOverlay');
    if (overlay) {
        overlay.remove();
    }
}

// Validar formulario de actualización
function validarFormularioActualizar() {
    const nombre = document.querySelector('input[name="update_nombre"]').value.trim();
    const apellido = document.querySelector('input[name="update_apellido"]').value.trim();
    const telefono = document.querySelector('input[name="update_telefono"]').value.trim();
    const correo = document.querySelector('input[name="update_correo"]').value.trim();
    const fechaEntrada = document.querySelector('input[name="update_fecha_entrada"]').value;
    const fechaSalida = document.querySelector('input[name="update_fecha_salida"]').value;
    const salario = document.querySelector('input[name="update_salario"]').value.trim();

    if (!nombre || !apellido || !telefono || !correo || !fechaEntrada || !fechaSalida || !salario) {
        alert("Por favor, completa todos los campos.");
        return false;
    }

    if (isNaN(salario) || salario <= 0) {
        alert("El salario debe ser un número positivo.");
        return false;
    }

    if (new Date(fechaEntrada) >= new Date(fechaSalida)) {
        alert("La fecha de entrada debe ser anterior a la fecha de salida.");
        return false;
    }

    return true;
}