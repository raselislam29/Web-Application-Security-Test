<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Vulnerable Profile - DOM XSS Demo</title>
    <link rel="stylesheet" href="../assets/style.css">
</head>
<body>
    <div class="container">
        <div class="warning-banner">
            ⚠️ VULNERABLE VERSION - For Educational Testing Only
        </div>
        
        <h1>User Profile (Vulnerable to DOM-based XSS)</h1>
        
        <div class="vulnerability-info">
            <h3>Vulnerability: DOM-based XSS</h3>
            <p><strong>Type:</strong> Client-Side XSS</p>
            <p><strong>Severity:</strong> High</p>
            <p><strong>Description:</strong> JavaScript processes URL fragments without sanitization</p>
        </div>

        <?php
        session_start();
        require_once '../config/database.php';

        // Check if user is logged in
        if (!isset($_SESSION['user_id'])) {
            // Allow viewing without login for demonstration
            $guest_mode = true;
        } else {
            $guest_mode = false;
            $user_id = $_SESSION['user_id'];
            
            $conn = getVulnerableConnection();
            
            // Get user details
            $query = "SELECT * FROM users WHERE id = $user_id";
            $result = mysqli_query($conn, $query);
            $user = mysqli_fetch_assoc($result);
            
            // Get profile
            $query = "SELECT * FROM user_profiles WHERE user_id = $user_id";
            $result = mysqli_query($conn, $query);
            $profile = mysqli_fetch_assoc($result);
            
            mysqli_close($conn);
        }
        
        // Handle profile update
        if ($_SERVER['REQUEST_METHOD'] === 'POST' && !$guest_mode) {
            $bio = $_POST['bio']; // VULNERABLE: No sanitization
            $website = $_POST['website'];
            $location = $_POST['location'];
            
            $conn = getVulnerableConnection();
            
            if ($profile) {
                $query = "UPDATE user_profiles SET bio='$bio', website='$website', location='$location' WHERE user_id=$user_id";
            } else {
                $query = "INSERT INTO user_profiles (user_id, bio, website, location) VALUES ($user_id, '$bio', '$website', '$location')";
            }
            
            mysqli_query($conn, $query);
            mysqli_close($conn);
            
            header('Location: profile.php');
            exit();
        }
        ?>

        <?php if (!$guest_mode): ?>
            <div class="profile-section">
                <h2>Profile Information</h2>
                <p><strong>Username:</strong> <?php echo $user['username']; ?></p>
                <p><strong>Email:</strong> <?php echo $user['email']; ?></p>
                <p><strong>Name:</strong> <?php echo $user['first_name'] . ' ' . $user['last_name']; ?></p>
                
                <?php if ($profile): ?>
                    <!-- VULNERABLE: Stored XSS in profile fields -->
                    <p><strong>Bio:</strong> <?php echo $profile['bio']; ?></p>
                    <p><strong>Website:</strong> <a href="<?php echo $profile['website']; ?>"><?php echo $profile['website']; ?></a></p>
                    <p><strong>Location:</strong> <?php echo $profile['location']; ?></p>
                <?php endif; ?>
            </div>

            <h3>Update Profile</h3>
            <form method="POST" action="">
                <div class="form-group">
                    <label for="bio">Bio:</label>
                    <textarea id="bio" name="bio" rows="3"><?php echo $profile['bio'] ?? ''; ?></textarea>
                </div>
                
                <div class="form-group">
                    <label for="website">Website:</label>
                    <input type="text" id="website" name="website" value="<?php echo $profile['website'] ?? ''; ?>">
                </div>
                
                <div class="form-group">
                    <label for="location">Location:</label>
                    <input type="text" id="location" name="location" value="<?php echo $profile['location'] ?? ''; ?>">
                </div>
                
                <button type="submit" class="btn-primary">Update Profile</button>
            </form>
        <?php endif; ?>

        <!-- DOM-based XSS Vulnerable Section -->
        <div class="welcome-section" style="margin-top: 30px; padding: 20px; background: #f0f0f0; border-radius: 5px;">
            <h3>Welcome Message</h3>
            <p id="welcomeMessage">Loading personalized message...</p>
        </div>

        <script>
            // VULNERABLE: DOM-based XSS
            // The hash fragment from URL is inserted directly into the page
            window.onload = function() {
                // Get the hash from URL (everything after #)
                var hash = window.location.hash.substring(1);
                
                if (hash) {
                    // VULNERABLE: Directly inserting user-controlled data into innerHTML
                    document.getElementById('welcomeMessage').innerHTML = 
                        'Welcome! Your current section is: ' + decodeURIComponent(hash);
                } else {
                    document.getElementById('welcomeMessage').innerHTML = 
                        'Welcome to your profile page!';
                }
                
                // Also vulnerable: Reading from URL parameters
                var urlParams = new URLSearchParams(window.location.search);
                var name = urlParams.get('name');
                if (name) {
                    // VULNERABLE: Direct DOM manipulation
                    document.getElementById('welcomeMessage').innerHTML += 
                        '<br>Hello, ' + name + '!';
                }
            };
            
            // Another vulnerable function
            function displayCustomMessage(msg) {
                // VULNERABLE: eval-like behavior
                document.getElementById('welcomeMessage').innerHTML = msg;
            }
        </script>

        <div class="exploit-examples">
            <h3>🔓 DOM-based XSS Exploitation Examples:</h3>
            <h4>Hash Fragment Injection:</h4>
            <ul>
                <li><strong>Basic Script Injection:</strong>
                    <br><code>#&lt;img src=x onerror=alert('DOM-XSS')&gt;</code>
                    <br>URL: <code>profile.php#&lt;img src=x onerror=alert('DOM-XSS')&gt;</code>
                </li>
                <li><strong>Script Tag:</strong>
                    <br><code>#&lt;script&gt;alert(document.cookie)&lt;/script&gt;</code>
                </li>
                <li><strong>Event Handler:</strong>
                    <br><code>#&lt;svg onload=alert('XSS')&gt;</code>
                </li>
            </ul>
            
            <h4>URL Parameter Injection:</h4>
            <ul>
                <li><strong>Name parameter:</strong>
                    <br><code>?name=&lt;img src=x onerror=alert('XSS')&gt;</code>
                </li>
            </ul>
            
            <h4>Stored XSS in Profile Fields:</h4>
            <ul>
                <li><strong>Bio field:</strong>
                    <br><code>&lt;script&gt;alert('Stored XSS in Bio')&lt;/script&gt;</code>
                </li>
                <li><strong>Website field:</strong>
                    <br><code>javascript:alert('XSS')</code>
                </li>
            </ul>
        </div>

        <div class="navigation">
            <a href="../index.html">← Back to Home</a> | 
            <a href="../secure/profile.php">View Secure Version →</a>
        </div>
    </div>
</body>
</html>
