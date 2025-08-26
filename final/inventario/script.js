//JAVASCRIPT

// Validar el formulario antes de enviar
function validarFormulario() {
    const nombre = document.querySelector('input[name="nombre"]').value.trim();
    const serie = document.querySelector('input[name="serie"]').value.trim();
    const cantidad = document.querySelector('input[name="cantidad"]').value.trim();
    const fechaEntrada = document.querySelector('input[name="fecha_entrada"]').value;
    const fechaSalida = document.querySelector('input[name="fecha_salida"]').value;
    const precio = document.querySelector('input[name="precio"]').value.trim();
    const observaciones = document.querySelector('input[name="observaciones"]').value.trim();

    if (!nombre || !serie || !cantidad || !fechaEntrada || !precio || !observaciones) {
        alert("Por favor, completa todos los campos obligatorios.");
        return false;
    }

    if (isNaN(cantidad) || cantidad <= 0) {
        alert("La cantidad debe ser un número entero positivo.");
        return false;
    }

    if (isNaN(precio) || precio <= 0) {
        alert("El precio debe ser un número positivo.");
        return false;
    }

    // Validar fechas solo si fecha_salida tiene valor
    if (fechaSalida && new Date(fechaEntrada) >= new Date(fechaSalida)) {
        alert("La fecha de entrada debe ser anterior a la fecha de salida.");
        return false;
    }

    return true;
}

// Confirmación antes de eliminar un elemento del inventario
function eliminarInventario(id) {
    if (confirm("¿Estás seguro de que deseas eliminar este elemento del inventario?")) {
        window.location.href = `delete.php?delete_id=${id}`;
    }
}

// Mostrar el formulario de actualización con los datos cargados
function mostrarFormularioActualizar(id, nombre, serie, cantidad, fecha_entrada, fecha_salida, precio, observaciones) {
    // Cerrar formulario anterior si existe
    cerrarFormularioActualizar();
    
    const overlay = document.createElement('div');
    overlay.className = 'update-form-overlay';
    overlay.id = 'updateFormOverlay';
    
    overlay.innerHTML = `
        <div class="update-form-container">
            <h3>Actualizar Item de Inventario</h3>
            <form action="update.php" method="POST" onsubmit="return validarFormularioActualizar()">
                <input type="hidden" name="update_id" value="${id}">
                <input type="text" name="update_nombre" value="${nombre}" placeholder="Nombre del producto" required>
                <input type="text" name="update_serie" value="${serie}" placeholder="Número de serie" required>
                <input type="number" name="update_cantidad" value="${cantidad}" placeholder="Cantidad" min="1" required>
                <input type="date" name="update_fecha_entrada" value="${fecha_entrada}" required>
                <input type="date" name="update_fecha_salida" value="${fecha_salida || ''}" placeholder="Fecha de salida (opcional)">
                <input type="number" name="update_precio" value="${precio}" placeholder="Precio en COP" step="0.01" min="0" required>
                <textarea name="update_observaciones" placeholder="Observaciones" rows="3" required>${observaciones}</textarea>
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
    const serie = document.querySelector('input[name="update_serie"]').value.trim();
    const cantidad = document.querySelector('input[name="update_cantidad"]').value.trim();
    const fechaEntrada = document.querySelector('input[name="update_fecha_entrada"]').value;
    const fechaSalida = document.querySelector('input[name="update_fecha_salida"]').value;
    const precio = document.querySelector('input[name="update_precio"]').value.trim();
    const observaciones = document.querySelector('textarea[name="update_observaciones"]').value.trim();

    if (!nombre || !serie || !cantidad || !fechaEntrada || !precio || !observaciones) {
        alert("Por favor, completa todos los campos obligatorios.");
        return false;
    }

    if (isNaN(cantidad) || cantidad <= 0) {
        alert("La cantidad debe ser un número entero positivo.");
        return false;
    }

    if (isNaN(precio) || precio <= 0) {
        alert("El precio debe ser un número positivo.");
        return false;
    }

    // Validar fechas solo si fecha_salida tiene valor
    if (fechaSalida && new Date(fechaEntrada) >= new Date(fechaSalida)) {
        alert("La fecha de entrada debe ser anterior a la fecha de salida.");
        return false;
    }

    return true;
}

// Función para formatear números como moneda
function formatearMoneda(valor) {
    return new Intl.NumberFormat('es-CO', {
        style: 'currency',
        currency: 'COP',
        minimumFractionDigits: 0
    }).format(valor);
}

// Función para calcular el valor total del inventario
function calcularValorTotal() {
    const filas = document.querySelectorAll('tbody tr');
    let total = 0;
    
    filas.forEach(fila => {
        const celdas = fila.querySelectorAll('td');
        if (celdas.length > 6) {
            const cantidad = parseInt(celdas[3].textContent) || 0;
            const precio = parseFloat(celdas[6].textContent.replace(/[^\d.-]/g, '')) || 0;
            total += cantidad * precio;
        }
    });
    
    // Mostrar el total si existe un elemento para ello
    const elementoTotal = document.getElementById('valorTotal');
    if (elementoTotal) {
        elementoTotal.textContent = formatearMoneda(total);
    }
}

// Ejecutar cuando el DOM esté cargado
document.addEventListener('DOMContentLoaded', function() {
    calcularValorTotal();
    
    // Agregar indicador visual para items con stock bajo
    const filas = document.querySelectorAll('tbody tr');
    filas.forEach(fila => {
        const celdas = fila.querySelectorAll('td');
        if (celdas.length > 3) {
            const cantidad = parseInt(celdas[3].textContent) || 0;
            if (cantidad <= 5 && cantidad > 0) {
                fila.classList.add('stock-bajo');
            } else if (cantidad === 0) {
                fila.classList.add('sin-stock');
            }
        }
    });
});

