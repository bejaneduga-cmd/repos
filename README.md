# WMSU Online Examination System

A modern, responsive online examination system built with HTML, CSS, PHP, and MySQL.

## Features

- Role-based access (Admin, Teacher, Student)
- Clean, modern UI with consistent design
- Responsive layout
- User management
- Exam creation and management
- Student exam taking
- Results tracking

## Setup Instructions

1. **Install XAMPP** (or similar PHP/MySQL environment)
   - Download from https://www.apachefriends.org/
   - Start Apache and MySQL services

2. **Database Setup**
   - Open phpMyAdmin (http://localhost/phpmyadmin)
   - Create database: `wmsu_exam_system`
   - Import the schema from `db/schema.sql`
   - Update `db/config.php` with your MySQL credentials if needed

3. **Place Files**
   - Copy all files to `C:\xampp\htdocs\wmsu_exam\` or your web server's document root

4. **Access the System**
   - Open browser to `http://localhost/wmsu_exam/`
   - Login with sample accounts:
     - Admin: admin / password
     - Teacher: teacher1 / password
     - Student: student1 / password

## Project Structure

```
wmsu_exam/
├── index.php          # Login page
├── login.php          # Login processing
├── logout.php         # Logout
├── css/
│   └── style.css      # Main stylesheet
├── db/
│   ├── config.php     # Database configuration
│   └── schema.sql     # Database schema
├── admin/
│   ├── dashboard.php  # Admin dashboard
│   └── users.php      # User management
├── teacher/
│   └── dashboard.php  # Teacher dashboard
└── student/
    └── dashboard.php  # Student dashboard
```

## Design Notes

- Uses Inter font (falls back to Arial)
- Primary color: #165DFF (Blue)
- Responsive design with fixed sidebar
- Consistent button styles and spacing
- Status labels for different states

## Security Notes

- Passwords are hashed using password_hash()
- Basic session management
- Role-based access control
- In production, add more security measures like CSRF protection, input validation, etc.

## Future Enhancements

- Complete exam creation interface
- Question bank management
- Real-time exam taking with timer
- Anti-cheat features
- Reporting and analytics
- File upload for questions
- Email notifications

Thank you for using WMSU Online Examination System!