document.addEventListener('DOMContentLoaded', function() {
    const chatbotHTML = `
        <div id="chatbot-container">
            <div id="chatbot-header">
                <h3>💬 Zona Gamer PTY</h3>
                <span id="close-chat">✕</span>
            </div>
            <div id="chatbot-messages">
                <div class="message bot-message">
                    ¡Hola! 👋 Soy tu asistente virtual. ¿En qué puedo ayudarte?
                </div>
            </div>
            <div id="chatbot-input">
                <input type="text" id="user-input" placeholder="Escribe tu pregunta...">
                <button id="send-btn">Enviar</button>
            </div>
        </div>
        <div id="chatbot-icon">
            <span>💬</span>
        </div>
    `;

    document.body.insertAdjacentHTML('beforeend', chatbotHTML);

    const chatIcon = document.getElementById('chatbot-icon');
    const chatContainer = document.getElementById('chatbot-container');
    const closeChat = document.getElementById('close-chat');
    const userInput = document.getElementById('user-input');
    const sendBtn = document.getElementById('send-btn');
    const messagesContainer = document.getElementById('chatbot-messages');

    // Mostrar/ocultar chat
    chatIcon.addEventListener('click', () => {
        chatContainer.style.display = 'flex';
    });

    closeChat.addEventListener('click', () => {
        chatContainer.style.display = 'none';
    });

    // Enviar mensaje
    function sendMessage() {
        const message = userInput.value.trim();
        if (!message) return;

        // Añadir mensaje del usuario
        addMessage(message, 'user');

        // Limpiar input
        userInput.value = '';

        // Procesar respuesta
        setTimeout(() => {
            const response = getResponse(message);
            addMessage(response, 'bot');
        }, 500);
    }

    sendBtn.addEventListener('click', sendMessage);
    userInput.addEventListener('keypress', (e) => {
        if (e.key === 'Enter') sendMessage();
    });

    function addMessage(text, sender) {
        const messageDiv = document.createElement('div');
        messageDiv.classList.add('message', `${sender}-message`);
        messageDiv.textContent = text;
        messagesContainer.appendChild(messageDiv);
        messagesContainer.scrollTop = messagesContainer.scrollHeight;
    }

    function getResponse(message) {
        const lowerMsg = message.toLowerCase();

        // Saludos
        if (lowerMsg.includes('hola') || lowerMsg.includes('buenos días') || lowerMsg.includes('buenas tardes') || lowerMsg.includes('buenas noches')) {
            return '¡Hola! 👋 Bienvenido a Zona Gamer PTY. ¿En qué puedo ayudarte?';

        // Productos
        } else if (lowerMsg.includes('producto') || lowerMsg.includes('juego') || lowerMsg.includes('consola') || lowerMsg.includes('videojuego')) {
            return 'Tenemos más de 27 productos disponibles: juegos, consolas y accesorios. Puedes verlos en la sección de "Productos".';

        // Precios
        } else if (lowerMsg.includes('precio') || lowerMsg.includes('costo') || lowerMsg.includes('cuánto cuesta')) {
            return 'Los precios varían según el producto. Puedes verlos en la sección de productos o en el carrito.';

        // Carrito
        } else if (lowerMsg.includes('carrito') || lowerMsg.includes('comprar') || lowerMsg.includes('pedido')) {
            return 'Puedes ver tu carrito haciendo clic en el icono superior. Recuerda que sumamos un 7% de impuesto (Panamá).';

        // Factura
        } else if (lowerMsg.includes('factura') || lowerMsg.includes('pdf') || lowerMsg.includes('comprobante')) {
            return 'Después de finalizar tu compra, puedes descargar tu factura en PDF desde la confirmación.';

        // Admin
        } else if (lowerMsg.includes('admin') || lowerMsg.includes('administrador') || lowerMsg.includes('panel')) {
            return 'El panel de administración está disponible con usuario: Natanael y contraseña: Sigueintentando@507';

        // Impuestos
        } else if (lowerMsg.includes('impuesto') || lowerMsg.includes('7%') || lowerMsg.includes('iva')) {
            return 'Sí, aplicamos un 7% de impuesto sobre las compras, como lo requiere Panamá.';

        // Contacto
        } else if (lowerMsg.includes('contacto') || lowerMsg.includes('correo') || lowerMsg.includes('teléfono')) {
            return 'Puedes contactarnos desde la sección "Contacto" de la tienda.';

        // Gracias
        } else if (lowerMsg.includes('gracias') || lowerMsg.includes('adiós') || lowerMsg.includes('gracías')) {
            return '¡Gracias por contactarnos! 🎮 ¡Que tengas un excelente día!';

        // Default
        } else {
            return 'No entendí tu pregunta. ¿Tal vez buscas productos, precios, o ayuda con tu pedido?';
        }
    }
});