// Validar el formulario antes de enviar
function validarFormulario() {
    const nombre = document.querySelector('input[name="nombre"]').value.trim();
    const apellido = document.querySelector('input[name="apellido"]').value.trim();
    const telefono = document.querySelector('input[name="telefono"]').value.trim();
    const habitacion = document.querySelector('input[name="habitacion"]').value.trim();
    const fechaEntrada = document.querySelector('input[name="fecha_entrada"]').value;
    const fechaSalida = document.querySelector('input[name="fecha_salida"]').value;
    const precio = document.querySelector('input[name="precio"]').value.trim();

    // Validar campos vacíos
    if (!nombre || !apellido || !telefono || !habitacion || !fechaEntrada || !fechaSalida || !precio) {
        alert("Por favor, completa todos los campos.");
        return false;
    }

    // Validar longitud de campos
    if (nombre.length > 100 || apellido.length > 100) {
        alert("El nombre y apellido no pueden exceder 100 caracteres.");
        return false;
    }

    if (telefono.length > 20) {
        alert("El teléfono no puede exceder 20 caracteres.");
        return false;
    }

    if (habitacion.length > 50) {
        alert("El nombre de la habitación no puede exceder 50 caracteres.");
        return false;
    }

    // Validar teléfono (números, espacios, guiones y paréntesis)
    if (!/^[\d\s\-\(\)\+]+$/.test(telefono)) {
        alert("El teléfono contiene caracteres no válidos.");
        return false;
    }

    // Validar precio
    if (isNaN(precio) || parseFloat(precio) <= 0) {
        alert("El precio debe ser un número positivo.");
        return false;
    }

    // Validar fechas
    const fechaEntradaObj = new Date(fechaEntrada);
    const fechaSalidaObj = new Date(fechaSalida);
    const fechaActual = new Date();
    fechaActual.setHours(0, 0, 0, 0);

    if (fechaEntradaObj < fechaActual) {
        alert("La fecha de entrada no puede ser anterior a hoy.");
        return false;
    }

    if (fechaEntradaObj >= fechaSalidaObj) {
        alert("La fecha de entrada debe ser anterior a la fecha de salida.");
        return false;
    }

    // Validar que no sea una reservación muy larga (más de 1 año)
    const diferenciaTiempo = fechaSalidaObj.getTime() - fechaEntradaObj.getTime();
    const diferenciaDias = diferenciaTiempo / (1000 * 3600 * 24);
    
    if (diferenciaDias > 365) {
        alert("La reservación no puede ser mayor a 1 año.");
        return false;
    }

    return true;
}

// Validar formulario de actualización
function validarFormularioActualizar() {
    const nombre = document.getElementById('update_nombre').value.trim();
    const apellido = document.getElementById('update_apellido').value.trim();
    const telefono = document.getElementById('update_telefono').value.trim();
    const habitacion = document.getElementById('update_habitacion').value.trim();
    const fechaEntrada = document.getElementById('update_fecha_entrada').value;
    const fechaSalida = document.getElementById('update_fecha_salida').value;
    const precio = document.getElementById('update_precio').value.trim();

    // Aplicar las mismas validaciones que el formulario de creación
    if (!nombre || !apellido || !telefono || !habitacion || !fechaEntrada || !fechaSalida || !precio) {
        alert("Por favor, completa todos los campos.");
        return false;
    }

    if (nombre.length > 100 || apellido.length > 100) {
        alert("El nombre y apellido no pueden exceder 100 caracteres.");
        return false;
    }

    if (telefono.length > 20) {
        alert("El teléfono no puede exceder 20 caracteres.");
        return false;
    }

    if (habitacion.length > 50) {
        alert("El nombre de la habitación no puede exceder 50 caracteres.");
        return false;
    }

    if (!/^[\d\s\-\(\)\+]+$/.test(telefono)) {
        alert("El teléfono contiene caracteres no válidos.");
        return false;
    }

    if (isNaN(precio) || parseFloat(precio) <= 0) {
        alert("El precio debe ser un número positivo.");
        return false;
    }

    const fechaEntradaObj = new Date(fechaEntrada);
    const fechaSalidaObj = new Date(fechaSalida);

    if (fechaEntradaObj >= fechaSalidaObj) {
        alert("La fecha de entrada debe ser anterior a la fecha de salida.");
        return false;
    }

    const diferenciaTiempo = fechaSalidaObj.getTime() - fechaEntradaObj.getTime();
    const diferenciaDias = diferenciaTiempo / (1000 * 3600 * 24);
    
    if (diferenciaDias > 365) {
        alert("La reservación no puede ser mayor a 1 año.");
        return false;
    }

    return true;
}

