# SapacBoard - Board Recommendations Tracking System

A comprehensive PHP-based system for tracking and managing board meeting recommendations with MySQL database backend.

## Features

- **Dashboard**: Real-time statistics and charts for recommendations
- **Admin Panel**: Full CRUD operations for recommendations
- **Authentication**: Secure login system with role-based access
- **Reports**: Department-specific reports with print functionality
- **Import/Export**: Excel/CSV import and export capabilities
- **Responsive Design**: Mobile-friendly interface
- **Arabic Support**: Full RTL support for Arabic language

## System Requirements

- PHP 7.4 or higher
- MySQL 5.7 or higher / MariaDB 10.2 or higher
- Apache or Nginx web server
- XAMPP (for local development)

## Installation

### 1. Database Setup

1. Start your XAMPP control panel
2. Start Apache and MySQL services
3. Open phpMyAdmin (http://localhost/phpmyadmin)
4. Create a new database named `sapacboard`
5. Import the `database.sql` file or run the SQL commands manually

### 2. File Setup

1. Place all files in your XAMPP htdocs directory:
   ```
   C:\xampp\htdocs\SapacBoard\
   ```

2. Ensure the following file structure:
   ```
   SapacBoard/
   ├── config.php
   ├── database.sql
   ├── index.php
   ├── admin.php
   ├── login.php
   ├── logout.php
   ├── department_report.php
   ├── print_department_report.php
   ├── README.md
   └── api/
       ├── recommendations.php
       ├── import_excel.php
       └── export_excel.php
   ```

### 3. Configuration

1. Open `config.php` and configure your database settings:
   ```php
   define('DB_HOST', 'localhost');
   define('DB_NAME', 'sapacboard');
   define('DB_USER', 'root');
   define('DB_PASS', '');
   ```

### 4. Access the System

1. Open your browser and navigate to:
   ```
   http://localhost/SapacBoard/
   ```

2. Default login credentials:
   - Username: `admin`
   - Password: `admin123`

## Usage

### Main Dashboard (index.php)
- View overall statistics
- Interactive charts showing recommendations by department, status, and priority
- Filter and search recommendations
- Print comprehensive reports

### Admin Panel (admin.php)
- Add new recommendations
- Edit existing recommendations
- Delete individual recommendations
- Delete all recommendations
- Import data from Excel/CSV files
- Export data to Excel/CSV format

### Department Reports
- Click on any department name in the main dashboard
- View detailed reports for specific departments
- Print department-specific reports

## API Endpoints

### Recommendations API
- `GET /api/recommendations.php` - Get all recommendations
- `GET /api/recommendations.php/{id}` - Get specific recommendation
- `POST /api/recommendations.php` - Create new recommendation
- `PUT /api/recommendations.php/{id}` - Update recommendation
- `DELETE /api/recommendations.php/{id}` - Delete recommendation

### Import/Export API
- `POST /api/import_excel.php` - Import from Excel/CSV
- `GET /api/export_excel.php` - Export to Excel/CSV

## Database Schema

### Users Table
```sql
CREATE TABLE users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) UNIQUE NOT NULL,
    password VARCHAR(255) NOT NULL,
    full_name VARCHAR(100) NOT NULL,
    email VARCHAR(100),
    role ENUM('admin', 'user') DEFAULT 'user',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);
```

### Recommendations Table
```sql
CREATE TABLE recommendations (
    id INT AUTO_INCREMENT PRIMARY KEY,
    meeting_date DATE,
    recommendation_no VARCHAR(50),
    title TEXT NOT NULL,
    department VARCHAR(100) NOT NULL,
    responsible_person VARCHAR(100),
    contact_email VARCHAR(100),
    status ENUM('Not Started', 'In Progress', 'Completed') DEFAULT 'Not Started',
    priority ENUM('Low', 'Medium', 'High') DEFAULT 'Medium',
    completion_percentage INT DEFAULT 0,
    start_date DATE,
    duration_days INT,
    target_goal TEXT,
    notes TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    created_by INT,
    FOREIGN KEY (created_by) REFERENCES users(id) ON DELETE SET NULL
);
```

## Import/Export Format

### CSV Format for Import
The CSV file should contain the following columns in order:
1. meeting_date
2. recommendation_no
3. title (required)
4. department (required)
5. responsible_person
6. contact_email
7. status (Not Started/In Progress/Completed)
8. priority (Low/Medium/High)
9. completion_percentage (0-100)
10. start_date
11. duration_days
12. target_goal
13. notes

### Sample CSV Row
```
2024-01-15,REC-2024-001,تحسين نظام الموارد البشرية,إدارة الموارد البشرية,أحمد محمد,ahmed@company.com,In Progress,High,65,2024-01-20,30,تطبيق نظام جديد,ملاحظات
```

## Security Features

- Password hashing using PHP's built-in password functions
- SQL injection prevention using prepared statements
- XSS protection with input sanitization
- Session management with secure configurations
- Role-based access control

## Troubleshooting

### Common Issues

1. **Database Connection Error**
   - Check MySQL service is running
   - Verify database credentials in config.php
   - Ensure database 'sapacboard' exists

2. **Login Issues**
   - Verify admin user exists in users table
   - Check password is correctly hashed
   - Clear browser cookies and cache

3. **File Upload Issues**
   - Check file permissions
   - Verify upload_max_filesize in php.ini
   - Ensure temporary directory is writable

4. **Chart Display Issues**
   - Check internet connection for ECharts library
   - Verify JavaScript console for errors
   - Clear browser cache

### Error Logging

Check the following locations for error logs:
- XAMPP Apache error log: `C:\xampp\apache\logs\error.log`
- PHP error log: Check php.ini for error_log setting
- Browser console: F12 developer tools

## Customization

### Adding New Fields
1. Modify the database schema
2. Update the recommendations table structure
3. Add fields to the admin form
4. Update API endpoints
5. Modify import/export functions

### Changing Theme
1. Edit CSS variables in the `<style>` sections
2. Modify colors in `:root` declarations
3. Update responsive breakpoints as needed

## Performance Optimization

- Database indexes are created on frequently queried columns
- Pagination is implemented for large datasets
- Charts load data asynchronously
- CSS and JavaScript are minified in production

## Support

For technical support or questions:
1. Check the troubleshooting section
2. Review error logs
3. Verify database connections
4. Test with sample data

## License

This project is provided as-is for educational and organizational use.

---

**Note**: This system is optimized for Arabic language and RTL layout. For other languages, you may need to adjust the CSS and HTML direction attributes.
