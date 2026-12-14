# 📚 Library Management System (LMS)

A web-based **Library Management System (LMS)** designed to automate, streamline, and centralize the daily operations of a library. Built with pure **HTML5, CSS3, PHP, and MySQL** (without external JavaScript frameworks), this system replaces manual paper-based workflows with a secure, role-based digital platform.

---

## 🚀 Key Features & User Roles

The system implements **Role-Based Access Control (RBAC)** with three distinct roles:

### 👨‍🎓 1. Student
* **Account Registration & Login:** Create a student account and securely sign in.
* **Search & Filter Catalog (OPAC):** Search for books by title, author, ISBN, or filter by category.
* **Book Details & Borrowing Requests:** View book availability and submit borrowing requests for available copies.
* **Borrowing History:** Track pending requests, active loans, due dates, and past borrowing records.

### 📖 2. Librarian
* **Borrowing Request Management:** Review incoming student borrowing requests and approve or reject them.
* **Loan & Return Tracking:** Automatically set 14-day due dates upon approval and record book returns to restore availability.
* **Book Catalog Management:** Add new books with cover images, update book details, and delete books (protected against deleting currently borrowed books).

### 🛡️ 3. Administrator (Admin)
* **User Account Management:** Create, view, update, and delete Student, Librarian, and Admin accounts.
* **Security Enforcement:** Passwords are securely hashed using PHP `password_hash()`.

---

## 🛠️ Technologies Used

* **Frontend:** HTML5, CSS3 (Pure CSS Modals & Responsive Grid/Flexbox)
* **Backend:** PHP (Procedural with Prepared Statements `mysqli` for SQL Injection protection)
* **Database:** MySQL / MariaDB
* **Local Server Environment:** XAMPP (Apache + MySQL)

---

## 📂 Project Structure

```text
Library-Management-System/
│
├── img/                   # Book cover images
├── db.php                 # Database connection configuration
├── register.php           # Student registration page
├── login.php              # Role-based authentication page
├── logout.php             # Session termination script
├── search.php             # Book search, filtering & borrow request modal
├── search.css             # Stylesheet for search & catalog
├── history.php            # Student borrowing history page
├── history.css            # Stylesheet for borrowing history
├── librarian.php          # Librarian dashboard (requests & book management)
├── librarian.css          # Stylesheet for librarian portal
├── admin.php              # Admin dashboard (user management)
├── admin.css              # Stylesheet for admin panel
├── lms_db.sql             # Exported MySQL database schema
└── README.md              # Project documentation
```

---

## ⚙️ How to Run Locally (XAMPP)

1. **Clone or Download** this repository into your XAMPP `htdocs` directory:
   ```bash
   C:\xampp\htdocs\Library-Management-System
   ```
2. Open **XAMPP Control Panel** and start **Apache** and **MySQL**.
3. Open **phpMyAdmin** (`http://localhost/phpmyadmin`).
4. Create a new database named **`lms_db`**.
5. Select `lms_db`, go to the **Import** tab, choose the `lms_db.sql` file from the project folder, and click **Go**.
6. Open your browser and navigate to:
   ```text
   http://localhost/Library-Management-System/login.php
   ```

---

## 👥 Project Team

Prepared for the **Software Engineering** course:

| Student Name | Student Code |
| :--- | :--- |
| **Reem Diab Mohamed** | `202420366` |
| **Rana Sapry Salama** | `202420234` |
| **Basmala Emad Eprahem** | `202420280` |
| **Yasmen Abdelsamee Mohamed** | `202420053` |
| **Manal Mohamed Abdalah** | `202420316` |

* **Instructor:** Dr. Melad Aboelkhar
* **Teaching Assistant:** TA. Mohamed Karam