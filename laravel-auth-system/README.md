# Laravel Custom Authentication System with Role Management

A comprehensive Laravel authentication system featuring email verification with OTP, role-based access control, and task management functionality.

## Features

### 🔐 Authentication System
- **Custom Registration & Login**: Email-based registration with password confirmation
- **OTP Email Verification**: 6-digit OTP sent via SMTP for email verification
- **Role Selection**: Users choose from User, Manager, or Admin roles after verification
- **Secure Sessions**: Session-based authentication with proper logout

### 👥 Role-Based Access Control
- **User Role**: View and manage assigned tasks, update task status, view profile
- **Manager Role**: All user permissions + create/assign tasks, manage employees, view users
- **Admin Role**: All manager permissions + create/delete users, delete employees/tasks, full system access

### 📋 Task Management System
- **Task Assignment**: Managers and admins can assign tasks to users
- **Task Tracking**: Priority levels (Low, Medium, High), status tracking (Pending, In Progress, Completed)
- **Due Dates**: Optional due date assignment with overdue indicators
- **Real-time Updates**: Users can update task status with instant feedback

### 👨‍💼 Employee Management
- **Employee Records**: Link users to employee profiles with department, position, salary info
- **Status Management**: Active, Inactive, Terminated status tracking
- **Employee ID System**: Unique employee identification numbers

### 🎨 Modern Bootstrap 3 UI
- **Responsive Design**: Mobile-friendly interface using Bootstrap 3
- **Role-based Navigation**: Dynamic navigation based on user permissions
- **Dashboard Views**: Customized dashboards for each role type
- **Interactive Elements**: AJAX status updates, confirmation dialogs, progress indicators

## Installation & Setup

### Prerequisites
- PHP 8.1 or higher
- Composer
- MySQL/SQLite database
- SMTP server (for production email sending)

### Step 1: Clone and Install
```bash
# Clone the repository
git clone <repository-url>
cd laravel-auth-system

# Install PHP dependencies
composer install

# Copy environment file
cp .env.example .env

# Generate application key
php artisan key:generate
```

### Step 2: Database Configuration
Edit `.env` file with your database settings:

```env
# For SQLite (Development)
DB_CONNECTION=sqlite

# For MySQL (Production)
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=laravel_auth_system
DB_USERNAME=root
DB_PASSWORD=your_password
```

### Step 3: Email Configuration
Configure SMTP settings in `.env`:

```env
# For development (logs emails)
MAIL_MAILER=log

# For production (Gmail example)
MAIL_MAILER=smtp
MAIL_HOST=smtp.gmail.com
MAIL_PORT=587
MAIL_USERNAME=your-email@gmail.com
MAIL_PASSWORD=your-app-password
MAIL_ENCRYPTION=tls
MAIL_FROM_ADDRESS="noreply@yourapp.com"
MAIL_FROM_NAME="Laravel Auth System"
```

### Step 4: Database Setup
```bash
# Create SQLite database (if using SQLite)
touch database/database.sqlite

# Run migrations
php artisan migrate

# Seed the database with roles
php artisan db:seed
```

### Step 5: Start Development Server
```bash
php artisan serve
```

Visit `http://localhost:8000` to access the application.

## Usage Guide

### 1. Registration Process
1. Navigate to `/register`
2. Fill in name, email, password, and optional phone
3. Check email for 6-digit OTP code
4. Enter OTP to verify email
5. Select role (User, Manager, or Admin)
6. Access role-appropriate dashboard

### 2. Login Process
1. Navigate to `/login`
2. Enter email and password
3. If unverified, receive OTP via email
4. Complete verification and access dashboard

### 3. Role Permissions

#### User Permissions
- View assigned tasks
- Update task status (Pending → In Progress → Completed)
- View and edit own profile
- Access user dashboard with task statistics

#### Manager Permissions
- All user permissions
- Create and assign tasks to users
- View and manage employee records
- View user list and basic user management
- Access manager dashboard with team overview

#### Admin Permissions
- All manager permissions
- Create, edit, and delete users
- Delete employees and tasks
- Full system administration access
- Access admin dashboard with system statistics

### 4. Task Management Workflow
1. **Manager/Admin creates task**:
   - Set title, description, priority, and due date
   - Assign to specific user
   - Task appears in user's dashboard

