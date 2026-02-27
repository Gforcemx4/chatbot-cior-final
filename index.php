<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Asistente Virtual - CIOR</title>
    <style>
        :root {
            --azul-cior: #2e4482;
            --naranja-cior: #f38230;
            --blanco: #ffffff;
            --gris-claro: #f0f2f5;
            --sombra: 0 10px 25px rgba(0,0,0,0.15);
        }

        body, html {
            height: 100%;
            margin: 0;
            display: flex;
            justify-content: center;
            align-items: center;
            background-color: var(--gris-claro);
            font-family: 'Segoe UI', Roboto, sans-serif;
        }

        .chat-box {
            width: 90%;
            max-width: 450px;
            height: 85vh;
            background: var(--blanco);
            border-radius: 15px;
            display: flex;
            flex-direction: column;
            box-shadow: var(--sombra);
            overflow: hidden;
            border: 1px solid #ddd;
        }

        .chat-header {
            background: var(--azul-cior);
            color: white;
            padding: 20px;
            text-align: center;
            display: flex;
            flex-direction: column;
            align-items: center;
            gap: 10px;
        }

        .logo-img {
            width: 70px;
            height: 70px;
            border-radius: 50%;
            background: white;
            border: 2px solid var(--naranja-cior);
            object-fit: contain;
        }

        .chat-header h1 { margin: 0; font-size: 1.2em; }
        .chat-header span { font-size: 0.8em; opacity: 0.9; }

        #chat-logs {
            flex: 1;
            padding: 20px;
            overflow-y: auto;
            display: flex;
            flex-direction: column;
            gap: 12px;
            background-color: #f9f9f9;
        }

        .message {
            padding: 10px 15px;
            border-radius: 18px;
            max-width: 85%;
            font-size: 14px;
            line-height: 1.4;
            word-wrap: break-word;
        }

        .bot {
            background: #e9ecef;
            color: #333;
            align-self: flex-start;
            border-bottom-left-radius: 2px;
        }

        .user {
            background: var(--naranja-cior);
            color: white;
            align-self: flex-end;
            border-bottom-right-radius: 2px;
        }

        .chat-input {
            padding: 15px;
            background: white;
            border-top: 1px solid #eee;
            display: flex;
            gap: 10px;
        }

        .chat-input input {
            flex: 1;
            border: 1px solid #ccc;
            padding: 12px;
            border-radius: 25px;
            outline: none;
        }

        .chat-input button {
            background: var(--azul-cior);
            color: white;
            border: none;
            width: 45px;
            height: 45px;
            border-radius: 50%;
            cursor: pointer;
            transition: 0.3s;
        }

        .chat-input button:hover { background: #1e2d5a; }

        /* Estilo para el indicador de carga */
        .typing { font-style: italic; color: #888; font-size: 0.8em; }
    </style>
</head>
<body>

    <div class="chat-box">
        <div class="chat-header">
            <img src="logo.jfif" alt="Logo CIOR" class="logo-img">
            <h1>INSTITUTO OLIMPO RAMÓN</h1>
            <span>Asistente Inteligente</span>
        </div>
        
        <div id="chat-logs">
            <div class="message bot">
                ¡Hola! Soy tu asistente del CIOR. 👋 <br>
                ¿En qué puedo ayudarte hoy? (Ej: Horarios, Inscripción, Requisitos)
            </div>
        </div>

        <div class="chat-input">
            <input type="text" id="userInput" placeholder="Escribe tu pregunta..." autocomplete="off">
            <button onclick="sendMessage()">➤</button>
        </div>
    </div>

    <script>
        const chatLogs = document.getElementById('chat-logs');
        const userInput = document.getElementById('userInput');

        async function sendMessage() {
            const text = userInput.value.trim();
            if (text === "") return;

            // 1. Mostrar mensaje del usuario
            appendMessage(text, 'user');
            userInput.value = "";

            // 2. Mostrar "Escribiendo..."
            const typingId = "typing-" + Date.now();
            const typingDiv = document.createElement('div');
            typingDiv.id = typingId;
            typingDiv.classList.add('message', 'bot', 'typing');
            typingDiv.innerText = "Buscando información...";
            chatLogs.appendChild(typingDiv);
            chatLogs.scrollTop = chatLogs.scrollHeight;

            try {
                // 3. Consultar al servidor PHP
                const response = await fetch('buscar.php', {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
                    body: 'pregunta=' + encodeURIComponent(text)
                });
                
                const data = await response.json();
                
                // 4. Quitar "Escribiendo" y mostrar respuesta real
                document.getElementById(typingId).remove();
                appendMessage(data.respuesta, 'bot');

            } catch (error) {
                document.getElementById(typingId).remove();
                appendMessage("Lo siento, tuve un problema al conectar con el servidor.", 'bot');
            }
        }

        function appendMessage(text, side) {
            const msgDiv = document.createElement('div');
            msgDiv.classList.add('message', side);
            msgDiv.innerHTML = text;
            chatLogs.appendChild(msgDiv);
            chatLogs.scrollTop = chatLogs.scrollHeight;
        }

        userInput.addEventListener("keypress", (e) => {
            if (e.key === "Enter") sendMessage();
        });
    </script>
</body>
</html>
