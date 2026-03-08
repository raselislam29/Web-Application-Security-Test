<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Vulnerable Comments - XSS Demo</title>
    <link rel="stylesheet" href="../assets/style.css">
</head>
<body>
    <div class="container">
        <div class="warning-banner">
            ⚠️ VULNERABLE VERSION - For Educational Testing Only
        </div>
        
        <h1>Product Comments (Vulnerable to XSS)</h1>
        
        <div class="vulnerability-info">
            <h3>Vulnerability: Cross-Site Scripting (XSS)</h3>
            <p><strong>Type:</strong> Stored XSS & Reflected XSS</p>
            <p><strong>Severity:</strong> High</p>
            <p><strong>Description:</strong> User input is displayed without proper HTML encoding, allowing script injection</p>
        </div>

        <?php
        session_start();
        require_once '../config/database.php';

        // Get product ID (Reflected XSS vulnerability here)
        $product_id = isset($_GET['product_id']) ? $_GET['product_id'] : 1;
        
        $message = '';
        
        // Handle comment submission
        if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_SESSION['user_id'])) {
            $user_id = $_SESSION['user_id'];
            $comment = $_POST['comment']; // VULNERABLE: No sanitization
            $rating = $_POST['rating'];
            
            $conn = getVulnerableConnection();
            
            // VULNERABLE: Storing unsanitized user input
            $query = "INSERT INTO comments (user_id, product_id, comment, rating) VALUES ($user_id, $product_id, '$comment', $rating)";
            
            if (mysqli_query($conn, $query)) {
                $message = "Comment posted successfully!";
            } else {
                $message = "Error posting comment: " . mysqli_error($conn);
            }
            
            mysqli_close($conn);
        }
        
        // Get product details
        $conn = getVulnerableConnection();
        $query = "SELECT * FROM products WHERE id = $product_id";
        $result = mysqli_query($conn, $query);
        $product = mysqli_fetch_assoc($result);
        ?>

        <?php if ($message): ?>
            <div class="success-message"><?php echo $message; ?></div>
        <?php endif; ?>

        <?php if ($product): ?>
            <div class="product-detail">
                <h2><?php echo $product['name']; ?></h2>
                <!-- VULNERABLE: Reflected XSS - product name displayed without encoding -->
                <p><strong>Category:</strong> <?php echo $product['category']; ?></p>
                <p><strong>Price:</strong> $<?php echo $product['price']; ?></p>
                <p><?php echo $product['description']; ?></p>
            </div>

            <h2>Customer Comments</h2>
            
            <?php
            // Fetch comments
            $query = "SELECT c.*, u.username FROM comments c JOIN users u ON c.user_id = u.id WHERE c.product_id = $product_id ORDER BY c.created_at DESC";
            $result = mysqli_query($conn, $query);
            
            if (mysqli_num_rows($result) > 0):
            ?>
                <div class="comments-section">
                    <?php while ($comment = mysqli_fetch_assoc($result)): ?>
                        <div class="comment-card">
                            <div class="comment-header">
                                <!-- VULNERABLE: Stored XSS - username displayed without encoding -->
                                <strong><?php echo $comment['username']; ?></strong>
                                <span class="rating">Rating: <?php echo str_repeat('⭐', $comment['rating']); ?></span>
                            </div>
                            <div class="comment-body">
                                <!-- VULNERABLE: Stored XSS - comment displayed without encoding -->
                                <?php echo $comment['comment']; ?>
                            </div>
                            <div class="comment-footer">
                                <small><?php echo $comment['created_at']; ?></small>
                            </div>
                        </div>
                    <?php endwhile; ?>
                </div>
            <?php else: ?>
                <p>No comments yet. Be the first to comment!</p>
            <?php endif; ?>

            <?php if (isset($_SESSION['user_id'])): ?>
                <h3>Add Your Comment</h3>
                <form method="POST" action="">
                    <div class="form-group">
                        <label for="comment">Comment:</label>
                        <textarea id="comment" name="comment" rows="4" required></textarea>
                    </div>
                    
                    <div class="form-group">
                        <label for="rating">Rating:</label>
                        <select id="rating" name="rating">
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

        <div class="exploit-examples">
            <h3>🔓 XSS Exploitation Examples:</h3>
            <h4>Stored XSS (via Comment Form):</h4>
            <ul>
                <li><strong>Basic Alert:</strong>
                    <br><code>&lt;script&gt;alert('XSS')&lt;/script&gt;</code>
                </li>
                <li><strong>Cookie Stealing:</strong>
                    <br><code>&lt;script&gt;alert(document.cookie)&lt;/script&gt;</code>
                </li>
                <li><strong>Image Tag Event Handler:</strong>
                    <br><code>&lt;img src=x onerror="alert('Stored XSS')"&gt;</code>
                </li>
                <li><strong>SVG-based XSS:</strong>
                    <br><code>&lt;svg onload="alert('XSS')"&gt;&lt;/svg&gt;</code>
                </li>
                <li><strong>Iframe Injection:</strong>
                    <br><code>&lt;iframe src="javascript:alert('XSS')"&gt;&lt;/iframe&gt;</code>
                </li>
            </ul>
            
            <h4>Reflected XSS (via URL):</h4>
            <ul>
                <li><strong>Via product_id parameter:</strong>
                    <br><code>?product_id=1&lt;script&gt;alert('Reflected')&lt;/script&gt;</code>
                </li>
            </ul>
        </div>

        <div class="navigation">
            <a href="../index.html">← Back to Home</a> | 
            <a href="../secure/comments.php">View Secure Version →</a>
        </div>

        <?php mysqli_close($conn); ?>
    </div>
</body>
</html>
