<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Secure Dashboard</title>
    <link rel="stylesheet" href="../assets/style.css">
</head>
<body>
    <div class="container">
        <?php
        session_start();
        
        if (!isset($_SESSION['user_id'])) {
            header('Location: login.php');
            exit();
        }
        
        require_once '../config/database.php';
        
        try {
            $pdo = getSecureConnection();
            
            // Get user details with prepared statement
            $stmt = $pdo->prepare("SELECT * FROM users WHERE id = ?");
            $stmt->execute([$_SESSION['user_id']]);
            $user = $stmt->fetch();
            
            if (!$user) {
                session_destroy();
                header('Location: login.php');
                exit();
            }
            
        } catch (PDOException $e) {
            error_log("Database error: " . $e->getMessage());
            die("Error loading dashboard.");
        }
        ?>
        
        <div class="success-message">
            ✓ Successfully Logged In (Secure Authentication)
        </div>
        
        <h1>Dashboard</h1>
        
        <div class="user-info">
            <h2>User Information:</h2>
            <p><strong>ID:</strong> <?php echo htmlspecialchars($user['id']); ?></p>
            <p><strong>Username:</strong> <?php echo htmlspecialchars($user['username']); ?></p>
            <p><strong>Email:</strong> <?php echo htmlspecialchars($user['email']); ?></p>
            <p><strong>Role:</strong> <?php echo htmlspecialchars($user['role']); ?></p>
            <p><strong>Name:</strong> <?php echo htmlspecialchars($user['first_name'] . ' ' . $user['last_name']); ?></p>
        </div>
        
        <div class="actions">
            <a href="search.php" class="btn-primary">Search Products</a>
            <a href="comments.php" class="btn-primary">View Comments</a>
            <a href="profile.php" class="btn-primary">My Profile</a>
            <a href="logout.php" class="btn-secondary">Logout</a>
        </div>
        
        <div class="navigation">
            <a href="../index.html">← Back to Home</a>
        </div>
    </div>
</body>
</html>
