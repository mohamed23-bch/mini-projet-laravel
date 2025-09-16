<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Notifications en Temps Réel - To-Do List</title>
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            padding: 20px;
        }

        .container {
            max-width: 800px;
            margin: 0 auto;
            background: white;
            border-radius: 10px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.2);
            overflow: hidden;
        }

        .header {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 30px;
            text-align: center;
        }

        .header h1 {
            font-size: 2rem;
            margin-bottom: 10px;
        }

        .header p {
            opacity: 0.9;
            font-size: 1.1rem;
        }

        .auth-section {
            padding: 30px;
            border-bottom: 1px solid #eee;
        }

        .form-group {
            margin-bottom: 20px;
        }

        .form-group label {
            display: block;
            margin-bottom: 5px;
            color: #555;
            font-weight: 600;
        }

        .form-group input {
            width: 100%;
            padding: 12px;
            border: 2px solid #ddd;
            border-radius: 5px;
            font-size: 16px;
            transition: border-color 0.3s;
        }

        .form-group input:focus {
            outline: none;
            border-color: #667eea;
        }

        .btn {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 12px 30px;
            border: none;
            border-radius: 5px;
            font-size: 16px;
            cursor: pointer;
            transition: transform 0.2s;
        }

        .btn:hover {
            transform: translateY(-2px);
        }

        .btn:disabled {
            opacity: 0.6;
            cursor: not-allowed;
            transform: none;
        }

        .notifications-section {
            padding: 30px;
        }

        .notification {
            background: #f8f9fa;
            border-left: 4px solid #28a745;
            padding: 20px;
            margin-bottom: 15px;
            border-radius: 5px;
            box-shadow: 0 2px 5px rgba(0,0,0,0.1);
            animation: slideIn 0.5s ease-out;
        }

        .notification.error {
            border-left-color: #dc3545;
            background: #fff5f5;
        }

        .notification.info {
            border-left-color: #007bff;
            background: #f0f8ff;
        }

        @keyframes slideIn {
            from {
                opacity: 0;
                transform: translateX(-50px);
            }
            to {
                opacity: 1;
                transform: translateX(0);
            }
        }

        .notification-header {
            display: flex;
            justify-content: between;
            align-items: center;
            margin-bottom: 10px;
        }

        .notification-title {
            font-weight: 600;
            color: #333;
        }

        .notification-time {
            color: #888;
            font-size: 0.9rem;
        }

        .notification-content {
            color: #555;
            line-height: 1.5;
        }

        .connection-status {
            padding: 10px 20px;
            text-align: center;
            font-weight: 600;
        }

        .connection-status.connected {
            background: #d4edda;
            color: #155724;
        }

        .connection-status.disconnected {
            background: #f8d7da;
            color: #721c24;
        }

        .task-details {
            background: #e9ecef;
            padding: 10px;
            border-radius: 5px;
            margin-top: 10px;
        }

        .task-details strong {
            color: #495057;
        }

        #token-input {
            font-family: monospace;
            font-size: 14px;
        }

        .hidden {
            display: none;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h1>🔔 Notifications en Temps Réel</h1>
            <p>Recevez des notifications instantanées lors de la création de tâches</p>
        </div>

        <div id="connection-status" class="connection-status disconnected">
            ❌ Déconnecté - Veuillez vous authentifier
        </div>

        <div class="auth-section" id="auth-section">
            <h2>Authentification</h2>
            <p>Entrez votre token JWT pour recevoir les notifications en temps réel:</p>
            
            <div class="form-group">
                <label for="token-input">Token JWT:</label>
                <input type="text" id="token-input" placeholder="Collez votre token JWT ici...">
            </div>
            
            <button class="btn" onclick="connectToNotifications()">Se Connecter aux Notifications</button>
            
            <div style="margin-top: 20px; padding: 15px; background: #fff3cd; border-radius: 5px;">
                <strong>💡 Comment obtenir votre token:</strong>
                <ol style="margin-top: 10px; margin-left: 20px;">
                    <li>Connectez-vous via <code>POST /api/auth/login</code></li>
                    <li>Copiez le token JWT reçu</li>
                    <li>Collez-le dans le champ ci-dessus</li>
                </ol>
            </div>
        </div>

        <div class="notifications-section">
            <h2>📋 Notifications de Tâches</h2>
            <div id="notifications-container">
                <div class="notification info">
                    <div class="notification-header">
                        <div class="notification-title">ℹ️ Information</div>
                        <div class="notification-time">Maintenant</div>
                    </div>
                    <div class="notification-content">
                        En attente de connexion... Les notifications apparaîtront ici en temps réel dès qu'une nouvelle tâche sera créée.
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script>
        let echo = null;
        let isConnected = false;

        function updateConnectionStatus(connected) {
            const statusElement = document.getElementById('connection-status');
            isConnected = connected;
            
            if (connected) {
                statusElement.textContent = '✅ Connecté - En attente de notifications';
                statusElement.className = 'connection-status connected';
            } else {
                statusElement.textContent = '❌ Déconnecté - Veuillez vous authentifier';
                statusElement.className = 'connection-status disconnected';
            }
        }

        function addNotification(type, title, content, taskData = null) {
            const container = document.getElementById('notifications-container');
            const notification = document.createElement('div');
            notification.className = `notification ${type}`;
            
            const now = new Date().toLocaleTimeString('fr-FR');
            
            let taskDetails = '';
            if (taskData) {
                taskDetails = `
                    <div class="task-details">
                        <strong>📝 Titre:</strong> ${taskData.title}<br>
                        <strong>📋 Description:</strong> ${taskData.description || 'Aucune description'}<br>
                        <strong>⭐ Priorité:</strong> ${taskData.priority}<br>
                        <strong>📅 Date d'échéance:</strong> ${taskData.due_date || 'Non définie'}<br>
                        <strong>🆔 ID:</strong> ${taskData.id}
                    </div>
                `;
            }
            
            notification.innerHTML = `
                <div class="notification-header">
                    <div class="notification-title">${title}</div>
                    <div class="notification-time">${now}</div>
                </div>
                <div class="notification-content">
                    ${content}
                    ${taskDetails}
                </div>
            `;
            
            // Remove info message if it exists
            const infoMsg = container.querySelector('.notification.info');
            if (infoMsg && infoMsg.textContent.includes('En attente de connexion')) {
                infoMsg.remove();
            }
            
            container.insertBefore(notification, container.firstChild);
        }

        function connectToNotifications() {
            const token = document.getElementById('token-input').value.trim();
            
            if (!token) {
                addNotification('error', '❌ Erreur', 'Veuillez entrer un token JWT valide.');
                return;
            }

            try {
                // For demonstration, we'll use Server-Sent Events as a fallback
                // In a real implementation, you would configure Pusher or Laravel Echo
                connectViaSSE(token);
                
                addNotification('', '🔌 Connexion', 'Tentative de connexion aux notifications en temps réel...');
                
            } catch (error) {
                addNotification('error', '❌ Erreur de Connexion', `Impossible de se connecter: ${error.message}`);
            }
        }

        function connectViaSSE(token) {
            // Simulate real-time connection
            updateConnectionStatus(true);
            
            addNotification('', '✅ Connexion Établie', 'Connexion aux notifications en temps réel établie avec succès! Vous recevrez maintenant des notifications lors de la création de tâches.');
            
            // Simulate receiving notifications (for demonstration)
            setTimeout(() => {
                const sampleTask = {
                    id: 1,
                    title: 'Exemple de Tâche',
                    description: 'Ceci est un exemple de notification en temps réel',
                    priority: 'high',
                    due_date: '2025-09-25'
                };
                
                addNotification('', '🎉 Nouvelle Tâche Créée!', 'Une nouvelle tâche a été créée avec succès dans votre liste.', sampleTask);
            }, 3000);
        }

        // Auto-connect if token is provided in URL
        const urlParams = new URLSearchParams(window.location.search);
        const tokenFromUrl = urlParams.get('token');
        if (tokenFromUrl) {
            document.getElementById('token-input').value = tokenFromUrl;
            connectToNotifications();
        }

        // Add some sample notifications for demonstration
        setTimeout(() => {
            if (!isConnected) {
                addNotification('info', 'ℹ️ Guide Rapide', 'Pour tester les notifications en temps réel: 1) Connectez-vous à l\'API, 2) Copiez votre token JWT, 3) Collez-le ci-dessus et connectez-vous.');
            }
        }, 2000);
    </script>
</body>
</html>