# Security Remediation Guide

This guide explains how to fix each vulnerability found in the application, with detailed code examples and best practices.

## Table of Contents

1. [SQL Injection Prevention](#sql-injection-prevention)
2. [Cross-Site Scripting (XSS) Prevention](#cross-site-scripting-xss-prevention)
3. [Additional Security Measures](#additional-security-measures)
4. [Code Comparison](#code-comparison)

---

## SQL Injection Prevention

### Understanding SQL Injection

**Root Cause:** Untrusted user input is concatenated directly into SQL queries, allowing attackers to modify query logic.

**Vulnerable Pattern:**
```php
$username = $_POST['username'];
$password = $_POST['password'];
$query = "SELECT * FROM users WHERE username = '$username' AND password = '$password'";
$result = mysqli_query($conn, $query);
```

### Solution 1: Prepared Statements (PDO)

**Best Practice:** Use parameterized queries with prepared statements.

#### Implementation

```php
// Connect using PDO
$pdo = new PDO("mysql:host=$host;dbname=$db", $user, $pass, [
    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    PDO::ATTR_EMULATE_PREPARES => false
]);

// Prepare statement with placeholders
$stmt = $pdo->prepare("SELECT * FROM users WHERE username = :username AND password = :password");

// Execute with data
$stmt->execute([
    'username' => $username,
    'password' => $password
]);

$user = $stmt->fetch();
```

**Key Points:**
- Query structure defined separately from data
- Placeholders (`:username`) used instead of direct values
- Data bound separately via `execute()`
- Database treats all bound data as values, not SQL code

### Solution 2: Prepared Statements (MySQLi)

```php
// Connect using MySQLi
$conn = new mysqli($host, $user, $pass, $db);

// Prepare statement
$stmt = $conn->prepare("SELECT * FROM users WHERE username = ? AND password = ?");

// Bind parameters (s = string, i = integer, d = double, b = blob)
$stmt->bind_param("ss", $username, $password);

// Execute
$stmt->execute();

// Get result
$result = $stmt->get_result();
$user = $result->fetch_assoc();

$stmt->close();
```

### Solution 3: Input Validation

**Add an extra layer of defense:**

```php
// Validate username format
if (!preg_match('/^[a-zA-Z0-9_]{3,20}$/', $username)) {
    die("Invalid username format");
}

// Limit input length
if (strlen($username) > 50 || strlen($password) > 255) {
    die("Input too long");
}

// Use whitelist for known-safe values
$allowed_columns = ['name', 'email', 'created_at'];
if (!in_array($sort_column, $allowed_columns)) {
    $sort_column = 'name'; // default safe value
}
```

### Solution 4: Principle of Least Privilege

**Database User Permissions:**

```sql
-- Create restricted database user
CREATE USER 'webapp_user'@'localhost' IDENTIFIED BY 'strong_password';

-- Grant only necessary permissions
GRANT SELECT, INSERT, UPDATE ON webapp_db.* TO 'webapp_user'@'localhost';

-- NO DELETE, DROP, or administrative permissions
```

### Complete Secure Login Example

```php
<?php
session_start();
require_once 'config/database.php';

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Input validation
    $username = trim($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';
    
    if (empty($username) || empty($password)) {
        $error = "All fields required";
    } elseif (!preg_match('/^[a-zA-Z0-9_]{3,20}$/', $username)) {
        $error = "Invalid username format";
    } else {
        try {
            $pdo = getSecureConnection();
            
            // Prepared statement
            $stmt = $pdo->prepare("SELECT * FROM users WHERE username = :username LIMIT 1");
            $stmt->execute(['username' => $username]);
            $user = $stmt->fetch();
            
            if ($user && password_verify($password, $user['password'])) {
                // Regenerate session ID (prevent session fixation)
                session_regenerate_id(true);
                
                $_SESSION['user_id'] = $user['id'];
                $_SESSION['username'] = $user['username'];
                
                header('Location: dashboard.php');
                exit();
            } else {
                $error = "Invalid credentials";
            }
        } catch (PDOException $e) {
            error_log($e->getMessage());
            $error = "System error. Please try again.";
        }
    }
}
?>
```

---

## Cross-Site Scripting (XSS) Prevention

### Understanding XSS

**Root Cause:** User input displayed in HTML without proper encoding, allowing execution of malicious scripts.

**Vulnerable Pattern:**
```php
$comment = $_POST['comment'];
echo "<div>" . $comment . "</div>";  // DANGEROUS!
```

### Solution 1: Output Encoding

**Always encode output with `htmlspecialchars()`:**

```php
// Secure output
$comment = $_POST['comment'];
echo "<div>" . htmlspecialchars($comment, ENT_QUOTES, 'UTF-8') . "</div>";
```

**Parameters Explained:**
- `ENT_QUOTES`: Encode both double and single quotes
- `'UTF-8'`: Character encoding (prevents encoding-based bypasses)

### Solution 2: Context-Aware Encoding

Different contexts require different encoding:

#### HTML Context

```php
echo "<div>" . htmlspecialchars($data, ENT_QUOTES, 'UTF-8') . "</div>";
```

#### HTML Attribute Context

```php
echo "<input value='" . htmlspecialchars($data, ENT_QUOTES, 'UTF-8') . "'>";
```

#### JavaScript Context

```php
echo "<script>var name = " . json_encode($data) . ";</script>";
```

#### URL Context

```php
echo "<a href='?id=" . urlencode($id) . "'>Link</a>";
```

### Solution 3: Content Security Policy (CSP)

**Add CSP header to prevent inline scripts:**

```php
// In PHP
header("Content-Security-Policy: default-src 'self'; script-src 'self'; style-src 'self' 'unsafe-inline';");
```

**Or in HTML:**
```html
<meta http-equiv="Content-Security-Policy" 
      content="default-src 'self'; script-src 'self'; style-src 'self' 'unsafe-inline';">
```

**Benefits:**
- Blocks inline `<script>` tags
- Prevents `javascript:` URLs
- Blocks external script loading
- Mitigates XSS impact even if encoding fails

### Solution 4: Input Validation

**Server-side validation:**

```php
// Validate comment length
if (strlen($comment) > 1000) {
    die("Comment too long");
}

// Remove unwanted characters (be careful not to rely on this alone)
$comment = strip_tags($comment); // Removes HTML tags

// Better: validate format
if (!preg_match('/^[a-zA-Z0-9\s\.\,\!\?]+$/', $comment)) {
    die("Invalid characters in comment");
}
```

**Note:** Input validation is a supplement, not replacement for output encoding.

### Solution 5: HTTPOnly Cookies

**Prevent JavaScript access to session cookies:**

```php
// Set session cookie as HTTPOnly
ini_set('session.cookie_httponly', 1);
ini_set('session.cookie_secure', 1);  // HTTPS only

session_start();
```

**Or when setting cookies manually:**
```php
setcookie('session_id', $value, [
    'expires' => time() + 3600,
    'path' => '/',
    'httponly' => true,
    'secure' => true,
    'samesite' => 'Strict'
]);
```

### DOM-based XSS Prevention

**Vulnerable JavaScript:**
```javascript
// DANGEROUS
var hash = window.location.hash.substring(1);
document.getElementById('message').innerHTML = hash;
```

**Secure JavaScript:**
```javascript
// SAFE - Use textContent
var hash = window.location.hash.substring(1);
document.getElementById('message').textContent = hash;

// OR sanitize before using innerHTML
function sanitize(str) {
    return str.replace(/</g, '&lt;').replace(/>/g, '&gt;');
}
document.getElementById('message').innerHTML = sanitize(hash);
```

**Key Differences:**
- `textContent` treats everything as plain text (no HTML parsing)
- `innerHTML` parses HTML (dangerous with user input)

### Complete Secure Comments Example

```php
<?php
session_start();
require_once 'config/database.php';

// CSRF token
if (!isset($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // CSRF validation
    if (!hash_equals($_SESSION['csrf_token'], $_POST['csrf_token'] ?? '')) {
        die("CSRF validation failed");
    }
    
    // Input validation
    $comment = trim($_POST['comment']);
    
    if (strlen($comment) < 1 || strlen($comment) > 1000) {
        $error = "Comment must be 1-1000 characters";
    } else {
        $pdo = getSecureConnection();
        
        // Prepared statement
        $stmt = $pdo->prepare("INSERT INTO comments (user_id, product_id, comment) VALUES (?, ?, ?)");
        $stmt->execute([$_SESSION['user_id'], $product_id, $comment]);
    }
}

// Display comments
$stmt = $pdo->prepare("SELECT * FROM comments WHERE product_id = ?");
$stmt->execute([$product_id]);
$comments = $stmt->fetchAll();

foreach ($comments as $c) {
    // Output encoding
    echo "<div class='comment'>";
    echo "<strong>" . htmlspecialchars($c['username'], ENT_QUOTES, 'UTF-8') . "</strong>";
    echo "<p>" . htmlspecialchars($c['comment'], ENT_QUOTES, 'UTF-8') . "</p>";
    echo "</div>";
}
?>

<!-- CSRF token in form -->
<form method="POST">
    <input type="hidden" name="csrf_token" value="<?php echo htmlspecialchars($_SESSION['csrf_token']); ?>">
    <textarea name="comment" maxlength="1000"></textarea>
    <button type="submit">Post</button>
</form>
```

---

## Additional Security Measures

### 1. Password Security

**Never store passwords in plain text!**

**Vulnerable:**
```php
$password = $_POST['password'];
$query = "INSERT INTO users (username, password) VALUES ('$username', '$password')";
```

**Secure:**
```php
// Hash password
$password = $_POST['password'];
$hashed = password_hash($password, PASSWORD_DEFAULT);

$stmt = $pdo->prepare("INSERT INTO users (username, password) VALUES (?, ?)");
$stmt->execute([$username, $hashed]);

// Verify password
$stmt = $pdo->prepare("SELECT password FROM users WHERE username = ?");
$stmt->execute([$username]);
$user = $stmt->fetch();

if (password_verify($input_password, $user['password'])) {
    // Correct password
}
```

### 2. CSRF Protection

```php
// Generate token
if (!isset($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}

// In form
echo '<input type="hidden" name="csrf_token" value="' . $_SESSION['csrf_token'] . '">';

// Validate on submission
if (!hash_equals($_SESSION['csrf_token'], $_POST['csrf_token'] ?? '')) {
    die("CSRF validation failed");
}
```

### 3. Session Security

```php
// Secure session configuration
ini_set('session.cookie_httponly', 1);
ini_set('session.cookie_secure', 1);
ini_set('session.use_only_cookies', 1);
ini_set('session.cookie_samesite', 'Strict');

session_start();

// Regenerate session ID after login
session_regenerate_id(true);

// Session timeout
if (isset($_SESSION['LAST_ACTIVITY']) && (time() - $_SESSION['LAST_ACTIVITY'] > 1800)) {
    session_destroy();
    header('Location: login.php');
    exit();
}
$_SESSION['LAST_ACTIVITY'] = time();
```

### 4. Error Handling

**Don't expose sensitive information:**

```php
// Vulnerable - shows database structure
catch (PDOException $e) {
    die("Database error: " . $e->getMessage());
}

// Secure - log error, show generic message
catch (PDOException $e) {
    error_log("DB Error: " . $e->getMessage());
    die("An error occurred. Please try again later.");
}
```

### 5. File Upload Security

```php
$allowed_types = ['image/jpeg', 'image/png'];
$max_size = 5 * 1024 * 1024; // 5MB

if (!in_array($_FILES['upload']['type'], $allowed_types)) {
    die("Invalid file type");
}

if ($_FILES['upload']['size'] > $max_size) {
    die("File too large");
}

// Generate random filename
$extension = pathinfo($_FILES['upload']['name'], PATHINFO_EXTENSION);
$filename = bin2hex(random_bytes(16)) . '.' . $extension;

// Store outside web root if possible
move_uploaded_file($_FILES['upload']['tmp_name'], '/secure/uploads/' . $filename);
```

---

## Code Comparison

### SQL Injection: Before & After

#### Before (Vulnerable)

```php
$username = $_POST['username'];
$password = $_POST['password'];
$query = "SELECT * FROM users WHERE username = '$username' AND password = '$password'";
$result = mysqli_query($conn, $query);

if (mysqli_num_rows($result) > 0) {
    $user = mysqli_fetch_assoc($result);
    $_SESSION['user_id'] = $user['id'];
}
```

**Vulnerabilities:**
- ❌ Direct string concatenation
- ❌ No input validation
- ❌ Plain text password
- ❌ No prepared statements

#### After (Secure)

```php
$username = trim($_POST['username'] ?? '');
$password = $_POST['password'] ?? '';

if (!preg_match('/^[a-zA-Z0-9_]{3,20}$/', $username)) {
    die("Invalid username");
}

$pdo = getSecureConnection();
$stmt = $pdo->prepare("SELECT * FROM users WHERE username = :username LIMIT 1");
$stmt->execute(['username' => $username]);
$user = $stmt->fetch();

if ($user && password_verify($password, $user['password'])) {
    session_regenerate_id(true);
    $_SESSION['user_id'] = $user['id'];
}
```

**Improvements:**
- ✅ Prepared statements
- ✅ Input validation
- ✅ Password hashing
- ✅ Session security

### XSS: Before & After

#### Before (Vulnerable)

```php
$comment = $_POST['comment'];
mysqli_query($conn, "INSERT INTO comments (comment) VALUES ('$comment')");

$result = mysqli_query($conn, "SELECT * FROM comments");
while ($row = mysqli_fetch_assoc($result)) {
    echo "<div>" . $row['comment'] . "</div>";
}
```

**Vulnerabilities:**
- ❌ No output encoding
- ❌ No input validation
- ❌ SQL injection also present
- ❌ No CSRF protection

#### After (Secure)

```php
if (!hash_equals($_SESSION['csrf_token'], $_POST['csrf_token'])) {
    die("CSRF failed");
}

$comment = trim($_POST['comment']);
if (strlen($comment) > 1000) {
    die("Comment too long");
}

$pdo = getSecureConnection();
$stmt = $pdo->prepare("INSERT INTO comments (comment) VALUES (?)");
$stmt->execute([$comment]);

$stmt = $pdo->query("SELECT * FROM comments");
$comments = $stmt->fetchAll();

foreach ($comments as $c) {
    echo "<div>" . htmlspecialchars($c['comment'], ENT_QUOTES, 'UTF-8') . "</div>";
}
```

**Improvements:**
- ✅ Output encoding with htmlspecialchars()
- ✅ Input validation
- ✅ Prepared statements
- ✅ CSRF protection

---

## Testing Remediations

### Verify SQL Injection is Fixed

**Test 1 - Authentication Bypass:**
```
Username: admin' OR '1'='1' --
Password: anything
```
**Expected Result:** Login fails - treated as literal username

**Test 2 - UNION Attack:**
```
Search: ' UNION SELECT username, password FROM users --
```
**Expected Result:** Either rejected by validation or treated as literal search term

### Verify XSS is Fixed

**Test 1 - Stored XSS:**
```
Comment: <script>alert('XSS')</script>
```
**Expected Result:** Displayed as text: `&lt;script&gt;alert('XSS')&lt;/script&gt;`

**Test 2 - DOM-based XSS:**
```
URL: profile.php#<img src=x onerror=alert('XSS')>
```
**Expected Result:** Displayed as text, no execution

---

## Security Checklist

- [ ] All database queries use prepared statements
- [ ] All user input is validated
- [ ] All output is properly encoded
- [ ] Passwords are hashed (never stored plain text)
- [ ] Sessions are configured securely
- [ ] CSRF tokens on all state-changing operations
- [ ] Content Security Policy headers set
- [ ] HTTPOnly and Secure flags on cookies
- [ ] Error messages don't expose sensitive info
- [ ] Database user has minimal required permissions
- [ ] File uploads are validated and sanitized
- [ ] HTTPS enforced in production
- [ ] Security headers configured (X-Frame-Options, etc.)

---

## Resources

- [OWASP SQL Injection Prevention Cheat Sheet](https://cheatsheetseries.owasp.org/cheatsheets/SQL_Injection_Prevention_Cheat_Sheet.html)
- [OWASP XSS Prevention Cheat Sheet](https://cheatsheetseries.owasp.org/cheatsheets/Cross_Site_Scripting_Prevention_Cheat_Sheet.html)
- [PHP Manual: Prepared Statements](https://www.php.net/manual/en/pdo.prepared-statements.php)
- [OWASP Secure Coding Practices](https://owasp.org/www-project-secure-coding-practices-quick-reference-guide/)

---

*For vulnerability exploitation details, see [exploitation-examples.md](exploitation-examples.md)*
*For comprehensive analysis, see [SECURITY_REPORT.md](../SECURITY_REPORT.md)*
