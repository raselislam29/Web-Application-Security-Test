# Screenshots Directory

This directory contains before/after screenshots demonstrating vulnerabilities and their remediation.

## Recommended Screenshots to Add

### SQL Injection
1. `sqli-login-vulnerable.png` - Login form with malicious payload
2. `sqli-login-burp.png` - Burp Suite showing intercepted request
3. `sqli-login-success.png` - Successful authentication bypass
4. `sqli-search-data-extraction.png` - User data extracted via UNION attack
5. `sqli-secure-blocked.png` - Attack blocked in secure version

### Cross-Site Scripting (XSS)
6. `xss-comment-payload.png` - XSS payload in comment form
7. `xss-stored-execution.png` - Alert box showing successful XSS
8. `xss-cookie-theft.png` - Cookie data being exfiltrated
9. `xss-secure-encoded.png` - XSS attempt displayed as text (safe)
10. `xss-dom-vulnerable.png` - DOM-based XSS via URL fragment

### Security Tools
11. `burp-suite-intercept.png` - Burp Suite intercepting a request
12. `burp-suite-repeater.png` - Using Repeater to test payloads
13. `owasp-zap-scan.png` - OWASP ZAP scan results
14. `owasp-zap-alerts.png` - Vulnerability alerts in ZAP

### Code Comparison
15. `code-vulnerable-sql.png` - Vulnerable SQL code
16. `code-secure-sql.png` - Secure prepared statement code
17. `code-vulnerable-xss.png` - Vulnerable output code
18. `code-secure-xss.png` - Secure encoded output code

## Screenshot Guidelines

- Use high resolution (1920x1080 or higher)
- Include relevant UI elements
- Highlight important parts (arrows, boxes)
- Anonymize any real sensitive data
- Use consistent browser/tool theme
- Add captions in documentation

## Tools for Screenshots

- **Windows:** Snipping Tool, Snip & Sketch, ShareX
- **macOS:** Screenshot (Cmd+Shift+4)
- **Linux:** GNOME Screenshot, Spectacle, Flameshot
- **Browser:** Built-in developer tools

## Adding Screenshots to Documentation

Reference in Markdown:
```markdown
![SQL Injection Burp Suite](screenshots/sqli-login-burp.png)
*Figure 1: Burp Suite intercepting malicious SQL injection payload*
```

---

*Note: Screenshots are not included in the repository by default. Users should generate their own during testing.*
