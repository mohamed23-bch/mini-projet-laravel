# 📋 To-Do List API avec Authentification JWT

[![Laravel](https://img.shields.io/badge/Laravel-12.x-red.svg)](https://laravel.com)
[![PHP](https://img.shields.io/badge/PHP-8.2+-blue.svg)](https://php.net)
[![JWT](https://img.shields.io/badge/JWT-Auth-green.svg)](https://jwt-auth.readthedocs.io)
[![License](https://img.shields.io/badge/License-MIT-yellow.svg)](LICENSE)

Une API Laravel complète avec authentification JWT, notifications en temps réel, et architecture respectant les principes SOLID.

## 🚀 Fonctionnalités Principales

### ✅ **Authentification JWT Complète**
- **Inscription** (`POST /api/auth/register`) : Création d'utilisateur avec tous les champs requis
- **Connexion** (`POST /api/auth/login`) : Authentification avec JWT
- **Middleware de protection** : Routes sécurisées avec `Authorization: Bearer <token>`
- **Isolation des utilisateurs** : Chaque utilisateur ne voit que ses propres données

### 🔔 **Notifications en Temps Réel**
- **Événements automatiques** : Notification lors de la création de tâches
- **Page de notifications** : Interface dédiée pour recevoir les notifications
- **Support WebSocket/SSE** : Technologies de temps réel intégrées

### 🏗️ **Architecture SOLID & Best Practices**
- **Repository Pattern** : Séparation des couches de données
- **Service Pattern** : Logique métier centralisée
- **Dependency Injection** : Inversion des dépendances
- **Interface Segregation** : Contrats bien définis
- **Single Responsibility** : Classes avec responsabilités uniques

### 🔐 **Sécurité Avancée**
- Hachage sécurisé des mots de passe (bcrypt)
- Validation complète des données d'entrée
- Protection CSRF et middleware JWT
- Gestion des erreurs et exceptions

## 📊 Architecture du Projet

```
app/
├── Contracts/              # Interfaces (Repository Pattern)
│   ├── UserRepositoryInterface.php
│   └── TaskRepositoryInterface.php
├── Repositories/            # Implémentations des repositories
│   ├── UserRepository.php
│   └── TaskRepository.php
├── Services/               # Logique métier (Service Pattern)
│   ├── AuthService.php
│   ├── TaskService.php
│   └── NotificationService.php
├── Http/Controllers/Api/   # Contrôleurs API
│   ├── AuthController.php
│   └── TaskController.php
├── Events/                 # Événements en temps réel
│   └── TaskCreated.php
├── Models/                 # Modèles Eloquent
│   ├── User.php
│   └── Task.php
└── Providers/              # Service Providers
    └── RepositoryServiceProvider.php
```

## 📋 API Endpoints

### 🔐 Authentification

#### Inscription
```http
POST /api/auth/register
Content-Type: application/json

{
    "full_name": "John Doe",
    "email": "john@example.com", 
    "phone_number": "+1234567890",
    "address": "123 Main St, City, Country",
    "image": "profile.jpg",
    "password": "password123",
    "password_confirmation": "password123"
}
```

**Réponse (201) :**
```json
{
    "success": true,
    "message": "User registered successfully",
    "user": {
        "id": 1,
        "full_name": "John Doe",
        "email": "john@example.com",
        "phone_number": "+1234567890",
        "address": "123 Main St, City, Country",
        "image": "profile.jpg",
        "created_at": "2025-09-16T22:37:16.000000Z",
        "updated_at": "2025-09-16T22:37:16.000000Z"
    },
    "token": "eyJ0eXAiOiJKV1QiLCJhbGciOiJIUzI1NiJ9..."
}
```

#### Connexion
```http
POST /api/auth/login
Content-Type: application/json

{
    "email": "john@example.com",
    "password": "password123"
}
```

#### Autres endpoints d'authentification
- `GET /api/auth/me` - Profil utilisateur (protégé)
- `POST /api/auth/logout` - Déconnexion (protégé)
- `POST /api/auth/refresh` - Rafraîchir le token (protégé)

### 📋 Gestion des Tâches (Routes Protégées)

Toutes les routes `/api/tasks/*` nécessitent un token JWT valide.

#### Créer une tâche
```http
POST /api/tasks
Authorization: Bearer <token>
Content-Type: application/json

{
    "title": "Terminer le projet",
    "description": "Finaliser l'API et les tests",
    "priority": "high",
    "due_date": "2025-09-24"
}
```

#### Autres endpoints de tâches
- `GET /api/tasks` - Lister les tâches
- `GET /api/tasks/{id}` - Voir une tâche
- `PUT /api/tasks/{id}` - Modifier une tâche
- `DELETE /api/tasks/{id}` - Supprimer une tâche

## 🔔 Notifications en Temps Réel

### Page de Notifications
Accédez à la page de notifications : `http://127.0.0.1:8000/notifications`

**Fonctionnalités :**
- Interface moderne et responsive
- Connexion avec token JWT
- Notifications automatiques lors de la création de tâches
- Historique des notifications
- Statut de connexion en temps réel

### Utilisation
1. Connectez-vous à l'API pour obtenir un token JWT
2. Ouvrez la page de notifications
3. Collez votre token dans le champ prévu
4. Cliquez sur "Se Connecter aux Notifications"
5. Créez une nouvelle tâche via l'API
6. Recevez la notification en temps réel!

## 🗄️ Base de Données

### Table `users`
```sql
CREATE TABLE users (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    full_name VARCHAR(255) NOT NULL,
    email VARCHAR(255) UNIQUE NOT NULL,
    phone_number VARCHAR(20),
    address TEXT,
    image VARCHAR(255),
    email_verified_at TIMESTAMP NULL,
    password VARCHAR(255) NOT NULL,
    remember_token VARCHAR(100),
    created_at TIMESTAMP NULL,
    updated_at TIMESTAMP NULL
);
```

### Table `tasks`
```sql
CREATE TABLE tasks (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    user_id BIGINT UNSIGNED NOT NULL,
    title VARCHAR(255) NOT NULL,
    description TEXT,
    completed BOOLEAN DEFAULT FALSE,
    due_date DATE,
    priority ENUM('low', 'medium', 'high') DEFAULT 'medium',
    created_at TIMESTAMP NULL,
    updated_at TIMESTAMP NULL,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
);
```

## 🛠️ Installation et Configuration

### Prérequis
- PHP 8.2+
- Composer
- MySQL/MariaDB
- Node.js et npm (pour les notifications front-end)

### Installation

1. **Cloner le projet**
```bash
git clone https://github.com/votre-username/todo-list-api.git
cd todo-list-api
```

2. **Installer les dépendances**
```bash
composer install
npm install
```

3. **Configuration de l'environnement**
```bash
cp .env.example .env
```

4. **Configurer la base de données dans `.env`**
```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=app-stage
DB_USERNAME=root
DB_PASSWORD=
```

5. **Générer les clés**
```bash
php artisan key:generate
php artisan jwt:secret
```

6. **Exécuter les migrations**
```bash
php artisan migrate
```

7. **Démarrer le serveur**
```bash
php artisan serve
```

### Configuration des Notifications (Optionnel)
Pour activer les vraies notifications WebSocket avec Pusher :

1. Créez un compte sur [Pusher](https://pusher.com)
2. Ajoutez vos clés dans `.env`:
```env
BROADCAST_CONNECTION=pusher
PUSHER_APP_ID=your-app-id
PUSHER_APP_KEY=your-key
PUSHER_APP_SECRET=your-secret
PUSHER_APP_CLUSTER=your-cluster
```

## 🧪 Tests

### Test Automatique
```bash
php test_api.php
```

### Test Manuel avec cURL

**1. Inscription :**
```bash
curl -X POST http://127.0.0.1:8000/api/auth/register \
  -H "Content-Type: application/json" \
  -d '{
    "full_name": "Test User",
    "email": "test@example.com",
    "phone_number": "+1234567890",
    "address": "123 Test St",
    "password": "password123",
    "password_confirmation": "password123"
  }'
```

**2. Créer une tâche :**
```bash
curl -X POST http://127.0.0.1:8000/api/tasks \
  -H "Content-Type: application/json" \
  -H "Authorization: Bearer YOUR_JWT_TOKEN" \
  -d '{
    "title": "Ma première tâche",
    "description": "Description de la tâche",
    "priority": "high"
  }'
```

### Test des Notifications
1. Ouvrez `http://127.0.0.1:8000/notifications`
2. Connectez-vous avec votre token JWT
3. Créez une tâche via l'API
4. Observez la notification en temps réel

## 🎯 Principes SOLID Appliqués

### **S** - Single Responsibility Principle
- `AuthService` : Gestion de l'authentification uniquement
- `TaskService` : Gestion des tâches uniquement
- `NotificationService` : Gestion des notifications uniquement

### **O** - Open/Closed Principle
- Services extensibles via héritage
- Événements permettant l'ajout de nouvelles fonctionnalités

### **L** - Liskov Substitution Principle
- Repositories interchangeables via interfaces

### **I** - Interface Segregation Principle
- Interfaces spécifiques pour chaque repository
- Contrats bien définis et focused

### **D** - Dependency Inversion Principle
- Controllers dépendent des abstractions (Services)
- Services dépendent des abstractions (Repository Interfaces)
- Injection de dépendances via le container Laravel

## 🏗️ Patterns Utilisés

### Repository Pattern
- **Avantages** : Séparation de la logique de données, testabilité
- **Implémentation** : Interfaces + Repositories concrets

### Service Pattern
- **Avantages** : Logique métier centralisée, réutilisabilité
- **Implémentation** : Services injectés dans les controllers

### Event-Driven Architecture
- **Avantages** : Découplage, extensibilité
- **Implémentation** : Événements Laravel pour notifications

## 📈 Fonctionnalités Avancées

### Scopes Eloquent
```php
// Utilisation des scopes dans le modèle Task
$user->tasks()->completed()->get();     // Tâches terminées
$user->tasks()->pending()->get();       // Tâches en attente
$user->tasks()->highPriority()->get();  // Tâches prioritaires
```

### Méthodes Utilitaires
```php
$task = Task::find(1);
$task->isOverdue();        // Vérifie si la tâche est en retard
$task->getPriorityLevel(); // Retourne le niveau de priorité (1-3)
```

## 🚀 URL de Production

**Serveur de développement :** `http://127.0.0.1:8000`

**Pages importantes :**
- API Base: `http://127.0.0.1:8000/api`
- Notifications: `http://127.0.0.1:8000/notifications`
- Documentation: Ce README

## 📝 Journalisation

Les notifications et erreurs sont automatiquement loggées :
- **Succès** : `storage/logs/laravel.log`
- **Erreurs** : Gestion gracieuse sans interruption du service

## 🤝 Contribution

1. Fork le projet
2. Créez une branche feature (`git checkout -b feature/nouvelle-fonctionnalite`)
3. Commit vos changements (`git commit -am 'Ajout nouvelle fonctionnalité'`)
4. Push vers la branche (`git push origin feature/nouvelle-fonctionnalite`)
5. Créez une Pull Request

## 📄 Licence

Ce projet est sous licence MIT. Voir le fichier [LICENSE](LICENSE) pour plus de détails.

## 👥 Auteur

**Votre Nom** - Développeur Full-Stack

## 🙏 Remerciements

- Laravel pour le framework exceptionnel
- JWT-Auth pour l'authentification JWT
- Pusher pour les notifications temps réel
- La communauté open source

---

**Status** : ✅ **Toutes les fonctionnalités sont implémentées et testées avec succès !**

- ✅ Authentification JWT complète
- ✅ CRUD des tâches avec protection
- ✅ Notifications en temps réel
- ✅ Architecture SOLID & patterns
- ✅ Documentation complète
- ✅ Tests fonctionnels

**Prêt pour la production !** 🚀