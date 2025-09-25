# 🎓 Course Management System

A full-featured **Course Management System** built with **Laravel** that supports multiple user roles (Super Admin, Instructor, Student), real-time chat, reports generation, and third-party login integrations.

---

## 🚀 Features

### 🔐 Authentication
- Login & registration with:
  - **GitHub OAuth**
  - **Google OAuth**
  - Classic email/password
- **reCAPTCHA** integration for spam protection

---

### 👤 User Roles & Dashboards
#### 1. **Super Admin**
- Full access to the system
- Manage:
  - **Courses** (list, create, reports)
  - **Instructors** (list, create, reports)
  - **Assignments** (list, edit, reports)
  - **Roles** (list, create, edit)
  - **My Learning**
- Dashboard includes charts & analytics (total instructors, students, income, etc.)

#### 2. **Instructor**
- Dashboard with assignment & student statistics
- Manage only their own content:
  - **Courses** (list & create in own category)
  - **Assignments** (create, show, edit, grade students)
  - **Reports** (generate reports on their data)
- Can view instructors list and their enrolled courses (My Learning)

#### 3. **Student**
- Dashboard shows:
  - Assignments of enrolled courses
  - Grades of submissions
- Manage:
  - **My Learning** (view enrolled courses)
  - **Assignments** (view & submit for enrolled courses)
- Can view instructors list

---

### 💬 Chat & Communication
- Real-time messaging between instructors and students  
- Built with **Livewire**, **Pusher**, and **Laravel Echo**

---

### 📧 Email Notifications
- SMTP email integration for:
  - Registration confirmation
  - Assignment submission
  - Assignment grading (student receives grade via email)

---

### ⚙️ General Features
- **Edit Profile** (update name, profile image, phone, etc.)
- **Reports Generation** for Super Admin & Instructors
- Modern UI with:
  - Bootstrap  
  - Alpine.js  
  - SweetAlert  

---

## 🛠️ Tech Stack

- **Backend:** Laravel, Livewire  
- **Frontend:** JavaScript, jQuery, Alpine.js, Bootstrap, SweetAlert  
- **Real-time:** Pusher, Laravel Echo  
- **Authentication:** Laravel Breeze, Socialite (GitHub & Google)  
- **Security:** reCAPTCHA  
- **Database:** MySQL  
- **Emails:** SMTP  

---



🧑‍💻 Default Accounts

Super Admin account is created by default via seeders.
(Update .env or check seed file for credentials.)





📊 Future Improvements

Add course categories management via UI

Add payment gateway integration

Add video conferencing integration for live lectures