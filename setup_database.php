<?php
// Database setup script for Tegelwerk project
// This script will create the database and table structure

// Database configuration (same as your project)
$host = 'localhost';
$username = 'root';
$password = '';

try {
    // First, connect without specifying a database
    $pdo = new PDO("mysql:host=$host", $username, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    
    echo "✅ Connected to MySQL successfully<br>";
    
    // Create database if it doesn't exist
    $sql = "CREATE DATABASE IF NOT EXISTS tegelwerk_db CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci";
    $pdo->exec($sql);
    echo "✅ Database 'tegelwerk_db' created/verified successfully<br>";
    
    // Select the database
    $pdo->exec("USE tegelwerk_db");
    echo "✅ Database 'tegelwerk_db' selected<br>";
    
    // Create the work_pictures table
    $sql = "CREATE TABLE IF NOT EXISTS work_pictures (
        id INT AUTO_INCREMENT PRIMARY KEY,
        title VARCHAR(255) NOT NULL,
        description TEXT,
        image_path VARCHAR(500) NOT NULL,
        category VARCHAR(100),
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci";
    
    $pdo->exec($sql);
    echo "✅ Table 'work_pictures' created/verified successfully<br>";
    
    // Insert some sample data
    $sample_data = [
        [
            'title' => 'Modern Bathroom Tile Installation',
            'description' => 'Beautiful ceramic tile installation in a modern bathroom with custom patterns.',
            'image_path' => 'uploads/sample-bathroom.jpg',
            'category' => 'Bathroom'
        ],
        [
            'title' => 'Kitchen Backsplash',
            'description' => 'Elegant kitchen backsplash with mosaic tile design and perfect grout lines.',
            'image_path' => 'uploads/sample-kitchen.jpg',
            'category' => 'Kitchen'
        ],
        [
            'title' => 'Commercial Floor Installation',
            'description' => 'Durable commercial floor tiles installed in a high-traffic office building.',
            'image_path' => 'uploads/sample-commercial.jpg',
            'category' => 'Commercial'
        ]
    ];
    
    // Check if table is empty before inserting sample data
    $stmt = $pdo->query("SELECT COUNT(*) FROM work_pictures");
    $count = $stmt->fetchColumn();
    
    if ($count == 0) {
        $insert_sql = "INSERT INTO work_pictures (title, description, image_path, category) VALUES (?, ?, ?, ?)";
        $stmt = $pdo->prepare($insert_sql);
        
        foreach ($sample_data as $data) {
            $stmt->execute([$data['title'], $data['description'], $data['image_path'], $data['category']]);
        }
        echo "✅ Sample data inserted successfully<br>";
    } else {
        echo "ℹ️ Table already contains data, skipping sample data insertion<br>";
    }
    
    // Verify the setup
    $stmt = $pdo->query("SELECT COUNT(*) FROM work_pictures");
    $total_pictures = $stmt->fetchColumn();
    
    echo "<br><strong>🎉 Database setup completed successfully!</strong><br>";
    echo "📊 Total pictures in database: $total_pictures<br>";
    echo "🔗 You can now access your project at: <a href='index.php'>index.php</a><br>";
    echo "🔐 Admin panel at: <a href='admin/login.php'>admin/login.php</a><br>";
    echo "📝 Username: admin, Password: tegelwerk2024<br>";
    
} catch(PDOException $e) {
    die("❌ Database setup failed: " . $e->getMessage());
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Database Setup - Tegelwerk</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            max-width: 800px;
            margin: 50px auto;
            padding: 20px;
            background: #f5f5f5;
        }
        .success {
            background: #d4edda;
            border: 1px solid #c3e6cb;
            color: #155724;
            padding: 15px;
            border-radius: 5px;
            margin: 10px 0;
        }
        .info {
            background: #d1ecf1;
            border: 1px solid #bee5eb;
            color: #0c5460;
            padding: 15px;
            border-radius: 5px;
            margin: 10px 0;
        }
        .error {
            background: #f8d7da;
            border: 1px solid #f5c6cb;
            color: #721c24;
            padding: 15px;
            border-radius: 5px;
            margin: 10px 0;
        }
        a {
            color: #007bff;
            text-decoration: none;
        }
        a:hover {
            text-decoration: underline;
        }
    </style>
</head>
<body>
    <h1>🏗️ Tegelwerk Database Setup</h1>
    <p>This script has set up your database with all necessary tables and sample data.</p>
    
    <div class="success">
        <h3>✅ What was created:</h3>
        <ul>
            <li>Database: <strong>tegelwerk_db</strong></li>
            <li>Table: <strong>work_pictures</strong></li>
            <li>Sample data for testing</li>
        </ul>
    </div>
    
    <div class="info">
        <h3>🔐 Admin Access:</h3>
        <p><strong>Username:</strong> admin<br>
        <strong>Password:</strong> tegelwerk2024</p>
        <p><a href="admin/login.php">→ Go to Admin Panel</a></p>
    </div>
    
    <div class="info">
        <h3>🌐 Your Website:</h3>
        <p><a href="index.php">→ View Your Website</a></p>
        <p><a href="work.php">→ View Work Gallery</a></p>
    </div>
    
    <div class="success">
        <h3>🚀 Next Steps:</h3>
        <ol>
            <li>Test your website at <a href="index.php">index.php</a></li>
            <li>Login to admin panel to manage pictures</li>
            <li>Upload real project images</li>
            <li>Customize content as needed</li>
        </ol>
    </div>
    
    <p><em>You can delete this setup file (setup_database.php) after successful setup.</em></p>
</body>
</html>




