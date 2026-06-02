# School ERP - Multi-Tenant School Management System

A comprehensive school management system built with plain PHP and MySQL (no frameworks). Features multi-tenant architecture for managing multiple educational institutions from a single installation.

## Features

- **Multi-Tenant Architecture**: Support for multiple schools/branches with complete data isolation
- **Role-Based Access Control**: Super Admin, Branch Admin, Teacher, Student, Parent, Accountant, Librarian, Hostel Manager, Transport Manager
- **User Management**: Complete user management with authentication and authorization
- **Student Management**: Full student lifecycle management including admissions
- **Teacher Management**: Teacher profiles, assignments, and subject allocations
- **Academic Structure**: Faculties, Departments, Programs, Classes, and Subjects
- **Attendance System**: Track and manage student attendance
- **Examination & Results**: Exam scheduling and result management
- **Fee Management**: Fee structures, payments, and financial reports
- **Security Features**: CSRF protection, XSS prevention, password hashing, audit logs

## Installation

### Prerequisites

- PHP 8.0 or higher
- MySQL 5.7 or higher
- Apache web server with mod_rewrite enabled
- XAMPP/WAMP (for local development)

### Setup Instructions

1. **Clone or copy the project to your web server directory**
   ```
   Copy to: C:\xampp22\htdocs\school_erp\
   ```

2. **Import the database schema**
   ```bash
   # Using MySQL command line
   mysql -u root -p < database/schema.sql
   
   # Or using phpMyAdmin
   # Open phpMyAdmin, create database 'school', then import database/schema.sql
   ```

3. **Run the seed script to create initial data**
   ```bash
   php database/seed.php
   ```
   
   This will create:
   - Super Admin user: admin@schoolerp.com / admin123
   - Sample tenant: Demo School
   - Branch Admin: branchadmin@demonschool.com / branch123
   - Sample academic structure (faculty, department, program, class, subjects)

4. **Configure the application**
   
   Edit `config.php` if needed:
   ```php
   define('DB_HOST', 'localhost');
   define('DB_NAME', 'school');
   define('DB_USER', 'root');
   define('DB_PASS', '');
   ```

5. **Enable URL Rewriting**
   
   Ensure `.htaccess` is present and Apache mod_rewrite is enabled.

6. **Access the application**
   ```
   http://localhost/school_erp
   ```

## Default Login Credentials

### Super Admin
- Email: admin@schoolerp.com
- Password: admin123

### Branch Admin (Demo School)
- Email: branchadmin@demonschool.com
- Password: branch123

**Important**: Change these passwords after first login!

## Project Structure

```
school_erp/
├── config.php                 # Configuration file
├── index.php                  # Entry point
├── .htaccess                  # URL rewriting rules
├── core/                      # Core classes
│   ├── Database.php          # Database connection
│   ├── Router.php            # URL routing
│   ├── Controller.php        # Base controller
│   ├── Security.php          # Security utilities
│   └── Session.php           # Session management
├── middleware/                # Middleware classes
│   ├── AuthMiddleware.php    # Authentication
│   ├── TenantMiddleware.php  # Multi-tenant isolation
│   └── RoleMiddleware.php    # Role-based access
├── controllers/              # Controllers
│   ├── AuthController.php
│   ├── DashboardController.php
│   ├── TenantController.php
│   ├── UserController.php
│   ├── StudentController.php
│   └── TeacherController.php
├── models/                    # Models (to be added)
├── views/                     # View templates
│   ├── layouts/
│   ├── auth/
│   ├── dashboard/
│   ├── tenants/
│   ├── users/
│   ├── students/
│   └── teachers/
├── database/                  # Database files
│   ├── schema.sql            # Database schema
│   └── seed.php              # Seed script
└── uploads/                   # Upload directory
```

## Database Schema

The system uses a single database `school` with the following main tables:

- `tenants` - Multi-tenant institutions
- `users` - System users
- `roles` - User roles
- `permissions` - Role permissions
- `students` - Student records
- `teachers` - Teacher records
- `parents` - Parent records
- `faculties` - Academic faculties
- `departments` - Academic departments
- `programs` - Academic programs
- `classes` - Classes/sections
- `subjects` - Subjects
- `attendance` - Attendance records
- `admissions` - Admission applications
- `fee_structures` - Fee structures
- `student_fees` - Student fee records
- `payments` - Payment records
- `exams` - Exams
- `results` - Exam results
- `notifications` - System notifications
- `audit_logs` - Audit trail

## Security Features

- **CSRF Protection**: All forms include CSRF tokens
- **XSS Prevention**: Input sanitization and output escaping
- **SQL Injection Prevention**: Prepared statements using PDO
- **Password Hashing**: Using PHP's password_hash()
- **Rate Limiting**: Login attempt rate limiting
- **Audit Logging**: All actions are logged
- **Session Management**: Secure session handling

## Development Roadmap

### Phase 1 (Completed)
- ✅ Multi-Tenancy
- ✅ Authentication
- ✅ Roles & Permissions
- ✅ Branch Management

### Phase 2 (In Progress)
- ⏳ Student Management
- ⏳ Teacher Management
- ⏳ Academic Structure

### Phase 3 (Pending)
- ⏳ Attendance
- ⏳ Exams
- ⏳ Results

### Phase 4 (Pending)
- ⏳ Fees & Payments
- ⏳ Financial Reports

### Phase 5 (Pending)
- ⏳ CMS
- ⏳ Admissions Portal
- ⏳ Live Classes

### Phase 6 (Pending)
- ⏳ Mobile Applications
- ⏳ AI Reports
- ⏳ Analytics

## Usage

### Creating a New Tenant

1. Login as Super Admin
2. Go to Tenants > Add Tenant
3. Fill in tenant details
4. The tenant will be created with isolated data

### Adding Students

1. Login as Branch Admin or appropriate role
2. Go to Students > Add Student
3. Fill in student details
4. Optionally create a user account for the student

### Managing Teachers

1. Login as Branch Admin or appropriate role
2. Go to Teachers > Add Teacher
3. Fill in teacher details
4. A user account is automatically created

## API Endpoints

The system includes REST API endpoints for integration:

- `GET /api/tenants` - List all tenants
- `GET /api/students` - List students
- `GET /api/teachers` - List teachers

## Contributing

This is a vanilla PHP project designed to be framework-free. When contributing:

1. Follow existing code style
2. Use prepared statements for all database queries
3. Sanitize all user inputs
4. Include CSRF tokens in all forms
5. Add audit logging for data modifications

## License

This project is provided as-is for educational and commercial use.

## Support

For issues or questions, please refer to the inline code documentation.

---

**Note**: This is a Phase 1 implementation. Many features are still under development. Check the Development Roadmap for progress updates.
