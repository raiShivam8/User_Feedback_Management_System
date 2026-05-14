# 🎓 Student Feedback Management System

A modern and responsive Student Feedback Management System built using PHP, MySQL, PDO, HTML, and CSS.

This project includes user authentication, role-based access, admin dashboard, feedback management, and a professional responsive UI.

---

# 🚀 Features

## 👤 User Features
- User Registration
- User Login
- Submit Feedback
- Session Authentication

## 👨‍💼 Admin Features
- Admin Dashboard
- View All Users
- View User Feedback
- Responsive Sidebar
- Professional Tables
- Secure Admin Access

---

# 🛠️ Technologies Used

- PHP
- MySQL
- PDO
- HTML5
- CSS3
- JavaScript
- XAMPP

---

# 📂 Folder Structure

```txt
project-folder/
│
├── assets/
│   └── css/
│       └── admin.css
│
├── config/
│   └── db.php
│
├── admin.php
├── login.php
├── register.php
├── logout.php
├── submit.php
└── index.php
```

---

# ⚙️ Installation Guide

## 1️⃣ Clone Repository

```bash
git clone https://github.com/yourusername/student-feedback-system.git
```

---

## 2️⃣ Move Project

Move the project folder to:

```txt
C:\xampp\htdocs\
```

---

## 3️⃣ Create Database

Create a database named:

```sql
student_feedback
```

---

## 4️⃣ Create Tables

### Users Table

```sql
CREATE TABLE users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    firstname VARCHAR(100),
    lastname VARCHAR(100),
    gender VARCHAR(20),
    email VARCHAR(100) UNIQUE,
    password VARCHAR(255),
    role VARCHAR(20)
);
```

### Submissions Table

```sql
CREATE TABLE submissions (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_name VARCHAR(100),
    message TEXT
);
```

---

## 5️⃣ Configure Database

Update `config/db.php`

```php
<?php
$conn = new PDO("mysql:host=localhost;dbname=student_feedback","root","");
?>
```

---

## 6️⃣ Run Project

Open browser:

```txt
http://localhost/project-folder/
```

---

# 🔑 Admin Login

Create admin manually in database:

```sql
INSERT INTO users(firstname, lastname, gender, email, password, role)
VALUES(
'Admin',
'User',
'Male',
'admin@gmail.com',
'123456',
'admin'
);
```

---

# 📱 Responsive Design

- Desktop ✅
- Tablet ✅
- Mobile ✅

---

# 🔒 Security Features

- Session Authentication
- Role-Based Access
- PDO Connection
- SQL Injection Protection

---

# 📸 Screenshots

Add screenshots here:

```md
![Dashboard](screenshots/dashboard.png)
```

---

# 📈 Future Improvements

- Password Hashing
- Search Functionality
- CRUD Operations
- Pagination
- Analytics Dashboard
- Dark Mode

---

# 👨‍💻 Author

**Shivam Rai**

---

# ⭐ Support

If you like this project, give it a ⭐ on GitHub.
