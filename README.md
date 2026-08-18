# 🌱 CLS Consulting

CLS Consulting is a **PHP and MySQL/MariaDB web application** developed for a company specializing in **electrical installations, renewable energy, and energy consulting**.

The platform allows users to discover the company's services and projects, read news, contact the company, and submit job applications. It also includes an **administration interface** for managing the website.

## 🚀 Features

### 👤 User Features

* User registration and login
* Personal account management
* View company services
* View completed projects
* Read news articles
* Contact the company
* Submit job applications
* Manage submitted requests

### 🔐 Administration Features

* Administrator authentication
* Admin dashboard
* Manage projects
* Create and edit news articles
* Manage contact requests
* Manage job applications
* Organize requests by priority
* Content editing with CKEditor

## 🛠️ Technologies

* PHP
* MySQL / MariaDB
* PDO
* HTML5
* CSS3
* JavaScript
* CKEditor
* Apache

## 📁 Project Structure

```text
projet/
├── accueil.php
├── accueiladminv2.php
├── actualites.php
├── actualitesadmin.php
├── apropos.php
├── contacter.php
├── inscription.php
├── login.php
├── moncompte.php
├── postuler.php
├── projets.php
├── projetsadmin.php
├── services_M.php
├── css/
├── images/
├── ckeditor5/
├── db_connection.php
├── conf.inc.php
└── Last_db.sql
```

## ⚙️ Installation

### 1. Clone the repository

```bash
git clone YOUR_REPOSITORY_URL
cd projet
```

### 2. Set up the database

Create a MySQL/MariaDB database named:

```text
CLS
```

Then import:

```text
Last_db.sql
```

Example:

```bash
mysql -u root -p CLS < Last_db.sql
```

### 3. Configure the database

Edit the file:

```text
conf.inc.php
```

and configure your database credentials.

### 4. Start the website

Place the project inside your Apache web directory and open:

```text
http://localhost/projet/accueil.php
```

## 🎯 Project Goal

The goal of this project is to provide **CLS Consulting** with a complete web platform for presenting its services in electricity, renewable energy, photovoltaic systems, charging stations, and consulting.

The website also provides tools for customer communication, job applications, and website administration.

## 👥 Team

* **Maxime Renaux**
* **Adam Ziani**
* **Ali Uçar**
* **Ena Pasic**

## 📚 Academic Project

This project was developed as part of a **web development project**.

---

🌱 **CLS Consulting — Electrical solutions for a more sustainable future.**