2. **User manages task**:
   - View task details and requirements
   - Update status as work progresses
   - Mark complete when finished

3. **Progress tracking**:
   - Real-time status updates
   - Priority-based color coding
   - Overdue task indicators
   - Completion statistics

## Database Schema

### Core Tables
- **users**: User accounts with role information
- **roles**: System roles (User, Manager, Admin) with permissions
- **user_roles**: Many-to-many relationship between users and roles
- **employees**: Employee profile information linked to users
- **tasks**: Task assignments with status and priority tracking
- **otps**: OTP codes for email verification

### Key Relationships
- User → Employee (One-to-One)
- User → Tasks (One-to-Many, both assigned and created)
- User → Roles (Many-to-Many through user_roles)

## Security Features

### Authentication Security
- Password hashing using Laravel's bcrypt
- CSRF protection on all forms
- Session-based authentication
- Email verification requirement

### Authorization Security
- Role-based middleware protection
- Route-level permission checking
- Method-level authorization in controllers
- Prevents privilege escalation

### Data Security
- Input validation and sanitization
- SQL injection prevention via Eloquent ORM
- XSS protection through Blade templating
- Secure session management

## Customization

### Adding New Roles
1. Add role to `database/seeders/RoleSeeder.php`
2. Update role enum in user migration
3. Add middleware checks in routes
4. Create role-specific dashboard view

### Extending Task Features
- Add task categories or tags
- Implement task comments/notes
- Add file attachments
- Create task templates

### UI Customization
- Modify Bootstrap 3 styles in `resources/views/layouts/app.blade.php`
- Add custom CSS in the layout file
- Customize dashboard widgets
- Add charts and analytics

## API Endpoints

### Authentication Routes
- `GET /login` - Show login form
- `POST /login` - Process login
- `GET /register` - Show registration form
- `POST /register` - Process registration
- `POST /logout` - Logout user

### OTP Verification
- `GET /verify-otp` - Show OTP verification form
- `POST /verify-otp` - Verify OTP code
- `POST /resend-otp` - Resend OTP code

### Dashboard & Profile
- `GET /dashboard` - Role-based dashboard
- `GET /profile` - User profile page
- `PUT /profile` - Update profile

### Task Management
- `GET /tasks` - List tasks (filtered by role)
- `POST /tasks` - Create new task (Manager/Admin)
- `GET /tasks/{id}` - View task details
- `PUT /tasks/{id}` - Update task
- `DELETE /tasks/{id}` - Delete task (Admin only)

### User & Employee Management
- `GET /users` - List users (Manager/Admin)
- `POST /users` - Create user (Admin only)
- `GET /employees` - List employees (Manager/Admin)
- `POST /employees` - Create employee record

## Troubleshooting

### Common Issues

#### Email Not Sending
- Check SMTP configuration in `.env`
- Verify firewall settings for SMTP ports
- For Gmail, use App Passwords instead of regular password
- Check Laravel logs: `storage/logs/laravel.log`

#### Database Connection Issues
- Verify database credentials in `.env`
- Ensure database server is running
- Check file permissions for SQLite database
- Run `php artisan config:clear` after changes

#### Permission Errors
- Check file permissions: `chmod -R 755 storage bootstrap/cache`
- Ensure web server has write access to storage directory
- Clear application cache: `php artisan cache:clear`

#### Role Access Issues
- Verify user has selected a role after registration
- Check middleware configuration in `bootstrap/app.php`
- Ensure roles are properly seeded in database

## Development

### Running Tests
```bash
# Run all tests
php artisan test

# Run specific test suite
php artisan test --testsuite=Feature
```

### Code Quality
- Follow PSR-12 coding standards
- Use Laravel best practices
- Implement proper error handling
- Add comprehensive comments

### Contributing
1. Fork the repository
2. Create feature branch
3. Implement changes with tests
4. Submit pull request

## License

This project is open-sourced software licensed under the [MIT license](https://opensource.org/licenses/MIT).

## Support

For support and questions:
- Check the troubleshooting section above
- Review Laravel documentation: https://laravel.com/docs
- Create an issue in the repository

---

**Built with Laravel 11, Bootstrap 3, and modern web security practices.**