# FacultyDesk – Instructor and Staff Management System

FacultyDesk is a web-based **Instructor and Staff Management System (IMS)** developed using Laravel. It helps educational institutions manage instructors, staff members, attendance, leave requests, holidays, salaries, payroll, and financial records through a centralized system.

---

## Project Overview

FacultyDesk is designed to simplify administrative operations within an educational institution by providing organized employee management and payroll functionality.

The system provides role-based access to administrative and financial operations to help protect sensitive information and maintain controlled workflows.

## Features

### 👨‍🏫 Instructor Management
- Create and manage instructor profiles.
- Store contact information and professional details.
- Manage departments, designations, qualifications, and joining dates.
- Upload instructor profile photos.
- View and update instructor records.

### 👥 Staff Management
- Register and manage staff members.
- Maintain employee information and records.
- Manage staff departments, designations, and employment details.

### 🕒 Attendance Management
- Record employee attendance.
- Manage attendance records.
- Track check-in and check-out information.

### 📅 Leave Management
- Create and manage leave records.
- Maintain employee leave information.

### 🗓️ Holiday Management
- Create and manage institutional holidays.
- Maintain holiday dates and descriptions.

### 💰 Salary and Payroll Management
- Manage instructor salary records.
- Generate monthly payroll.
- Record salary payments.
- Maintain payroll transaction records.
- Generate financial reports.
- Generate payment receipts.

### 🔐 Role-Based Access Control
The system supports different user roles, including:

- **Admin** – Administrative management and system control.
- **Finance** – Payroll processing, payment recording, and financial reporting.
- **Instructor** – Instructor-related access.
- **Staff** – Staff-related access.
- **User** – General user access.

Administrative and payroll operations are restricted according to user roles.

---

## Technologies Used

| Technology | Purpose |
|---|---|
| PHP | Backend programming |
| Laravel | Web application framework |
| MySQL | Database management |
| Blade | Template engine |
| HTML | Web page structure |
| CSS | Styling and interface design |
| JavaScript | Frontend interactivity |
| Composer | PHP dependency management |
| npm | Frontend package management |
| Git | Version control |
| GitHub | Source code hosting |

---

## Project Structure

```text
FacultyDesk/
├── app/
│   ├── Console/
│   ├── Exports/
│   ├── Http/
│   │   ├── Controllers/
│   │   └── Middleware/
│   └── Models/
├── bootstrap/
├── config/
├── database/
│   ├── factories/
│   ├── migrations/
│   └── seeders/
├── public/
├── resources/
│   ├── css/
│   ├── js/
│   └── views/
├── routes/
├── storage/
├── tests/
├── composer.json
├── package.json
└── README.md