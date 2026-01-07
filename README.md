# 🏥 CHU Passations - Gestionnaire des Passations

## 📋 Description

CHU Passations est une application web complète conçue pour gérer les passations de service au Centre Hospitalier Universitaire de Fès. Cette plateforme facilite la documentation, le suivi et la traçabilité des handovers entre différents membres du personnel médical et administratif.

## ✨ Caractéristiques Principales

- ✅ **Authentification Sécurisée** - Système de connexion robuste et sécurisé
- 📊 **Tableau de Bord Intuitif** - Vue d'ensemble complète de toutes les passations
- 📝 **Création de Passations** - Interface simplifiée pour créer de nouvelles passations
- ✏️ **Modification des Passations** - Édition facile des passations existantes
- 📜 **Historique Complet** - Traçabilité complète de toutes les opérations
- 📁 **Gestion des Fichiers** - Upload et gestion des documents associés
- 🔐 **Contrôle d'Accès** - Gestion des rôles et permissions

## 🖼️ Aperçu de l'Application

### Écran de Connexion
![Login Screen](LogInScreen.png)
*Interface de connexion sécurisée pour accéder à l'application*

### Tableau de Bord Principal
![Dashboard](DashboardScreen.png)
*Vue d'ensemble des passations actives et récentes*

### Écran de Passation
![Passation Screen](PassationScreen.png)
*Formulaire de création/consultation des passations*

### Écran de Modification
![Modification Screen](ModifScreen.png)
*Interface de modification des passations existantes*

### Historique et Suivi
![Historique](HistoriqScreen.png)
*Historique complet de toutes les passations effectuées*

## 🛠️ Stack Technologique

### Backend
- **Framework** : Laravel 10
- **Langage** : PHP
- **Base de Données** :  MySQL/PostgreSQL
- **Authentication** : Laravel Auth

### Frontend
- **Framework** :  Vue.js / React (selon la configuration)
- **Styling** :  Tailwind CSS
- **Build Tool** : Vite
- **Package Manager** : NPM

### Outils Additionnels
- **Process Manager** : PM2 (ecosystem. config.js)
- **Testing** : PHPUnit
- **Linting** : EditorConfig

## 🚀 Installation et Setup

### Prérequis
- PHP 8.0+
- Node.js 16+
- Composer
- Git

### Étapes d'Installation

1. **Cloner le Repository**
```bash
git clone https://github.com/b1l4l-sec/chu_passations.git
cd chu_passations
```

2. **Installer les dépendances PHP**
```bash
composer install
```

3. **Installer les dépendances Node.js**
```bash
npm install
```

4. **Configurer l'environnement**
```bash
cp .env.example .env
php artisan key:generate
```

5. **Configurer la base de données**
```bash
# Éditer le fichier .env avec vos paramètres de BD
php artisan migrate
```

6. **Compiler les assets**
```bash
npm run build
```

7. **Démarrer l'application**
```bash
php artisan serve
```

L'application sera accessible à `http://localhost:8000`

## 📁 Structure du Projet

```
chu_passations/
├── app/                    # Code applicatif Laravel
├── bootstrap/              # Fichiers de démarrage
├── config/                 # Fichiers de configuration
├── database/               # Migrations et seeders
├── public/                 # Fichiers publics
├── resources/              # Vues et assets
├── routes/                 # Définition des routes
├── storage/                # Stockage des fichiers
├── tests/                  # Tests unitaires
├── . env.example            # Exemple de configuration
├── composer.json           # Dépendances PHP
├── package.json            # Dépendances Node.js
├── vite.config.js          # Configuration Vite
├── tailwind.config.js      # Configuration Tailwind
└── server.js               # Serveur personnalisé
```

## 🔧 Configuration

### Variables d'Environnement
Consultez le fichier `.env.example` pour les variables nécessaires :
- `APP_NAME` - Nom de l'application
- `APP_ENV` - Environnement (local, production)
- `DB_*` - Paramètres de base de données
- Autres configurations spécifiques

Pour plus de détails sur la configuration, consultez [. env.example](.env.example)

## 📤 Gestion des Fichiers

Pour des informations détaillées sur le téléchargement et la gestion des fichiers, consultez [FILE_UPLOAD_README.md](FILE_UPLOAD_README.md)

## 🐛 Correctifs Appliqués

Un historique complet des correctifs et amélirations apportées est disponible dans [FIXES_APPLIED.md](FIXES_APPLIED.md)

## 🤝 Contribution

Les contributions sont bienvenues ! Pour contribuer : 

1. Fork le projet
2. Créer une branche pour votre fonctionnalité (`git checkout -b feature/AmazingFeature`)
3. Commit vos changements (`git commit -m 'Add some AmazingFeature'`)
4. Push vers la branche (`git push origin feature/AmazingFeature`)
5. Ouvrir une Pull Request

## 📝 Licence

Ce projet est sous licence MIT.  Consultez le fichier LICENSE pour plus de détails.

## 👤 Auteur

**b1l4l-sec**
- GitHub:  [@b1l4l-sec](https://github.com/b1l4l-sec)

## 📧 Support

Pour toute question ou problème, veuillez ouvrir une issue sur le [GitHub Repository](https://github.com/b1l4l-sec/chu_passations/issues)

## 🙏 Remerciements

- Laravel Framework
- Vue.js Community
- Tailwind CSS
- Tous les contributeurs et utilisateurs

---

**Dernière mise à jour** :  Janvier 2026

Construit avec ❤️ pour le CHU de Fès
