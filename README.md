# 🍽️ Li N Si Restaurant- PHP MySQL Web Application

**Li N Si** is a web-based restaurant management project developed using **PHP 8.2** and **MySQL**, running locally on **XAMPP**.  
The system includes two main sections: a **User Website** and an **Admin Dashboard** for managing restaurant operations.

---

## 🧩 Project Overview

This project provides basic restaurant website features such as:

- User registration and login system
- Menu display and ordering
- Admin panel for managing menu, users, and orders
- Secure authentication system
- Database-driven content

---

### 📱 User Interface
| Signin Screen | Signup Screen |
|---------------|---------------|
| ![Login](screenshot/photo_2025-12-21_19-06-10.jpg) | ![Dashboard](screenshot/photo_2025-12-21_19-06-11.jpg) |

| Home | Dashboard |
|------|-----------|
| ![Feature 1](screenshot/photo_2025-12-21_19-06-13.jpg) | ![Feature 2](screenshot/photo_2025-12-21_19-05-12.jpg) |
| ![Feature 1](screenshot/photo_2025-12-21_19-05-19.jpg) | ![Feature 2](screenshot/photo_2025-12-21_19-05-25.jpg) |
| ![Feature 1](screenshot/photo_2025-12-21_19-05-28.jpg) | ![Feature 2](screenshot/photo_2025-12-21_19-05-31.jpg) |
| ![Feature 1](screenshot/photo_2025-12-21_19-05-36.jpg) | ![Feature 2](screenshot/photo_2025-12-21_19-05-39.jpg) |

| Menu | Page |
|------|------|
| ![Feature 1](screenshot/photo_2025-12-21_19-05-41.jpg) | ![Feature 2](screenshot/photo_2025-12-21_19-05-43.jpg) |
| ![Feature 1](screenshot/photo_2025-12-21_19-05-48.jpg) | ![Feature 2](screenshot/photo_2025-12-21_19-05-49.jpg) |
| ![Feature 1](screenshot/photo_2025-12-21_19-05-51.jpg) | ![Feature 2](screenshot/photo_2025-12-21_19-05-52.jpg) |
| ![Feature 1](screenshot/photo_2025-12-21_19-06-02.jpg) | ![Feature 2](screenshot/photo_2025-12-21_19-06-04.jpg) |

### 📱 User 
| Order | Profile |
|-------|---------|
| ![Feature 1](screenshot/photo_2025-12-21_19-06-15.jpg) | ![Feature 2](screenshot/photo_2025-12-21_19-06-19.jpg) |
| ![Feature 1](screenshot/photo_2025-12-21_19-06-24.jpg) | ![Feature 2](screenshot/photo_2025-12-21_19-06-26.jpg) |
| ![Feature 1](screenshot/photo_2025-12-21_19-05-04.jpg) | 

### Admin Dashboard
| Admin | Page |
|-------|------|
| ![Feature 1](screenshot/photo_2025-12-21_19-06-27.jpg) | ![Feature 2](screenshot/photo_2025-12-21_19-06-29.jpg) |
| ![Feature 1](screenshot/photo_2025-12-21_19-06-30.jpg) | ![Feature 2](screenshot/photo_2025-12-21_19-05-54.jpg) |
| ![Feature 1](screenshot/photo_2025-12-21_19-05-57.jpg) | ![Feature 2](screenshot/photo_2025-12-21_19-05-59.jpg) |
| ![Feature 1](screenshot/photo_2025-12-21_19-04-36.jpg) | ![Feature 2](screenshot/photo_2025-12-21_19-04-33.jpg) |
| ![Feature 1](screenshot/photo_2025-12-21_19-04-59.jpg) | ![Feature 2](screenshot/photo_2025-12-21_19-05-02.jpg) |

---

## 🛠️ Technology Stack

| Component         | Technology           |
| ----------------- | -------------------- |
| **Language**      | PHP 8.2              |
| **Database**      | MySQL                |
| **Web Server**    | Apache (XAMPP)       |
| **Database Port** | 3304                 |
| **Frontend**      | HTML, CSS, Bootstrap |
| **Backend**       | PHP (Procedural)     |

---

## ⚙️ Installation & Setup Guide

Follow these steps to set up and run the project locally:

### 1️⃣ Prerequisites

- Install [XAMPP](https://www.apachefriends.org/index.html)
- PHP version: **8.2 or higher**
- Web browser (Chrome, Edge, Firefox, etc.)

---

### 2️⃣ Project Setup

1. Copy or clone the project folder into your **htdocs** directory:

```

C:\xampp\htdocs\test

```

2. Start **Apache** and **MySQL** in XAMPP Control Panel.

3. Ensure your MySQL service runs on **port 3304**.  
   If not, update XAMPP’s MySQL port to 3304 in:

- `my.ini` file under `[mysqld]` section
- phpMyAdmin configuration if required

⚠️ _Do NOT change the port number inside the project files_, as it is already hardcoded in many PHP scripts.

### 3️⃣ Database Setup

1. Open your browser and go to:

[http://localhost/phpmyadmin](http://localhost/phpmyadmin)

2. Create a new database:
   restaurant_db

3. Import the provided SQL file:
   restaurant_db.sql

This file is located inside the project folder.

### 4️⃣ Run the Application

Once the setup is complete, open your browser and visit:

- **User Website:**

[http://localhost/test/index.php](http://localhost/test/index.php)

- **Admin Login Page:**

[http://localhost/test/admin/](http://localhost/test/admin/)

---

## 🔐 Default Credentials

| Role | Email | Password |
| **Admin** | admin@gmail.com | admin2024 |

You can also register a new user account from the user website to test login and ordering features.

---

## 🗃️ Database Information

- **Database Name:** `restaurant_db`
- **Database File:** `restaurant_db.sql`
- **MySQL Port:** `3304`

## 📁 Project Structure (Simplified)

test/
│
├── admin/ # Admin dashboard
├── assets/ # CSS, JS, Images
├── includes/ # Common PHP files (config, db connection, etc.)
├── user/ # User-side pages
├── index.php # Main landing page
├── restaurant_db.sql # Database file
└── README.md # Project documentation

---

## 🚀 Features

- Responsive restaurant website layout
- User registration and login system
- Menu browsing and order placement
- Admin management panel
- Database-driven content
- PHP + MySQL CRUD operations

---

## 🧰 Troubleshooting

### 1. Port Errors

If your MySQL runs on a different port, update XAMPP’s configuration to **3304** instead of changing any project files.

### 2. Database Connection Error

Check your database credentials in `includes/db.php` or similar connection files.  
Ensure:

```php
$servername = "localhost";
$username   = "linproject";
$password   = "linproject";
$database   = "restaurant_db";
$port       = "3304";
```

### 3. Blank Page or 500 Error

Enable error reporting in `php.ini` or add:

```php
error_reporting(E_ALL);
ini_set('display_errors', 1);
```

## 📜 License

This project is for **educational and testing purposes** only.
Feel free to modify and enhance it for learning or academic use.

## 👨‍💻 Author

Developed by **Sivlin Chhay**
Environment: XAMPP + PHP 8.2 + MySQL (Port 3304)
