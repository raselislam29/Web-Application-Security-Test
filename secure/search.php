<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Secure Search - Protected Implementation</title>
    <link rel="stylesheet" href="../assets/style.css">
</head>
<body>
    <div class="container">
        <div class="secure-banner">
            ✅ SECURE VERSION - Implements Security Best Practices
        </div>
        
        <h1>Product Search (Secure Implementation)</h1>
        
        <div class="security-info">
            <h3>Security Implementations:</h3>
            <ul>
                <li>✅ Prepared Statements</li>
                <li>✅ Parameterized Queries</li>
                <li>✅ Input Validation & Sanitization</li>
                <li>✅ Output Encoding</li>
                <li>✅ Error Handling</li>
            </ul>
        </div>

        <form method="GET" action="">
            <div class="form-group">
                <label for="search">Search Products:</label>
                <input type="text" id="search" name="q" value="<?php echo isset($_GET['q']) ? htmlspecialchars($_GET['q']) : ''; ?>" placeholder="Enter product name..." maxlength="100">
            </div>
            <button type="submit" class="btn-primary">Search</button>
        </form>

        <?php
        require_once '../config/database.php';

        if (isset($_GET['q']) && !empty($_GET['q'])) {
            // Input validation and sanitization
            $search = trim($_GET['q']);
            
            // Limit search length
            if (strlen($search) > 100) {
                echo "<div class='error-message'>Search query too long. Maximum 100 characters allowed.</div>";
                exit();
            }
            
            // Basic validation - allow only safe characters
            if (!preg_match('/^[a-zA-Z0-9\s\-_\.]+$/', $search)) {
                echo "<div class='error-message'>Invalid characters in search query. Only letters, numbers, spaces, hyphens, underscores, and periods allowed.</div>";
                exit();
            }
            
            try {
                $pdo = getSecureConnection();
                
                // SECURE: Prepared statement with parameterized query
                $stmt = $pdo->prepare("SELECT id, name, description, price, category, stock FROM products WHERE name LIKE :search OR description LIKE :search ORDER BY name");
                
                $searchParam = '%' . $search . '%';
                $stmt->execute(['search' => $searchParam]);
                
                // Display secure query for educational purposes
                echo "<div class='debug-info'>";
                echo "<strong>Debug - Using Prepared Statement:</strong><br>";
                echo "<code>SELECT id, name, description, price, category, stock FROM products WHERE name LIKE :search OR description LIKE :search</code><br>";
                echo "<em>Search parameter: <strong>" . htmlspecialchars($searchParam) . "</strong> (safely bound)</em>";
                echo "</div>";
                
                $results = $stmt->fetchAll();
                $num_rows = count($results);
                
                echo "<h2>Search Results: " . htmlspecialchars($num_rows) . " found</h2>";
                
                if ($num_rows > 0) {
                    echo "<div class='results-grid'>";
                    foreach ($results as $row) {
                        echo "<div class='product-card'>";
                        // SECURE: Output encoding with htmlspecialchars
                        echo "<h3>" . htmlspecialchars($row['name']) . "</h3>";
                        echo "<p><strong>Category:</strong> " . htmlspecialchars($row['category']) . "</p>";
                        echo "<p><strong>Price:</strong> $" . htmlspecialchars(number_format($row['price'], 2)) . "</p>";
                        echo "<p><strong>Stock:</strong> " . htmlspecialchars($row['stock']) . " units</p>";
                        echo "<p>" . htmlspecialchars($row['description']) . "</p>";
                        echo "<a href='../secure/comments.php?product_id=" . urlencode($row['id']) . "' class='btn-secondary'>View Comments</a>";
                        echo "</div>";
                    }
                    echo "</div>";
                } else {
                    echo "<p>No products found matching your search.</p>";
                }
                
            } catch (PDOException $e) {
                // Don't expose database errors to users
                error_log("Database error: " . $e->getMessage());
                echo "<div class='error-message'>An error occurred while searching. Please try again later.</div>";
            }
        }
        ?>

        <div class="security-notes">
            <h3>🛡️ Why SQL Injection Fails Here:</h3>
            <ul>
                <li><strong>Prepared Statements:</strong> Query structure is defined first, data is bound separately</li>
                <li><strong>No String Concatenation:</strong> User input never directly modifies the SQL query</li>
                <li><strong>Input Validation:</strong> Regex pattern ensures only safe characters are allowed</li>
                <li><strong>Limited Columns:</strong> Only necessary columns are selected (not SELECT *)</li>
                <li><strong>Output Encoding:</strong> All output is encoded with htmlspecialchars()</li>
                <li><strong>Error Handling:</strong> Database errors are logged but not shown to users</li>
            </ul>
            
            <h4>Example Attack Attempts (All Fail):</h4>
            <p>Input: <code>' OR '1'='1</code></p>
            <p>Result: <span class="secure-result">❌ Rejected by input validation (contains quotes)</span></p>
            
            <p>Input: <code>' UNION SELECT username, password FROM users --</code></p>
            <p>Result: <span class="secure-result">❌ Rejected by input validation (contains SQL keywords and quotes)</span></p>
            
            <p>Even if validation is bypassed, prepared statements ensure the input is treated as data, not code.</p>
        </div>

        <div class="navigation">
            <a href="../index.html">← Back to Home</a> | 
            <a href="../vulnerable/search.php">View Vulnerable Version →</a>
        </div>
    </div>
</body>
</html>
