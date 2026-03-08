# Quick Setup Guide

## Prerequisites

- PHP 7.4 or higher
- MySQL 5.7 or higher
- Apache/Nginx or PHP built-in server
- Burp Suite Community Edition (optional)
- OWASP ZAP (optional)

## Installation Steps

### 1. Clone Repository

```bash
git clone https://github.com/yourusername/Web-Application-Security-Test.git
cd Web-Application-Security-Test
```

### 2. Setup Database

```bash
# Login to MySQL
mysql -u root -p

# Import schema and seed data
mysql -u root -p < database/schema.sql
mysql -u root -p < database/seed_data.sql
```

### 3. Configure Database Connection

Edit `config/database.php`:

```php
define('DB_HOST', 'localhost');
define('DB_NAME', 'security_test_db');
define('DB_USER', 'root');
define('DB_PASS', 'YOUR_PASSWORD_HERE');
```

### 4. Start Web Server

#### Option A: PHP Built-in Server (Recommended for testing)

```bash
php -S localhost:8000
```

#### Option B: XAMPP/WAMP

1. Copy project to `htdocs` or `www` directory
2. Start Apache and MySQL from control panel
3. Access via `http://localhost/Web-Application-Security-Test/`

### 5. Access Application

Open browser and navigate to:
- Main page: `http://localhost:8000/index.html`
- Vulnerable login: `http://localhost:8000/vulnerable/login.php`
- Secure login: `http://localhost:8000/secure/login.php`

## Test Credentials

**Admin Account:**
- Username: `admin`
- Password: `admin123`

**Regular User:**
- Username: `john_doe`
- Password: `password123`

## Security Tools Setup

### Burp Suite

1. Download from: https://portswigger.net/burp/communitydownload
2. Configure browser proxy: `127.0.0.1:8080`
3. Install Burp CA certificate
4. Start intercepting traffic

### OWASP ZAP

1. Download from: https://www.zaproxy.org/download/
2. Configure browser proxy: `127.0.0.1:8080`
3. Run automated scan on `http://localhost:8000/vulnerable/`

## Quick Exploitation Tests

### SQL Injection

Navigate to `/vulnerable/login.php` and try:
```
Username: admin' OR '1'='1' --
Password: anything
```

### XSS

Navigate to `/vulnerable/comments.php` and post:
```html
<script>alert('XSS')</script>
```

## Troubleshooting

### Database Connection Error

- Verify MySQL is running
- Check credentials in `config/database.php`
- Ensure database was created successfully

### 404 Not Found

- Check that you're running server from project root
- Verify file paths are correct

### PHP Errors

- Enable error display in php.ini for development:
  ```
  display_errors = On
  error_reporting = E_ALL
  ```

## Next Steps

1. Explore vulnerable applications
2. Practice exploitation with Burp Suite/ZAP
3. Review secure implementations
4. Read security documentation
5. Study remediation techniques

## Support

For issues or questions:
- Check documentation in `/docs/`
- Review [SECURITY_REPORT.md](SECURITY_REPORT.md)
- Read [exploitation-examples.md](docs/exploitation-examples.md)

---

**⚠️ Remember: This is for educational purposes only. Never deploy on public servers!**
