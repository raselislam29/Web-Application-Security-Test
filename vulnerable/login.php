<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Vulnerable Login - SQL Injection Demo</title>
    <link rel="stylesheet" href="../assets/style.css">
</head>
<body>
    <div class="container">
        <div class="warning-banner">
            ⚠️ VULNERABLE VERSION - For Educational Testing Only
        </div>
        
        <h1>Login System (Vulnerable to SQL Injection)</h1>
        
        <div class="vulnerability-info">
            <h3>Vulnerability: SQL Injection</h3>
            <p><strong>Type:</strong> Authentication Bypass</p>
            <p><strong>Severity:</strong> Critical</p>
            <p><strong>Description:</strong> User input is directly concatenated into SQL query without sanitization</p>
        </div>

        <?php
        session_start();
        require_once '../config/database.php';

        $error = '';
        $success = '';

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $username = $_POST['username'];
            $password = $_POST['password'];
            
            // VULNERABLE CODE: Direct string concatenation
            // This allows SQL injection attacks
            $conn = getVulnerableConnection();
            
            // INSECURE QUERY - Vulnerable to SQL Injection
            $query = "SELECT * FROM users WHERE username = '$username' AND password = '$password'";
            
            // Display query for educational purposes
            echo "<div class='debug-info'>";
            echo "<strong>Debug - SQL Query:</strong><br>";
            echo "<code>" . htmlspecialchars($query) . "</code>";
            echo "</div>";
            
            $result = mysqli_query($conn, $query);
            
            if ($result && mysqli_num_rows($result) > 0) {
                $user = mysqli_fetch_assoc($result);
                $_SESSION['user_id'] = $user['id'];
                $_SESSION['username'] = $user['username'];
                $_SESSION['role'] = $user['role'];
                
                $success = "Login successful! Welcome, " . htmlspecialchars($user['username']);
                
                // Log the attempt
                $ip = $_SERVER['REMOTE_ADDR'];
                $log_query = "INSERT INTO login_attempts (username, ip_address, success) VALUES ('$username', '$ip', TRUE)";
                mysqli_query($conn, $log_query);
                
            } else {
                $error = "Invalid username or password!";
                
                // Log failed attempt
                $ip = $_SERVER['REMOTE_ADDR'];
                $log_query = "INSERT INTO login_attempts (username, ip_address, success) VALUES ('$username', '$ip', FALSE)";
                mysqli_query($conn, $log_query);
            }
            
            mysqli_close($conn);
        }
        ?>

        <?php if ($error): ?>
            <div class="error-message"><?php echo $error; ?></div>
        <?php endif; ?>

        <?php if ($success): ?>
            <div class="success-message"><?php echo $success; ?></div>
            <p><a href="dashboard.php">Go to Dashboard</a></p>
        <?php else: ?>
            <form method="POST" action="">
                <div class="form-group">
                    <label for="username">Username:</label>
                    <input type="text" id="username" name="username" required>
                </div>
                
                <div class="form-group">
                    <label for="password">Password:</label>
                    <input type="password" id="password" name="password" required>
                </div>
                
                <button type="submit" class="btn-primary">Login</button>
            </form>
        <?php endif; ?>

        <div class="exploit-examples">
            <h3>🔓 SQL Injection Exploitation Examples:</h3>
            <ul>
                <li><strong>Authentication Bypass:</strong>
                    <br>Username: <code>admin' OR '1'='1' --</code>
                    <br>Password: <code>anything</code>
                </li>
                <li><strong>Alternative Bypass:</strong>
                    <br>Username: <code>' OR 1=1 --</code>
                    <br>Password: <code>anything</code>
                </li>
                <li><strong>Advanced Bypass:</strong>
                    <br>Username: <code>admin' #</code>
                    <br>Password: <code>anything</code>
                </li>
                <li><strong>Union-based Attack:</strong>
                    <br>Username: <code>' UNION SELECT NULL, 'admin', 'password', NULL, NULL, NULL, 'admin', NULL --</code>
                    <br>Password: <code>password</code>
                </li>
            </ul>
        </div>

        <div class="test-credentials">
            <h3>Valid Test Credentials:</h3>
            <p>Username: <strong>admin</strong> | Password: <strong>admin123</strong></p>
            <p>Username: <strong>john_doe</strong> | Password: <strong>password123</strong></p>
        </div>

        <div class="navigation">
            <a href="../index.html">← Back to Home</a> | 
            <a href="../secure/login.php">View Secure Version →</a>
        </div>
    </div>
</body>
</html>
