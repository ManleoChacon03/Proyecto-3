document.addEventListener('DOMContentLoaded', () => {
    actualizarContadorCarrito();
});

function actualizarContadorCarrito() {
    // Aquí cambiamos el método a POST aunque no enviemos datos,
    // para que carrito_acciones.php siempre reciba una acción (por defecto 'obtener_total')
    fetch('backend/carrito_acciones.php', {
        method: 'POST',
        headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
        body: 'accion=obtener_total' // Enviamos la acción para obtener el total
    })
    .then(response => {
        if (!response.ok) {
            throw new Error('Network response was not ok ' + response.statusText);
        }
        return response.json();
    })
    .then(data => {
        const contador = document.getElementById('contador-carrito');
        if (contador) {
            contador.innerText = data.totalItems || 0;
        }
    })
    .catch(error => {
        console.error('Error al actualizar contador del carrito:', error);
        const contador = document.getElementById('contador-carrito');
        if (contador) contador.innerText = 'Error'; // Indicador visual de error
    });
}


function agregarAlPedido(id, nombre) {
    const formData = new FormData();
    formData.append('accion', 'agregar');
    formData.append('id', id);

    fetch('backend/carrito_acciones.php', { method: 'POST', body: formData })
        .then(response => {
            if (!response.ok) {
                throw new Error('Network response was not ok ' + response.statusText);
            }
            return response.json();
        })
        .then(data => {
            actualizarContadorCarrito();
            mostrarNotificacion(`"${nombre}" agregado al carrito.`);
        })
        .catch(error => {
            console.error('Error al agregar al carrito:', error);
            mostrarNotificacion(`Error al agregar "${nombre}" al carrito.`, 'alert-danger'); // Notificación de error
        });
}

function limpiarPedido() {
    if (!confirm('¿Estás seguro de que quieres vaciar tu pedido?')) return;

    const formData = new FormData();
    formData.append('accion', 'limpiar');
    
    fetch('backend/carrito_acciones.php', { method: 'POST', body: formData })
        .then(() => window.location.reload())
        .catch(error => console.error('Error al limpiar el carrito:', error));
}

function mostrarNotificacion(mensaje, tipo = 'alert-success') {
    const notificacion = document.createElement('div');
    notificacion.className = `alert ${tipo} position-fixed bottom-0 end-0 m-3 animate__animated animate__fadeInUp`; // Clases de animación
    notificacion.setAttribute('role', 'alert');
    notificacion.style.zIndex = '1080';
    notificacion.innerText = mensaje;
    document.body.appendChild(notificacion);

    setTimeout(() => {
        notificacion.classList.remove('animate__fadeInUp');
        notificacion.classList.add('animate__fadeOutDown'); // Animación de salida
        notificacion.addEventListener('animationend', () => notificacion.remove());
    }, 3000);
}