//JAVASCRIPT

// Validar el formulario antes de enviar
function validarFormulario() {
    const nombre = document.querySelector('input[name="nombre"]').value.trim();
    const tipoDoc = document.querySelector('input[name="tipo_doc"]').value.trim();
    const numDoc = document.querySelector('input[name="num_doc"]').value.trim();
    const correo = document.querySelector('input[name="correo"]').value.trim();
    const direccion = document.querySelector('input[name="direccion"]').value.trim();
    const telefono = document.querySelector('input[name="telefono"]').value.trim();
    const ciudad = document.querySelector('input[name="ciudad"]').value.trim();
    const fechaIngreso = document.querySelector('input[name="fecha_ingreso"]').value;
    const fechaSalida = document.querySelector('input[name="fecha_salida"]').value;
    const concepto = document.querySelector('input[name="concepto"]').value.trim();
    const valorNoche = document.querySelector('input[name="valor_noche"]').value.trim();
    const total = document.querySelector('input[name="total"]').value.trim();

    if (!nombre || !tipoDoc || !numDoc || !correo || !direccion || !telefono || !ciudad || !fechaIngreso || !fechaSalida || !concepto || !valorNoche || !total) {
        alert("Por favor, completa todos los campos.");
        return false;
    }

    // Validar email
    const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
    if (!emailRegex.test(correo)) {
        alert("Por favor, ingresa un correo electrónico válido.");
        return false;
    }

    if (isNaN(valorNoche) || valorNoche <= 0) {
        alert("El valor por noche debe ser un número positivo.");
        return false;
    }

    if (isNaN(total) || total <= 0) {
        alert("El total debe ser un número positivo.");
        return false;
    }

    if (new Date(fechaIngreso) >= new Date(fechaSalida)) {
        alert("La fecha de ingreso debe ser anterior a la fecha de salida.");
        return false;
    }

    return true;
}

// Confirmación antes de eliminar una facturación
function eliminarFacturacion(id) {
    if (confirm("¿Estás seguro de que deseas eliminar esta facturación?")) {
        window.location.href = `delete.php?delete_id=${id}`;
    }
}

// Mostrar el formulario de actualización con los datos cargados
function mostrarFormularioActualizar(id, nombre, tipo_doc, num_doc, correo, direccion, telefono, ciudad, fecha_ingreso, fecha_salida, concepto, valor_noche, total) {
    // Cerrar formulario anterior si existe
    cerrarFormularioActualizar();
    
    const overlay = document.createElement('div');
    overlay.className = 'update-form-overlay';
    overlay.id = 'updateFormOverlay';
    
    overlay.innerHTML = `
        <div class="update-form-container">
            <h3>Actualizar Facturación</h3>
            <form action="update.php" method="POST" onsubmit="return validarFormularioActualizar()">
                <input type="hidden" name="update_id" value="${id}">
                <input type="text" name="update_nombre" value="${nombre}" placeholder="Nombre" required>
                <input type="text" name="update_tipo_doc" value="${tipo_doc}" placeholder="Tipo documento" required>
                <input type="text" name="update_num_doc" value="${num_doc}" placeholder="Número documento" required>
                <input type="email" name="update_correo" value="${correo}" placeholder="Correo" required>
                <input type="text" name="update_direccion" value="${direccion}" placeholder="Dirección" required>
                <input type="text" name="update_telefono" value="${telefono}" placeholder="Teléfono" required>
                <input type="text" name="update_ciudad" value="${ciudad}" placeholder="Ciudad" required>
                <input type="date" name="update_fecha_ingreso" value="${fecha_ingreso}" required>
                <input type="date" name="update_fecha_salida" value="${fecha_salida}" required>
                <input type="text" name="update_concepto" value="${concepto}" placeholder="Concepto" required>
                <input type="number" name="update_valor_noche" value="${valor_noche}" placeholder="Valor por noche" step="0.01" required>
                <input type="number" name="update_total" value="${total}" placeholder="Total" step="0.01" required>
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
    const tipoDoc = document.querySelector('input[name="update_tipo_doc"]').value.trim();
    const numDoc = document.querySelector('input[name="update_num_doc"]').value.trim();
    const correo = document.querySelector('input[name="update_correo"]').value.trim();
    const direccion = document.querySelector('input[name="update_direccion"]').value.trim();
    const telefono = document.querySelector('input[name="update_telefono"]').value.trim();
    const ciudad = document.querySelector('input[name="update_ciudad"]').value.trim();
    const fechaIngreso = document.querySelector('input[name="update_fecha_ingreso"]').value;
    const fechaSalida = document.querySelector('input[name="update_fecha_salida"]').value;
    const concepto = document.querySelector('input[name="update_concepto"]').value.trim();
    const valorNoche = document.querySelector('input[name="update_valor_noche"]').value.trim();
    const total = document.querySelector('input[name="update_total"]').value.trim();

    if (!nombre || !tipoDoc || !numDoc || !correo || !direccion || !telefono || !ciudad || !fechaIngreso || !fechaSalida || !concepto || !valorNoche || !total) {
        alert("Por favor, completa todos los campos.");
        return false;
    }

    // Validar email
    const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
    if (!emailRegex.test(correo)) {
        alert("Por favor, ingresa un correo electrónico válido.");
        return false;
    }

    if (isNaN(valorNoche) || valorNoche <= 0) {
        alert("El valor por noche debe ser un número positivo.");
        return false;
    }

    if (isNaN(total) || total <= 0) {
        alert("El total debe ser un número positivo.");
        return false;
    }

    if (new Date(fechaIngreso) >= new Date(fechaSalida)) {
        alert("La fecha de ingreso debe ser anterior a la fecha de salida.");
        return false;
    }

    return true;
}

// Función para calcular automáticamente el total
function calcularTotal() {
    const fechaIngreso = document.querySelector('input[name="fecha_ingreso"]').value;
    const fechaSalida = document.querySelector('input[name="fecha_salida"]').value;
    const valorNoche = document.querySelector('input[name="valor_noche"]').value;
    const totalField = document.querySelector('input[name="total"]');

    if (fechaIngreso && fechaSalida && valorNoche) {
        const inicio = new Date(fechaIngreso);
        const fin = new Date(fechaSalida);
        const diferenciaTiempo = fin.getTime() - inicio.getTime();
        const noches = Math.ceil(diferenciaTiempo / (1000 * 3600 * 24));
        
        if (noches > 0) {
            const total = noches * parseFloat(valorNoche);
            totalField.value = total.toFixed(2);
        }
    }
}

// Agregar event listeners cuando el DOM esté cargado
document.addEventListener('DOMContentLoaded', function() {
    const fechaIngreso = document.querySelector('input[name="fecha_ingreso"]');
    const fechaSalida = document.querySelector('input[name="fecha_salida"]');
    const valorNoche = document.querySelector('input[name="valor_noche"]');

    if (fechaIngreso && fechaSalida && valorNoche) {
        fechaIngreso.addEventListener('change', calcularTotal);
        fechaSalida.addEventListener('change', calcularTotal);
        valorNoche.addEventListener('input', calcularTotal);
    }
});