# Web Application Security Testing Laboratory

A deliberately vulnerable PHP/MySQL web application designed for security testing, penetration testing practice, and learning secure coding practices.

## ⚠️ SECURITY WARNING

**THIS APPLICATION CONTAINS INTENTIONAL SECURITY VULNERABILITIES**

- **DO NOT deploy this application on a public server**
- **Use only in isolated/controlled environments**
- **For educational purposes only**

## 🎯 Project Overview

This project demonstrates common web application vulnerabilities and their remediation:

1. **SQL Injection (SQLi)** - Database manipulation attacks
2. **Cross-Site Scripting (XSS)** - Client-side code injection
3. **Secure Implementation** - Properly secured versions of the code

## 📋 Features

### Vulnerable Applications
- **Vulnerable Login System** - SQL Injection vulnerability
- **Vulnerable Search** - SQL Injection in search functionality
- **Vulnerable Comment System** - Stored and Reflected XSS
- **Vulnerable Profile Page** - DOM-based XSS

### Secure Applications
- **Secure Login System** - Parameterized queries & password hashing
- **Secure Search** - Prepared statements
- **Secure Comment System** - Input validation & output encoding
- **Secure Profile Page** - Proper sanitization

## 🛠️ Technologies Used

- **Backend**: PHP 7.4+
- **Database**: MySQL 5.7+
- **Security Testing Tools**: 
  - Burp Suite Community Edition
  - OWASP ZAP
- **Web Server**: Apache/Nginx (XAMPP, WAMP, or Docker recommended)

## 📦 Installation

### Prerequisites
- PHP 7.4 or higher
- MySQL 5.7 or higher
- Apache/Nginx web server
- Burp Suite (for exploitation testing)
- OWASP ZAP (for vulnerability scanning)

### Setup Instructions

1. **Clone the repository**
   ```bash
   git clone https://github.com/yourusername/Web-Application-Security-Test.git
   cd Web-Application-Security-Test
   ```

2. **Configure Database**
   - Edit `config/database.php` with your MySQL credentials
   - Default credentials:
     ```
     Host: localhost
     Database: security_test_db
     Username: root
     Password: (your password)
     ```

3. **Import Database Schema**
   ```bash
   mysql -u root -p < database/schema.sql
   mysql -u root -p < database/seed_data.sql
   ```

4. **Start Web Server**
   - Using XAMPP/WAMP: Place files in htdocs/www directory
   - Using PHP built-in server:
     ```bash
     php -S localhost:8000
     ```

5. **Access the Application**
   - Vulnerable Version: `http://localhost:8000/vulnerable/`
   - Secure Version: `http://localhost:8000/secure/`

## 🔓 Exploitation Guide

### SQL Injection Testing

#### Vulnerable Endpoints
1. **Login Form** (`/vulnerable/login.php`)
   - Username: `admin' OR '1'='1' --`
   - Password: `anything`

2. **Search Function** (`/vulnerable/search.php`)
   - Search: `' UNION SELECT username, password, email FROM users --`

#### Burp Suite Testing Steps
1. Configure browser proxy to `127.0.0.1:8080`
2. Intercept login request
3. Modify parameters to inject SQL
4. Observe SQL errors or unauthorized access

#### OWASP ZAP Testing Steps
1. Start automated scan on `http://localhost:8000/vulnerable/`
2. Use Active Scanner for SQL injection detection
3. Review alerts and attack payloads
4. Export report

### XSS Testing

#### Reflected XSS
- URL: `/vulnerable/search.php?q=<script>alert('XSS')</script>`

#### Stored XSS
- Comment Form: `<img src=x onerror="alert('Stored XSS')">`

#### DOM-based XSS
- Profile: `#<img src=x onerror=alert('DOM XSS')>`

## 🛡️ Security Implementations

### SQL Injection Prevention
- ✅ Prepared Statements (PDO)
- ✅ Parameterized Queries
- ✅ Input Validation
- ✅ Least Privilege Database Access

### XSS Prevention
- ✅ Output Encoding (htmlspecialchars)
- ✅ Content Security Policy (CSP)
- ✅ Input Sanitization
- ✅ HTTPOnly Cookies

## 📊 Security Report

Detailed security analysis available in:
- [`SECURITY_REPORT.md`](SECURITY_REPORT.md) - Complete vulnerability analysis
- [`docs/exploitation-examples.md`](docs/exploitation-examples.md) - Step-by-step exploits
- [`docs/remediation-guide.md`](docs/remediation-guide.md) - Fix implementations

## 🗂️ Project Structure

```
Web-Application-Security-Test/
├── vulnerable/              # Vulnerable versions
│   ├── login.php           # SQL Injection vulnerable login
│   ├── search.php          # SQL Injection in search
│   ├── comments.php        # XSS vulnerable comments
│   └── profile.php         # DOM-based XSS
├── secure/                 # Secure implementations
│   ├── login.php           # Secure login
│   ├── search.php          # Secure search
│   ├── comments.php        # Secure comments
│   └── profile.php         # Secure profile
├── config/                 # Configuration files
│   └── database.php        # Database connection
├── database/               # Database setup
│   ├── schema.sql          # Database schema
│   └── seed_data.sql       # Sample data
├── docs/                   # Documentation
│   ├── exploitation-examples.md
│   └── remediation-guide.md
├── screenshots/            # Before/after screenshots
├── SECURITY_REPORT.md      # Comprehensive security report
└── README.md
```

## 🧪 Testing Workflow

1. **Setup Environment** - Install application locally
2. **Vulnerability Discovery** - Use Burp Suite/ZAP to scan
3. **Manual Exploitation** - Test each vulnerability
4. **Documentation** - Screenshot and document findings
5. **Remediation** - Review secure implementations
6. **Verification** - Confirm fixes prevent exploits

## 📚 Learning Resources

- [OWASP Top 10](https://owasp.org/www-project-top-ten/)
- [OWASP Testing Guide](https://owasp.org/www-project-web-security-testing-guide/)
- [SQL Injection Prevention Cheat Sheet](https://cheatsheetseries.owasp.org/cheatsheets/SQL_Injection_Prevention_Cheat_Sheet.html)
- [XSS Prevention Cheat Sheet](https://cheatsheetseries.owasp.org/cheatsheets/Cross_Site_Scripting_Prevention_Cheat_Sheet.html)

## 🤝 Contributing

This is an educational project. Contributions welcome:
- Additional vulnerability examples
- Improved documentation
- New exploitation techniques
- Enhanced security implementations

## 📄 License

MIT License - See LICENSE file for details

## ⚖️ Legal Disclaimer

This software is provided for educational purposes only. Users are responsible for complying with all applicable laws and regulations. The authors assume no liability for misuse of this software.

## 👤 Author

Created as a security testing and learning project - 2026

## 🔖 Version

Version 1.0.0 - Initial Release
