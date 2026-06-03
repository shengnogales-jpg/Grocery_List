# 🛒 Grocery List Management System
### Laravel 11 Final Project

---

## ✅ Complete Setup (Step by Step)

### REQUIREMENTS
- PHP 8.2+
- Composer
- XAMPP (MySQL)
- Git (optional)

---

### STEP 1 — Extract the ZIP
Extract `grocery-list-laravel.zip` somewhere, e.g.:
```
C:\xampp\htdocs\grocery-list\
```

---

### STEP 2 — Open Terminal in the Project Folder
Right-click the folder → Open Terminal (or use VS Code terminal)

---

### STEP 3 — Install Dependencies
```bash
composer install
```
This downloads Laravel and all packages into `/vendor`. Wait for it to finish.

---

### STEP 4 — Generate App Key
```bash
php artisan key:generate
```

---

### STEP 5 — Setup Database
1. Open **phpMyAdmin** → http://localhost/phpmyadmin
2. Click **New** → Create database named: `grocery_list_db`
3. Click Create

---

### STEP 6 — Run Migrations & Seed
```bash
php artisan migrate --seed
```
This creates all tables + sample data.

---

### STEP 7 — Add Default Profile Picture
Download any small avatar image (or use the default.svg already in the folder).
Save it as `default.png` inside:
```
public/uploads/profiles/default.png
```
Quick option — run this command to copy the included SVG:
```bash
# Windows (PowerShell):
copy public\uploads\profiles\default.svg public\uploads\profiles\default.png

# Mac/Linux:
cp public/uploads/profiles/default.svg public/uploads/profiles/default.png
```

---

### STEP 8 — Run the App
```bash
php artisan serve
```

Open browser: **http://127.0.0.1:8000**

---

## 🔑 Demo Login Credentials
| Name | Email | Password |
|------|-------|----------|
| Juan dela Cruz | admin@gmail.com | password |
| Maria Santos | maria@gmail.com | password |

---

## 📋 Features Checklist
- [x] Registration Page (with validation + toast)
- [x] Login Page (with validation)
- [x] Dashboard (Chart.js — category doughnut + monthly bar chart)
- [x] Users Management CRUD (Add/Edit/Delete + toasts)
- [x] Grocery List Module CRUD (Add/Edit/Delete + toasts, per logged-in user)
- [x] User Profile (Edit info, Change password, Upload picture)
- [x] Bootstrap 5 Sidebar Navigation
- [x] Toast Notifications throughout

---

## 📁 Key Files
```
routes/web.php                          ← All routes
app/Http/Controllers/
  AuthController.php                    ← Register & Login
  DashboardController.php               ← Dashboard + charts
  UserController.php                    ← Users CRUD
  GroceryController.php                 ← Grocery CRUD
  ProfileController.php                 ← Profile + picture upload
app/Models/
  User.php
  GroceryItem.php
resources/views/
  layouts/app.blade.php                 ← Sidebar + Navbar + Toasts
  layouts/auth.blade.php                ← Login/Register layout
  auth/login.blade.php
  auth/register.blade.php
  dashboard/index.blade.php
  users/index.blade.php
  grocery/index.blade.php
  profile/index.blade.php
database/migrations/                    ← Table structures
database/seeders/DatabaseSeeder.php     ← Sample data
```

---

## 🎨 Tech Stack
- Laravel 11
- Bootstrap 5
- Bootstrap Icons
- Chart.js 4

---

*Final Project — IT/CS Subject*
