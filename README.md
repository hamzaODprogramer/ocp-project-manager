<div align="center">
  <img src="src/images/logo_h.png" alt="OCP" height="64" />

  # OCP Gestion de Projet

  **Project and task management desktop application**

  [![Electron](https://img.shields.io/badge/Electron-13-47848F?style=flat-square&logo=electron)](https://www.electronjs.org)
  [![PHP](https://img.shields.io/badge/PHP-7%2F8-777BB4?style=flat-square&logo=php)](https://php.net)
  [![MySQL](https://img.shields.io/badge/MySQL-5.7%2B-4479A1?style=flat-square&logo=mysql)](https://mysql.com)
  [![Bootstrap](https://img.shields.io/badge/Bootstrap-4-7952B3?style=flat-square&logo=bootstrap)](https://getbootstrap.com)

  [Overview](#overview) • [Features](#features) • [Tech Stack](#tech-stack) • [Getting Started](#getting-started) • [Usage](#usage) • [Project Structure](#project-structure)
</div>

## Overview

OCP Gestion de Projet is a project and task management application developed as part of an end-of-studies internship (PFE) at **OCP (Office Chérifien des Phosphates)** in 2023.

The application provides a complete workflow for managing employees, projects, and tasks within an organization. It features two access roles — **Admin** and **Employee** — each with tailored interfaces. The frontend is built with Bootstrap and jQuery, and runs on an embedded PHP server delivered through an **Electron** desktop wrapper for a native experience.

> [!NOTE]
> This project was developed as part of a final-year engineering internship. It is not an official OCP product.

## Features

| Area | Capabilities |
|---|---|
| **Employees** | CRUD management, profile photos, individual accounts, online status tracking |
| **Projects** | CRUD management, progress tracking (percentage based on completed tasks), project reports, validation workflow |
| **Tasks** | CRUD management, employee assignment with CIN validation, ranked ordering, time tracking, task validation by project lead |
| **Messaging** | Internal real-time messaging between employees |
| **Notifications** | Real-time notification system for admin and employees (polling-based) |
| **Dashboard** | Statistics with charts (employee count, project distribution, gender repartition), latest activity feed |
| **Authentication** | Dual-role system (Admin / Employee) with secure password hashing (bcrypt) |
| **Password Reset** | Forgot password workflow with email-based recovery |
| **Reports & History** | Project/task reports, automatic history logging on delete |

## Tech Stack

| Layer | Technology |
|---|---|
| **Desktop Shell** | Electron 13 |
| **Backend** | PHP 7/8 (procedural + OOP) |
| **Database** | MySQL 5.7+ |
| **Frontend** | HTML5, CSS3, Bootstrap 4, JavaScript (jQuery) |
| **Charts** | ApexCharts, Chart.js, C3.js, Morris.js |
| **Rich Text** | CKEditor |
| **Email** | PHPMailer |
| **Icons** | Font Awesome, Feather Icons, Material Design Icons, and 14 more icon sets |

## Getting Started

### Prerequisites

- [Node.js](https://nodejs.org) 14+
- [PHP](https://php.net) 7.4+ (must be available in your PATH)
- [MySQL](https://mysql.com) 5.7+

### Database Setup

1. Create a MySQL database named `stage_ocp`:
   ```sql
   CREATE DATABASE IF NOT EXISTS stage_ocp DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
   ```

2. Import the schema:
   ```bash
   mysql -u root -p stage_ocp < database/schema.sql
   ```

> [!TIP]
> Default admin credentials: **username** `admin`, **password** `password`. Employee accounts are created through the admin interface.

### Run as Web App

```bash
php -S localhost:8000 -t src
```

Open [http://localhost:8000](http://localhost:8000) in your browser.

### Run as Desktop App (Electron)

```bash
npm install
npm start
```

This launches the Electron window, which automatically starts the PHP server on port 8080 and loads the application.

> [!IMPORTANT]
> PHP must be available in your PATH, or you can copy `php.exe` to `OCP_GPP-win32-x64/resources/app/php/` for the portable build.

### Build Distribution

```bash
npm install -g electron-builder
npm run dist
```

## Usage

### Admin Role

After logging in as admin, you can:

- View the **Dashboard** with statistics (employee/project/task counts, charts)
- **Manage employees**: add, edit, delete, and view employee profiles
- **Manage projects**: add, edit, delete, assign project leads, track progress
- **View tasks**: monitor all tasks across projects
- **Handle notifications**: system-wide admin notifications
- **Manage accounts**: update admin credentials and view employee accounts
- **Contact employees**: send messages through the internal system

### Employee Role

Each employee receives a unique account (auto-generated when added by admin). Employees can:

- View assigned **projects** and their progress
- View and update assigned **tasks**
- Submit **task reports**
- View personal **notifications**
- Send and receive **internal messages**
- Update their **profile** and account password
- View **project/task history**

## Project Structure

```
ocp-gestion-projet/
├── main.js                   # Electron main process — spawns PHP server
├── preload.js                # Electron preload script
├── package.json              # Node.js dependencies (Electron)
├── database/
│   └── schema.sql            # Full MySQL schema (11 tables)
├── src/                      # PHP web application
│   ├── index.php             # Entry point (redirects to login)
│   ├── classes/              # PHP models (DAO, Employe, Projet, Tache, Login, etc.)
│   ├── controllers/          # 30 controller files (CRUD + auth)
│   ├── template/vertical/
│   │   ├── main/             # 23 view templates (admin & employee pages)
│   │   └── src/              # Compiled CSS, JS, SCSS
│   ├── assets/               # Frontend libraries (Bootstrap, jQuery, 78 vendor packages)
│   ├── images/               # Application images and icons
│   ├── mailer/               # PHPMailer integration
│   └── notification.js       # Real-time notification polling
└── OCP_GPP-win32-x64/        # Pre-built Electron distribution (Windows x64)
```
