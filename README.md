# Family Directory - CodeIgniter 4 Application

A complete, secure, production-ready Family Directory web application built with CodeIgniter 4 and MySQL. This application provides user management, admin approval workflows, bulk email functionality, notice management, and a searchable contact directory.

## Features

### Core Functionality
- **User Registration & Authentication**: Secure user registration with email verification and password hashing
- **Role-Based Access Control**: Admin, Normal User, and Pending User roles
- **Admin Approval Workflow**: New users require admin approval before accessing the system
- **Contact Directory**: Searchable, filterable directory of approved users
- **Notice System**: Targeted notices by branch, sub-branch, or user role
- **Bulk Email System**: Send emails to filtered groups of users with logging
- **Responsive UI**: Clean, modern interface built with Bootstrap 5

### Security Features
- **Password Hashing**: Bcrypt password hashing for secure storage
- **CSRF Protection**: Cross-Site Request Forgery protection enabled
- **Input Validation**: Server-side and client-side validation
- **Rate Limiting**: Email sending rate limiting to prevent abuse
- **SQL Injection Prevention**: Parameterized queries and query builder

## Installation & Setup

### Prerequisites
- PHP 8.1 or higher
- MySQL 5.7 or higher
- Composer
- Web server (Apache/Nginx) with URL rewriting enabled

### Installation Steps

1. **Clone or Download** the project files to your web server directory

2. **Install Dependencies**
   ```bash
   composer install
   ```

3. **Environment Configuration**
   - Copy `env` to `.env`
   - Update the following variables in `.env`:
   ```env
   # Application
   app.baseURL = 'http://localhost/your-project/'

   # Database
   database.default.hostname = localhost
   database.default.database = your_database_name
   database.default.username = your_database_username
   database.default.password = your_database_password
   database.default.DBDriver = MySQLi

   # Email Configuration (for SMTP)
   email.fromEmail = noreply@yourdomain.com
   email.fromName = Family Directory
   email.SMTPHost = your.smtp.host
   email.SMTPPort = 587
   email.SMTPUser = your_smtp_username
   email.SMTPPass = your_smtp_password
   email.SMTPCrypto = tls

   # Admin Credentials (Optional - will use defaults if not set)
   ADMIN_EMAIL=admin@familydirectory.com
   ADMIN_PASSWORD=admin123
   ```

4. **Database Setup**
   ```bash
   php spark migrate
   php spark db:seed AdminSeeder
   ```

5. **Configure Web Server**
   - Point your web server to the `public/` directory
   - Enable URL rewriting (mod_rewrite for Apache)
   - Ensure `.htaccess` file exists in `public/` directory

6. **Start Using the Application**
   - Access the application in your browser
   - Default admin credentials will be displayed during seeder execution

## Default Admin Credentials

**Important**: Change these credentials immediately after first login!

- **Email**: `admin@familydirectory.com` (or value of `ADMIN_EMAIL` environment variable)
- **Password**: `admin123` (or value of `ADMIN_PASSWORD` environment variable)

## Usage Guide

### For Administrators

1. **Login** with admin credentials
2. **Dashboard** shows system statistics and pending approvals
3. **User Management**:
   - View all users with search and filtering
   - Approve pending users
   - Set/reset user passwords
   - Delete users
4. **Notice Management**:
   - Create notices targeted by role, branch, or sub-branch
   - Edit/delete existing notices
5. **Email System**:
   - Compose emails to filtered user groups
   - Preview recipients before sending
   - View email logs and history

### For Regular Users

1. **Register** for a new account
2. **Wait for Approval** from administrator
3. **Login** once approved
4. **Dashboard** shows relevant notices and quick actions
5. **Directory** allows searching and viewing other approved users
6. **Contact Information** includes WhatsApp and phone numbers

## Application Structure

```
app/
├── Controllers/
│   ├── Admin/           # Admin controllers
│   ├── User/           # User controllers
│   ├── AuthController.php
│   └── RegisterController.php
├── Models/             # Database models
├── Views/              # HTML templates
│   ├── admin/          # Admin interface views
│   ├── user/           # User interface views
│   ├── auth/           # Authentication views
│   └── layouts/        # Layout templates
├── Database/
│   ├── Migrations/     # Database migrations
│   └── Seeds/         # Database seeders
├── Filters/           # Authentication filters
└── Config/            # Configuration files

public/                # Public web assets
tests/                 # Test files
writable/              # Cache and logs
```

## Routes

| Route | Method | Description |
|-------|--------|-------------|
| `/` | GET | Login page |
| `/login` | GET/POST | User login |
| `/logout` | GET | User logout |
| `/register` | GET/POST | User registration |
| `/admin/dashboard` | GET | Admin dashboard |
| `/admin/users` | GET | User management |
| `/admin/email/compose` | GET | Email composition |
| `/admin/notices` | GET | Notice management |
| `/dashboard` | GET | User dashboard |
| `/contacts` | GET | Contact directory |

## Database Schema

### Users Table
- `id` - Primary key
- `firstname`, `middlename`, `lastname` - User names
- `email` - Unique email address
- `password` - Hashed password
- `whatsapp_number`, `contact_number` - Contact information
- `role` - User role (admin/normal/pending)
- `address` - User address
- `branch`, `sub_branch` - Organizational units
- `approved_by` - Admin who approved the user
- `created_at` - Registration timestamp

### Notices Table
- `id` - Primary key
- `title`, `message` - Notice content
- `created_by` - Admin who created the notice
- `target_branch`, `target_sub_branch` - Targeting filters
- `target_role` - Target user role
- `created_at` - Creation timestamp

### Email Logs Table
- `id` - Primary key
- `subject`, `body` - Email content
- `filters` - JSON filters used for recipients
- `recipients_count` - Number of recipients
- `created_by` - Admin who sent the email
- `created_at` - Send timestamp

## Security Notes

⚠️ **Important Security Information:**

1. **Change Default Admin Password**: Immediately change the default admin password after first login
2. **Environment Variables**: Never commit `.env` file with real credentials to version control
3. **HTTPS**: Always use HTTPS in production
4. **File Permissions**: Ensure proper file permissions (writable directories should be 755/644)
5. **Regular Updates**: Keep CodeIgniter and dependencies updated

## Development

### Running Tests
```bash
php spark test
```

### Code Quality
- PSR-12 coding standards
- Comprehensive error handling
- Input validation and sanitization
- SQL injection prevention

### Customization

#### Adding New Branches/Sub-branches
Update the registration form in `app/Views/auth/register.php` to include new options, or modify the database seeder to include sample data.

#### Email Templates
Customize email content in the `EmailController` methods for welcome emails, approval notifications, etc.

#### UI Theming
Modify CSS variables in layout files to customize colors and styling.

## Troubleshooting

### Common Issues

1. **Database Connection Errors**
   - Check database credentials in `.env`
   - Ensure database exists and user has permissions

2. **Migration Errors**
   - Run `php spark migrate:status` to check migration status
   - Run `php spark migrate:rollback` if needed

3. **Email Sending Issues**
   - Verify SMTP settings in `.env`
   - Check email logs in admin panel
   - Ensure proper SPF/DKIM records for your domain

4. **Permission Errors**
   - Ensure `writable/` directory is writable
   - Check file permissions on `public/` directory

## Support

For issues and questions:
1. Check the CodeIgniter 4 documentation: https://codeigniter.com/user_guide/
2. Review the application logs in `writable/logs/`
3. Check the admin email logs for sending issues

## License

This project is built on CodeIgniter 4, which is licensed under the MIT License.

## Version History

- **v1.0.0** - Initial release with complete Family Directory functionality
