# Sembark Test – Multi Tenant URL Shortener (Laravel)

##  Project Overview

This is a **Multi-Tenant URL Shortener System** built in Laravel.

The system supports **role based access**:

* SuperAdmin → Manage Companies & Admins
* Admin → Manage Members & Create Short URLs
* Member → Create & View Short URLs

Each **Admin & Member belongs to a specific Company** and can only access data of their own company.

---

##  Features

✅ Role Based Authentication
✅ Multi-Tenant Company Architecture
✅ SuperAdmin Company Management
✅ Admin Member Management
✅ Company Wise Short URL Creation
✅ Private Short URL Redirect System
✅ Unique Short Code Generator
✅ Secure Authorization (Route + Controller Level)

---

## Tech Stack

* Laravel
* MySQL
* Blade
* Bootstrap (Barebones UI)

---

##  Project Setup

### 1️Clone Repository

```bash
git clone https://github.com/yudiakash/sembark-test.git
cd sembark-test
```

### 2️⃣ Install Dependencies

```bash
composer install
```

### 3️⃣ Create Environment File

```bash
cp .env.example .env
```

### 4️⃣ Generate App Key

```bash
php artisan key:generate
```

### 5️⃣ Configure Database

Update `.env`:

```
DB_DATABASE=sembark
DB_USERNAME=root
DB_PASSWORD=
```

###  Run Migration

```bash
php artisan migrate
```

###  Run Seeder

```bash
php artisan db:seed --class=UserSeeder

```

###  Run Project

```bash
php artisan serve
```

---

## 👤 Default Roles Flow

```
SuperAdmin
   → Create Company
        → Create Admin
             → Admin Login
                  → Create Members
                       → Create Short URLs
```

---

## 🔗 Short URL Redirect

Short URLs work like:

```
http://localhost:8000/s/{short_code}
```

Redirect happens via controller after validating access.

---

## 📂 Important Notes

* `vendor` folder is ignored in git
* Run `composer install` after cloning
* `.env` file is not committed for security
* Short URLs are company scoped

---

## ✨ Future Improvements

* Click Analytics Tracking
* Expiry Date for Short URLs
* Policy Based Authorization
* Company Global Query Scope
* Pagination & Search UI
* Dashboard Statistics

---

## 👨‍💻 Author

Akash Kumar
