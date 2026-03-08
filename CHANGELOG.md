# Changelog

All notable changes to the Web Application Security Test project will be documented in this file.

The format is based on [Keep a Changelog](https://keepachangelog.com/en/1.0.0/),
and this project adheres to [Semantic Versioning](https://semver.org/spec/v2.0.0.html).

## [1.0.0] - 2026-03-08

### Added
- Initial release of Web Application Security Testing Laboratory
- Vulnerable PHP/MySQL applications demonstrating:
  - SQL Injection in login form (authentication bypass)
  - SQL Injection in search function (data extraction)
  - Stored XSS in comments system
  - Reflected XSS in search results
  - DOM-based XSS in profile page
- Secure implementations for all vulnerabilities using:
  - Prepared statements (PDO)
  - Output encoding (htmlspecialchars)
  - Input validation
  - Content Security Policy
  - CSRF protection
  - HTTPOnly cookies
  - Session security
- Comprehensive documentation:
  - README with setup instructions
  - SECURITY_REPORT with detailed vulnerability analysis
  - Exploitation examples with Burp Suite and OWASP ZAP
  - Remediation guide with code comparisons
  - Quick setup guide
- Database setup scripts:
  - Schema with users, products, comments tables
  - Seed data for testing
- Educational features:
  - Side-by-side vulnerable/secure code
  - Debug output showing SQL queries
  - Exploitation examples on each page
  - Interactive learning interface
- Project files:
  - MIT License
  - Contributing guidelines
  - GitHub Actions CI workflow
  - .gitignore for PHP projects

### Security
- All vulnerable code clearly marked with warnings
- Educational disclaimers on every vulnerable page
- Secure versions implementing OWASP best practices
- Complete separation of vulnerable and secure code

## [Unreleased]

### Planned Features
- Additional vulnerability types:
  - CSRF demonstration
  - File upload vulnerabilities
  - Command injection examples
  - XML External Entity (XXE) attacks
  - Server-Side Request Forgery (SSRF)
- Video tutorials for exploitation
- Docker container for easy deployment
- Automated testing scripts
- More interactive challenges
- Progress tracking system

---

## Version History

- **1.0.0** (2026-03-08) - Initial release with SQL Injection and XSS vulnerabilities

---

*For detailed vulnerability information, see [SECURITY_REPORT.md](SECURITY_REPORT.md)*
