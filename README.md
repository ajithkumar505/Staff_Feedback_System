# Staff Feedback Management System
**Developed by Ajithkumar S**

## 📁 Folder Structure
```
staff_feedback/
├── index.php              ← Landing page
├── includes/
│   ├── config.php         ← DB connection + session
│   └── auth.php           ← Login check functions
├── admin/
│   ├── login.php          ← Admin login
│   ├── dashboard.php      ← Dashboard with charts
│   ├── staff.php          ← Manage staff (CRUD)
│   ├── students.php       ← View students
│   ├── departments.php    ← Manage departments
│   ├── feedbacks.php      ← View all feedback + PDF export
│   ├── analytics.php      ← Charts & analytics
│   ├── header.php         ← Sidebar layout
│   ├── footer.php         ← Scripts
│   └── logout.php
├── student/
│   ├── login.php          ← Student login
│   ├── register.php       ← Student registration
│   ├── dashboard.php      ← Student dashboard
│   ├── submit_feedback.php← Star rating feedback form
│   ├── history.php        ← Feedback history
│   ├── profile.php        ← Profile management
│   └── logout.php
└── sql/
    └── database.sql       ← Import this first!
```

## 🚀 Setup Steps

### Step 1: XAMPP
1. Start Apache + MySQL in XAMPP Control Panel

### Step 2: Database
1. Open browser → http://localhost/phpmyadmin
2. Click "New" → Create database: `staff_feedback_db`
3. Click "Import" → Choose `sql/database.sql` → Click Go

### Step 3: Copy Project
1. Copy `staff_feedback` folder to:
   - Windows: `C:/xampp/htdocs/staff_feedback`
   - Mac: `/Applications/XAMPP/htdocs/staff_feedback`

### Step 4: Run
Open browser → http://localhost/staff_feedback

## 🔑 Login Credentials

**Admin:**
- URL: http://localhost/staff_feedback/admin/login.php
- Username: `admin`
- Password: `password`

**Student:**
- URL: http://localhost/staff_feedback/student/login.php
- Register first at: http://localhost/staff_feedback/student/register.php

## ✨ Features
- ✅ Admin: Dashboard, Staff CRUD, Student Management, Analytics
- ✅ Student: Register/Login, Submit Feedback with Star Rating, History, Profile
- ✅ Charts: Bar, Doughnut, Line (Chart.js)
- ✅ Dark Mode toggle
- ✅ PDF Export (Print to PDF)
- ✅ Responsive (Bootstrap 5)
- ✅ Duplicate feedback prevention
- ✅ Search & Filter
