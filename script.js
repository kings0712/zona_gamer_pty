// Efecto sticky al hacer scroll
document.addEventListener('DOMContentLoaded', function() {
  const header = document.querySelector('header');
  
  window.addEventListener('scroll', function() {
    if (window.scrollY > 10) {
      header.classList.add('scrolled');
    } else {
      header.classList.remove('scrolled');
    }
  });
});
// Función única para agregar al carrito
function agregarAlCarrito(id, nombre, precio) {
    fetch('agregar_carrito.php', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
        },
        body: JSON.stringify({ id: id, nombre: nombre, precio: precio })
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            // Mostrar toast
            mostrarToast(nombre + ' agregado al carrito.');
        } else {
            alert('Error: ' + data.message);
        }
    })
    .catch(error => {
        console.error('Error:', error);
        alert('Error al agregar al carrito. Por favor, intenta de nuevo.');
    });
}

// Función para mostrar toast
function mostrarToast(mensaje) {
    const toast = document.createElement('div');
    toast.className = 'toast';
    toast.textContent = mensaje;
    document.body.appendChild(toast);

    toast.style.display = 'block';
    setTimeout(() => {
        toast.style.display = 'none';
        document.body.removeChild(toast);
    }, 3000);
}