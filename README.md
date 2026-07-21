# OCP - Gestion de Projet

Application de gestion de projets et tâches développée dans le cadre d'un stage de fin d'études à l'Office Chérifien des Phosphates (OCP).

## Stack Technique

- **Backend** : PHP 7/8 procédural + MySQL
- **Frontend** : HTML, CSS (Bootstrap), JavaScript (jQuery)
- **Desktop** : Electron 13 (embarque PHP via `php-server-manager`)
- **Mail** : PHPMailer

## Structure du Projet

```
gestion-projet-ocp/
├── main.js                  # Point d'entrée Electron
├── preload.js               # Script de préchargement Electron
├── package.json             # Configuration Electron
├── .gitignore
├── README.md
├── database/
│   └── schema.sql           # Structure complète de la base de données
├── src/                     # Application web PHP
│   ├── index.php            # Point d'entrée (redirige vers connexion)
│   ├── classes/             # Modèles PHP (DAO, Employe, Projet, Tache, etc.)
│   ├── controllers/         # Contrôleurs (30 fichiers CRUD)
│   ├── template/            # Vues (pages admin & employé)
│   ├── images/              # Images de l'application
│   ├── mailer/              # PHPMailer
│   ├── assets/              # Assets frontend (CSS, JS, icônes)
│   └── notification.js      # Notifications temps réel
├── OCP_GPP-win32-x64/       # Build Electron packagé
└── icons/                   # Icônes de l'application
```

## Installation & Démarrage

### Prérequis

- Node.js 14+
- PHP 7.4+ (dans le PATH ou copié dans `OCP_GPP-win32-x64/resources/app/php/`)
- MySQL 5.7+

### Base de données

1. Créez une base MySQL nommée `stage_ocp`
2. Importez le fichier `database/schema.sql` :
   ```bash
   mysql -u root -p stage_ocp < database/schema.sql
   ```
3. Les identifiants par défaut :
   - **Admin** : username `admin`, password `password`
   - Les comptes employés sont créés via l'interface admin

### Version Web

```bash
cd src
php -S localhost:8000
```

Ouvrez http://localhost:8000 dans votre navigateur.

### Version Desktop (Electron)

```bash
npm install
npm start
```

### Version Build

```bash
npm install -g electron-builder
npm run dist
```

## Fonctionnalités

- **Gestion des employés** : CRUD, profils, photos
- **Gestion des projets** : CRUD, suivi d'avancement, rapports
- **Gestion des tâches** : CRUD, assignation aux employés, validation
- **Messagerie interne** : échange de messages entre employés
- **Notifications** : système de notification en temps réel
- **Authentification** : Admin + Employés
- **Dashboard** : statistiques et indicateurs
- **Mot de passe oublié** : réinitialisation par email
- **Export** : rapports PDF
