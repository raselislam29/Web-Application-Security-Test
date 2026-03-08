<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Secure Comments - Protected Implementation</title>
    <link rel="stylesheet" href="../assets/style.css">
    <!-- Content Security Policy -->
    <meta http-equiv="Content-Security-Policy" content="default-src 'self'; script-src 'self'; style-src 'self' 'unsafe-inline';">
</head>
<body>
    <div class="container">
        <div class="secure-banner">
            ✅ SECURE VERSION - Implements Security Best Practices
        </div>
        
        <h1>Product Comments (Secure Implementation)</h1>
        
        <div class="security-info">
            <h3>Security Implementations:</h3>
            <ul>
                <li>✅ Output Encoding (htmlspecialchars)</li>
                <li>✅ Input Validation & Sanitization</li>
                <li>✅ Content Security Policy (CSP)</li>
                <li>✅ Prepared Statements</li>
                <li>✅ HTTPOnly Cookies</li>
                <li>✅ CSRF Protection</li>
            </ul>
        </div>

        <?php
        session_start();
        
        // Secure session configuration
        ini_set('session.cookie_httponly', 1);
        ini_set('session.cookie_secure', 0); // Set to 1 for HTTPS
        
        require_once '../config/database.php';

        // CSRF Token Generation
        if (!isset($_SESSION['csrf_token'])) {
            $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
        }

        // Get and validate product ID
        $product_id = filter_input(INPUT_GET, 'product_id', FILTER_VALIDATE_INT);
        if (!$product_id) {
            $product_id = 1;
        }
        
        $message = '';
        
        // Handle comment submission
        if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_SESSION['user_id'])) {
            // CSRF Token Validation
            if (!isset($_POST['csrf_token']) || $_POST['csrf_token'] !== $_SESSION['csrf_token']) {
                die("CSRF token validation failed!");
            }
            
            $user_id = $_SESSION['user_id'];
            
            // Input validation and sanitization
            $comment = trim($_POST['comment']);
            $rating = filter_input(INPUT_POST, 'rating', FILTER_VALIDATE_INT);
            
            // Validate comment length
            if (strlen($comment) < 1 || strlen($comment) > 1000) {
                $message = "Comment must be between 1 and 1000 characters.";
            } elseif ($rating < 1 || $rating > 5) {
                $message = "Rating must be between 1 and 5.";
            } else {
                try {
                    $pdo = getSecureConnection();
                    
                    // SECURE: Prepared statement
                    $stmt = $pdo->prepare("INSERT INTO comments (user_id, product_id, comment, rating) VALUES (?, ?, ?, ?)");
                    $stmt->execute([$user_id, $product_id, $comment, $rating]);
                    
                    $message = "Comment posted successfully!";
                    
                    // Regenerate CSRF token
                    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
                    
                } catch (PDOException $e) {
                    error_log("Database error: " . $e->getMessage());
                    $message = "Error posting comment. Please try again.";
                }
            }
        }
        
        // Get product details
        try {
            $pdo = getSecureConnection();
            
            $stmt = $pdo->prepare("SELECT * FROM products WHERE id = ?");
            $stmt->execute([$product_id]);
            $product = $stmt->fetch();
            
        } catch (PDOException $e) {
            error_log("Database error: " . $e->getMessage());
            die("Error loading product information.");
        }
        ?>

        <?php if ($message): ?>
            <div class="<?php echo strpos($message, 'success') !== false ? 'success-message' : 'error-message'; ?>">
                <?php echo htmlspecialchars($message); ?>
            </div>
        <?php endif; ?>

        <?php if ($product): ?>
            <div class="product-detail">
                <!-- SECURE: All output is encoded -->
                <h2><?php echo htmlspecialchars($product['name'], ENT_QUOTES, 'UTF-8'); ?></h2>
                <p><strong>Category:</strong> <?php echo htmlspecialchars($product['category'], ENT_QUOTES, 'UTF-8'); ?></p>
                <p><strong>Price:</strong> $<?php echo htmlspecialchars(number_format($product['price'], 2), ENT_QUOTES, 'UTF-8'); ?></p>
                <p><?php echo htmlspecialchars($product['description'], ENT_QUOTES, 'UTF-8'); ?></p>
            </div>

            <h2>Customer Comments</h2>
            
            <?php
            try {
                // Fetch comments with prepared statement
                $stmt = $pdo->prepare("SELECT c.*, u.username FROM comments c JOIN users u ON c.user_id = u.id WHERE c.product_id = ? ORDER BY c.created_at DESC");
                $stmt->execute([$product_id]);
                $comments = $stmt->fetchAll();
                
                if (count($comments) > 0):
            ?>
                <div class="comments-section">
                    <?php foreach ($comments as $comment): ?>
                        <div class="comment-card">
                            <div class="comment-header">
                                <!-- SECURE: Username encoded -->
                                <strong><?php echo htmlspecialchars($comment['username'], ENT_QUOTES, 'UTF-8'); ?></strong>
                                <span class="rating">Rating: <?php echo str_repeat('⭐', intval($comment['rating'])); ?></span>
                            </div>
                            <div class="comment-body">
                                <!-- SECURE: Comment content encoded with ENT_QUOTES to prevent attribute-based XSS -->
                                <?php echo htmlspecialchars($comment['comment'], ENT_QUOTES, 'UTF-8'); ?>
                            </div>
                            <div class="comment-footer">
                                <small><?php echo htmlspecialchars($comment['created_at'], ENT_QUOTES, 'UTF-8'); ?></small>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            <?php 
                else: 
                    echo "<p>No comments yet. Be the first to comment!</p>";
                endif;
                
            } catch (PDOException $e) {
                error_log("Database error: " . $e->getMessage());
                echo "<p>Error loading comments.</p>";
            }
            ?>

            <?php if (isset($_SESSION['user_id'])): ?>
                <h3>Add Your Comment</h3>
                <form method="POST" action="">
                    <!-- CSRF Token -->
                    <input type="hidden" name="csrf_token" value="<?php echo htmlspecialchars($_SESSION['csrf_token']); ?>">
                    
                    <div class="form-group">
                        <label for="comment">Comment (max 1000 characters):</label>
                        <textarea id="comment" name="comment" rows="4" required maxlength="1000"></textarea>
                    </div>
                    
                    <div class="form-group">
                        <label for="rating">Rating:</label>
                        <select id="rating" name="rating" required>
                            <option value="5">5 - Excellent</option>
                            <option value="4">4 - Good</option>
                            <option value="3">3 - Average</option>
                            <option value="2">2 - Poor</option>
                            <option value="1">1 - Terrible</option>
                        </select>
                    </div>
                    
                    <button type="submit" class="btn-primary">Post Comment</button>
                </form>
            <?php else: ?>
                <p><a href="login.php">Login</a> to post a comment</p>
            <?php endif; ?>

        <?php else: ?>
            <div class="error-message">Product not found!</div>
        <?php endif; ?>

        <div class="security-notes">
            <h3>🛡️ Why XSS Fails Here:</h3>
            <ul>
                <li><strong>Output Encoding:</strong> All user input is encoded with <code>htmlspecialchars()</code> using ENT_QUOTES</li>
                <li><strong>Content Security Policy:</strong> CSP header prevents inline scripts from executing</li>
                <li><strong>Input Validation:</strong> Length and format validation on all inputs</li>
                <li><strong>HTTPOnly Cookies:</strong> Session cookies cannot be accessed by JavaScript</li>
                <li><strong>CSRF Protection:</strong> Token validation prevents cross-site request forgery</li>
                <li><strong>Prepared Statements:</strong> Prevents SQL injection in comment storage</li>
            </ul>
            
            <h4>Example Attack Attempts (All Fail):</h4>
            <p>Input: <code>&lt;script&gt;alert('XSS')&lt;/script&gt;</code></p>
            <p>Result: <span class="secure-result">❌ Displayed as plain text, not executed</span></p>
            <p>Output: <code>&amp;lt;script&amp;gt;alert('XSS')&amp;lt;/script&amp;gt;</code></p>
            
            <p>Input: <code>&lt;img src=x onerror="alert('XSS')"&gt;</code></p>
            <p>Result: <span class="secure-result">❌ Encoded and displayed as text</span></p>
            <p>Even if encoding fails, CSP would block execution</p>
        </div>

        <div class="navigation">
            <a href="../index.html">← Back to Home</a> | 
            <a href="../vulnerable/comments.php?product_id=<?php echo urlencode($product_id); ?>">View Vulnerable Version →</a>
        </div>
    </div>
</body>
</html>