// Confirmación antes de eliminar una reservación
function eliminarReservacion(id) {
    // Validar que el ID sea numérico
    if (!id || isNaN(id) || id <= 0) {
        alert("ID de reservación inválido.");
        return;
    }

    if (confirm("¿Estás seguro de que deseas eliminar esta reservación? Esta acción no se puede deshacer.")) {
        window.location.href = `delete.php?delete_id=${encodeURIComponent(id)}`;
    }
}

// Mostrar el formulario de actualización con los datos cargados
function mostrarFormularioActualizar(id, nombre, apellido, telefono, habitacion, fecha_entrada, fecha_salida, precio) {
    // Validar parámetros
    if (!id || isNaN(id) || id <= 0) {
        alert("ID de reservación inválido.");
        return;
    }

    // Limpiar y validar datos antes de mostrarlos
    document.getElementById('update_id').value = id;
    document.getElementById('update_nombre').value = nombre || '';
    document.getElementById('update_apellido').value = apellido || '';
    document.getElementById('update_telefono').value = telefono || '';
    document.getElementById('update_habitacion').value = habitacion || '';
    document.getElementById('update_fecha_entrada').value = fecha_entrada || '';
    document.getElementById('update_fecha_salida').value = fecha_salida || '';
    document.getElementById('update_precio').value = precio || '';

    // Mostrar el modal
    document.getElementById('updateModal').style.display = 'flex';
}

// Cerrar el formulario de actualización
function cerrarFormularioActualizar() {
    document.getElementById('updateModal').style.display = 'none';
    
    // Limpiar el formulario
    document.getElementById('updateForm').reset();
}

// Cerrar modal al hacer clic fuera de él
document.addEventListener('DOMContentLoaded', function() {
    const modal = document.getElementById('updateModal');
    
    if (modal) {
        modal.addEventListener('click', function(e) {
            if (e.target === modal) {
                cerrarFormularioActualizar();
            }
        });
    }

    // Cerrar modal con la tecla Escape
    document.addEventListener('keydown', function(e) {
        if (e.key === 'Escape' && modal && modal.style.display === 'flex') {
            cerrarFormularioActualizar();
        }
    });

    // Ocultar mensajes después de 5 segundos
    const successMessage = document.querySelector('.success-message');
    if (successMessage) {
        setTimeout(function() {
            successMessage.style.display = 'none';
        }, 5000);
    }

    // Actualizar fecha mínima en formularios cuando se carga la página
    const fechaEntradaInputs = document.querySelectorAll('input[name="fecha_entrada"], #update_fecha_entrada');
    const fechaHoy = new Date().toISOString().split('T')[0];
    
    fechaEntradaInputs.forEach(input => {
        if (input.name === 'fecha_entrada') {
            input.min = fechaHoy;
        }
    });

    // Actualizar fecha mínima de salida cuando cambia la fecha de entrada
    const fechaEntrada = document.querySelector('input[name="fecha_entrada"]');
    const fechaSalida = document.querySelector('input[name="fecha_salida"]');
    
    if (fechaEntrada && fechaSalida) {
        fechaEntrada.addEventListener('change', function() {
            if (this.value) {
                const fechaEntradaObj = new Date(this.value);
                fechaEntradaObj.setDate(fechaEntradaObj.getDate() + 1);
                fechaSalida.min = fechaEntradaObj.toISOString().split('T')[0];
            }
        });
    }

    // Lo mismo para el formulario de actualización
    const updateFechaEntrada = document.getElementById('update_fecha_entrada');
    const updateFechaSalida = document.getElementById('update_fecha_salida');
    
    if (updateFechaEntrada && updateFechaSalida) {
        updateFechaEntrada.addEventListener('change', function() {
            if (this.value) {
                const fechaEntradaObj = new Date(this.value);
                fechaEntradaObj.setDate(fechaEntradaObj.getDate() + 1);
                updateFechaSalida.min = fechaEntradaObj.toISOString().split('T')[0];
            }
        });
    }
});

// Función para formatear precio mientras se escribe
function formatearPrecio(input) {
    let valor = input.value.replace(/[^\d]/g, '');
    if (valor) {
        input.value = parseInt(valor).toLocaleString('es-CO');
    }
}

// Función para limpiar formato de precio antes del envío
function limpiarFormatoPrecio() {
    const precioInputs = document.querySelectorAll('input[name="precio"], #update_precio');
    precioInputs.forEach(input => {
        input.value = input.value.replace(/[^\d]/g, '');
    });
}