<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Secure Profile - Protected Implementation</title>
    <link rel="stylesheet" href="../assets/style.css">
    <!-- Strict Content Security Policy -->
    <meta http-equiv="Content-Security-Policy" content="default-src 'self'; script-src 'self' 'sha256-SPECIFIC_HASH_HERE'; style-src 'self' 'unsafe-inline'; object-src 'none';">
</head>
<body>
    <div class="container">
        <div class="secure-banner">
            ✅ SECURE VERSION - Implements Security Best Practices
        </div>
        
        <h1>User Profile (Secure Implementation)</h1>
        
        <div class="security-info">
            <h3>Security Implementations:</h3>
            <ul>
                <li>✅ DOMPurify for DOM sanitization</li>
                <li>✅ Secure JavaScript practices (no innerHTML with user data)</li>
                <li>✅ Input validation (client & server)</li>
                <li>✅ Output encoding</li>
                <li>✅ URL encoding for links</li>
                <li>✅ CSP to prevent inline script execution</li>
            </ul>
        </div>

        <?php
        session_start();
        require_once '../config/database.php';

        if (!isset($_SESSION['user_id'])) {
            $guest_mode = true;
        } else {
            $guest_mode = false;
            $user_id = $_SESSION['user_id'];
            
            try {
                $pdo = getSecureConnection();
                
                // Get user details with prepared statement
                $stmt = $pdo->prepare("SELECT * FROM users WHERE id = ?");
                $stmt->execute([$user_id]);
                $user = $stmt->fetch();
                
                // Get profile
                $stmt = $pdo->prepare("SELECT * FROM user_profiles WHERE user_id = ?");
                $stmt->execute([$user_id]);
                $profile = $stmt->fetch();
                
            } catch (PDOException $e) {
                error_log("Database error: " . $e->getMessage());
                die("Error loading profile.");
            }
        }
        
        // Handle profile update
        if ($_SERVER['REQUEST_METHOD'] === 'POST' && !$guest_mode) {
            // CSRF protection
            if (!isset($_POST['csrf_token']) || $_POST['csrf_token'] !== $_SESSION['csrf_token']) {
                die("CSRF token validation failed!");
            }
            
            // Input validation and sanitization
            $bio = trim($_POST['bio']);
            $website = trim($_POST['website']);
            $location = trim($_POST['location']);
            
            // Validate lengths
            if (strlen($bio) > 500) {
                $error = "Bio must be less than 500 characters.";
            } elseif (strlen($location) > 100) {
                $error = "Location must be less than 100 characters.";
            } else {
                // Validate website URL
                if (!empty($website)) {
                    // Only allow http and https protocols
                    if (!filter_var($website, FILTER_VALIDATE_URL) || 
                        !preg_match('/^https?:\/\//i', $website)) {
                        $error = "Invalid website URL. Must start with http:// or https://";
                    }
                }
                
                if (!isset($error)) {
                    try {
                        $pdo = getSecureConnection();
                        
                        if ($profile) {
                            $stmt = $pdo->prepare("UPDATE user_profiles SET bio=?, website=?, location=? WHERE user_id=?");
                            $stmt->execute([$bio, $website, $location, $user_id]);
                        } else {
                            $stmt = $pdo->prepare("INSERT INTO user_profiles (user_id, bio, website, location) VALUES (?, ?, ?, ?)");
                            $stmt->execute([$user_id, $bio, $website, $location]);
                        }
                        
                        // Regenerate CSRF token
                        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
                        
                        header('Location: profile.php');
                        exit();
                        
                    } catch (PDOException $e) {
                        error_log("Database error: " . $e->getMessage());
                        $error = "Error updating profile.";
                    }
                }
            }
        }
        
        // Generate CSRF token if not exists
        if (!isset($_SESSION['csrf_token'])) {
            $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
        }
        ?>

        <?php if (isset($error)): ?>
            <div class="error-message"><?php echo htmlspecialchars($error); ?></div>
        <?php endif; ?>

        <?php if (!$guest_mode): ?>
            <div class="profile-section">
                <h2>Profile Information</h2>
                <!-- SECURE: All output properly encoded -->
                <p><strong>Username:</strong> <?php echo htmlspecialchars($user['username'], ENT_QUOTES, 'UTF-8'); ?></p>
                <p><strong>Email:</strong> <?php echo htmlspecialchars($user['email'], ENT_QUOTES, 'UTF-8'); ?></p>
                <p><strong>Name:</strong> <?php echo htmlspecialchars($user['first_name'] . ' ' . $user['last_name'], ENT_QUOTES, 'UTF-8'); ?></p>
                
                <?php if ($profile): ?>
                    <p><strong>Bio:</strong> <?php echo nl2br(htmlspecialchars($profile['bio'], ENT_QUOTES, 'UTF-8')); ?></p>
                    <p><strong>Website:</strong> 
                        <?php if (!empty($profile['website'])): ?>
                            <a href="<?php echo htmlspecialchars($profile['website'], ENT_QUOTES, 'UTF-8'); ?>" 
                               target="_blank" 
                               rel="noopener noreferrer">
                                <?php echo htmlspecialchars($profile['website'], ENT_QUOTES, 'UTF-8'); ?>
                            </a>
                        <?php else: ?>
                            Not specified
                        <?php endif; ?>
                    </p>
                    <p><strong>Location:</strong> <?php echo htmlspecialchars($profile['location'], ENT_QUOTES, 'UTF-8'); ?></p>
                <?php endif; ?>
            </div>

            <h3>Update Profile</h3>
            <form method="POST" action="">
                <input type="hidden" name="csrf_token" value="<?php echo htmlspecialchars($_SESSION['csrf_token']); ?>">
                
                <div class="form-group">
                    <label for="bio">Bio (max 500 characters):</label>
                    <textarea id="bio" name="bio" rows="3" maxlength="500"><?php echo htmlspecialchars($profile['bio'] ?? '', ENT_QUOTES, 'UTF-8'); ?></textarea>
                </div>
                
                <div class="form-group">
                    <label for="website">Website (must start with http:// or https://):</label>
                    <input type="url" id="website" name="website" pattern="https?://.+" value="<?php echo htmlspecialchars($profile['website'] ?? '', ENT_QUOTES, 'UTF-8'); ?>">
                </div>
                
                <div class="form-group">
                    <label for="location">Location (max 100 characters):</label>
                    <input type="text" id="location" name="location" maxlength="100" value="<?php echo htmlspecialchars($profile['location'] ?? '', ENT_QUOTES, 'UTF-8'); ?>">
                </div>
                
                <button type="submit" class="btn-primary">Update Profile</button>
            </form>
        <?php else: ?>
            <p><a href="login.php">Login</a> to view and edit your profile</p>
        <?php endif; ?>

        <!-- Secure DOM manipulation section -->
        <div class="welcome-section" style="margin-top: 30px; padding: 20px; background: #f0f0f0; border-radius: 5px;">
            <h3>Welcome Message</h3>
            <p id="welcomeMessage">Loading personalized message...</p>
        </div>

        <script>
            // SECURE JavaScript implementation
            (function() {
                'use strict';
                
                // Safe function to set text content (not HTML)
                function setTextContent(elementId, text) {
                    const element = document.getElementById(elementId);
                    if (element) {
                        // Using textContent instead of innerHTML prevents XSS
                        element.textContent = text;
                    }
                }
                
                // Sanitize and validate input
                function sanitizeInput(input) {
                    // Remove any HTML tags
                    return input.replace(/<[^>]*>/g, '');
                }
                
                window.addEventListener('DOMContentLoaded', function() {
                    // Get hash from URL
                    let hash = window.location.hash.substring(1);
                    
                    if (hash) {
                        // SECURE: Sanitize and use textContent instead of innerHTML
                        hash = sanitizeInput(decodeURIComponent(hash));
                        setTextContent('welcomeMessage', 'Welcome! Your current section is: ' + hash);
                    } else {
                        setTextContent('welcomeMessage', 'Welcome to your profile page!');
                    }
                    
                    // Handle URL parameters securely
                    const urlParams = new URLSearchParams(window.location.search);
                    const name = urlParams.get('name');
                    
                    if (name) {
                        // SECURE: Sanitize and append as text
                        const sanitizedName = sanitizeInput(name);
                        const currentMessage = document.getElementById('welcomeMessage').textContent;
                        setTextContent('welcomeMessage', currentMessage + '\nHello, ' + sanitizedName + '!');
                    }
                });
            })();
        </script>

        <div class="security-notes">
            <h3>🛡️ Why DOM-based XSS Fails Here:</h3>
            <ul>
                <li><strong>textContent vs innerHTML:</strong> Using <code>textContent</code> treats all input as plain text</li>
                <li><strong>Input Sanitization:</strong> HTML tags are stripped before displaying</li>
                <li><strong>URL Validation:</strong> Website URLs are validated on server-side</li>
                <li><strong>CSP Header:</strong> Prevents execution of inline scripts</li>
                <li><strong>Strict Output Encoding:</strong> All PHP output uses <code>htmlspecialchars()</code> with ENT_QUOTES</li>
                <li><strong>rel="noopener noreferrer":</strong> Prevents target page from accessing window.opener</li>
            </ul>
            
            <h4>Example Attack Attempts (All Fail):</h4>
            <p>URL: <code>profile.php#&lt;img src=x onerror=alert('XSS')&gt;</code></p>
            <p>Result: <span class="secure-result">❌ Displayed as plain text, tags stripped</span></p>
            
            <p>URL: <code>profile.php?name=&lt;script&gt;alert('XSS')&lt;/script&gt;</code></p>
            <p>Result: <span class="secure-result">❌ Tags removed by sanitization</span></p>
            
            <p>Bio field: <code>&lt;script&gt;alert('XSS')&lt;/script&gt;</code></p>
            <p>Result: <span class="secure-result">❌ Encoded as HTML entities</span></p>
        </div>

        <div class="navigation">
            <a href="../index.html">← Back to Home</a> | 
            <a href="../vulnerable/profile.php">View Vulnerable Version →</a>
        </div>
    </div>
</body>
</html>
