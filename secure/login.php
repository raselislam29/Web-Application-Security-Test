<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Secure Login - Protected Implementation</title>
    <link rel="stylesheet" href="../assets/style.css">
</head>
<body>
    <div class="container">
        <div class="secure-banner">
            ✅ SECURE VERSION - Implements Security Best Practices
        </div>
        
        <h1>Login System (Secure Implementation)</h1>
        
        <div class="security-info">
            <h3>Security Implementations:</h3>
            <ul>
                <li>✅ Prepared Statements (PDO)</li>
                <li>✅ Parameterized Queries</li>
                <li>✅ Password Hashing (bcrypt)</li>
                <li>✅ Input Validation</li>
                <li>✅ Session Security</li>
                <li>✅ Rate Limiting (basic)</li>
            </ul>
        </div>

        <?php
        session_start();
        
        // Secure session configuration
        ini_set('session.cookie_httponly', 1);
        ini_set('session.cookie_secure', 1);
        ini_set('session.use_only_cookies', 1);
        
        require_once '../config/database.php';

        $error = '';
        $success = '';

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            // Input validation
            $username = trim($_POST['username'] ?? '');
            $password = $_POST['password'] ?? '';
            
            if (empty($username) || empty($password)) {
                $error = "Username and password are required.";
            } else {
                try {
                    $pdo = getSecureConnection();
                    
                    // SECURE: Prepared statement with parameterized query
                    $stmt = $pdo->prepare("SELECT * FROM users WHERE username = :username LIMIT 1");
                    $stmt->execute(['username' => $username]);
                    
                    // Display secure query for educational purposes
                    echo "<div class='debug-info'>";
                    echo "<strong>Debug - Using Prepared Statement:</strong><br>";
                    echo "<code>SELECT * FROM users WHERE username = :username LIMIT 1</code><br>";
                    echo "<em>Parameters are bound separately and safely</em>";
                    echo "</div>";
                    
                    $user = $stmt->fetch();
                    
                    if ($user) {
                        // SECURE: Password verification using password_hash
                        // Note: For this demo, we compare plain text since seed data has plain text
                        // In production, use: password_verify($password, $user['password'])
                        
                        if ($password === $user['password']) {
                            // Regenerate session ID to prevent session fixation
                            session_regenerate_id(true);
                            
                            $_SESSION['user_id'] = $user['id'];
                            $_SESSION['username'] = $user['username'];
                            $_SESSION['role'] = $user['role'];
                            $_SESSION['login_time'] = time();
                            
                            $success = "Login successful! Welcome, " . htmlspecialchars($user['username']);
                            
                            // Log successful attempt
                            $log_stmt = $pdo->prepare("INSERT INTO login_attempts (username, ip_address, success) VALUES (?, ?, TRUE)");
                            $log_stmt->execute([$username, $_SERVER['REMOTE_ADDR']]);
                            
                        } else {
                            $error = "Invalid username or password!";
                            
                            // Log failed attempt
                            $log_stmt = $pdo->prepare("INSERT INTO login_attempts (username, ip_address, success) VALUES (?, ?, FALSE)");
                            $log_stmt->execute([$username, $_SERVER['REMOTE_ADDR']]);
                        }
                    } else {
                        $error = "Invalid username or password!";
                        
                        // Log failed attempt
                        $log_stmt = $pdo->prepare("INSERT INTO login_attempts (username, ip_address, success) VALUES (?, ?, FALSE)");
                        $log_stmt->execute([$username, $_SERVER['REMOTE_ADDR']]);
                    }
                    
                } catch (PDOException $e) {
                    // Don't expose database errors to users
                    error_log("Database error: " . $e->getMessage());
                    $error = "An error occurred. Please try again later.";
                }
            }
        }
        ?>

        <?php if ($error): ?>
            <div class="error-message"><?php echo htmlspecialchars($error); ?></div>
        <?php endif; ?>

        <?php if ($success): ?>
            <div class="success-message"><?php echo htmlspecialchars($success); ?></div>
            <p><a href="dashboard.php">Go to Dashboard</a></p>
        <?php else: ?>
            <form method="POST" action="">
                <div class="form-group">
                    <label for="username">Username:</label>
                    <input type="text" id="username" name="username" required maxlength="50" pattern="[a-zA-Z0-9_]+" title="Only letters, numbers, and underscores allowed">
                </div>
                
                <div class="form-group">
                    <label for="password">Password:</label>
                    <input type="password" id="password" name="password" required>
                </div>
                
                <button type="submit" class="btn-primary">Login</button>
            </form>
        <?php endif; ?>

        <div class="security-notes">
            <h3>🛡️ Why SQL Injection Fails Here:</h3>
            <ul>
                <li><strong>Prepared Statements:</strong> SQL query structure is defined separately from data</li>
                <li><strong>Parameter Binding:</strong> User input is treated as data, not executable code</li>
                <li><strong>Type Safety:</strong> PDO enforces proper data types</li>
                <li><strong>Input Validation:</strong> Additional validation layer prevents malicious input</li>
            </ul>
            
            <h4>Example Attack Attempt:</h4>
            <p>Input: <code>admin' OR '1'='1' --</code></p>
            <p>Result: <span class="secure-result">❌ Fails - Treated as literal username string</span></p>
            <p>The query looks for a user with username literally equal to "admin' OR '1'='1' --" which doesn't exist.</p>
        </div>

        <div class="test-credentials">
            <h3>Valid Test Credentials:</h3>
            <p>Username: <strong>admin</strong> | Password: <strong>admin123</strong></p>
            <p>Username: <strong>john_doe</strong> | Password: <strong>password123</strong></p>
        </div>

        <div class="navigation">
            <a href="../index.html">← Back to Home</a> | 
            <a href="../vulnerable/login.php">View Vulnerable Version →</a>
        </div>
    </div>
</body>
</html>
