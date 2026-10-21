<?php
// Debug script for login system
echo "<h2>🔍 Login System Debug</h2>";

// Test 1: Database connection
echo "<h3>1. Testing Database Connection</h3>";
try {
    require_once 'config/database.php';
    echo "✅ Database connection successful<br>";
} catch (Exception $e) {
    echo "❌ Database connection failed: " . $e->getMessage() . "<br>";
    exit;
}

// Test 2: Check if users table exists
echo "<h3>2. Testing Users Table</h3>";
try {
    $stmt = $pdo->query("SHOW TABLES LIKE 'users'");
    if ($stmt->rowCount() > 0) {
        echo "✅ Users table exists<br>";
    } else {
        echo "❌ Users table does not exist<br>";
        exit;
    }
} catch (Exception $e) {
    echo "❌ Error checking users table: " . $e->getMessage() . "<br>";
    exit;
}

// Test 3: Check users table structure
echo "<h3>3. Testing Users Table Structure</h3>";
try {
    $stmt = $pdo->query("DESCRIBE users");
    $columns = $stmt->fetchAll(PDO::FETCH_COLUMN);
    echo "✅ Users table columns: " . implode(', ', $columns) . "<br>";
} catch (Exception $e) {
    echo "❌ Error describing users table: " . $e->getMessage() . "<br>";
    exit;
}

// Test 4: Check if admin user exists
echo "<h3>4. Testing Admin User</h3>";
try {
    $stmt = $pdo->prepare("SELECT * FROM users WHERE username = ? AND role = 'admin'");
    $stmt->execute(['admin']);
    $user = $stmt->fetch();
    
    if ($user) {
        echo "✅ Admin user found<br>";
        echo "   - ID: " . $user['id'] . "<br>";
        echo "   - Username: " . $user['username'] . "<br>";
        echo "   - Role: " . $user['role'] . "<br>";
        echo "   - Password hash length: " . strlen($user['password']) . "<br>";
    } else {
        echo "❌ Admin user not found<br>";
        exit;
    }
} catch (Exception $e) {
    echo "❌ Error finding admin user: " . $e->getMessage() . "<br>";
    exit;
}

// Test 5: Test password verification
echo "<h3>5. Testing Password Verification</h3>";
$test_password = 'password';
if (password_verify($test_password, $user['password'])) {
    echo "✅ Password verification successful for 'password'<br>";
} else {
    echo "❌ Password verification failed for 'password'<br>";
    
    // Try to create a new password hash
    echo "🔄 Creating new password hash...<br>";
    $new_hash = password_hash($test_password, PASSWORD_DEFAULT);
    echo "   New hash: " . $new_hash . "<br>";
    
    // Update the database
    try {
        $stmt = $pdo->prepare("UPDATE users SET password = ? WHERE username = 'admin'");
        $stmt->execute([$new_hash]);
        echo "✅ Password updated in database<br>";
    } catch (Exception $e) {
        echo "❌ Failed to update password: " . $e->getMessage() . "<br>";
    }
}

// Test 6: Test the actual login query
echo "<h3>6. Testing Login Query</h3>";
try {
    $username = 'admin';
    $password = 'password';
    
    $stmt = $pdo->prepare("SELECT * FROM users WHERE username = ? AND role = 'admin'");
    $stmt->execute([$username]);
    $user = $stmt->fetch();
    
    if ($user && password_verify($password, $user['password'])) {
        echo "✅ Login query successful!<br>";
        echo "   User can login with: admin / password<br>";
    } else {
        echo "❌ Login query failed<br>";
    }
} catch (Exception $e) {
    echo "❌ Error in login query: " . $e->getMessage() . "<br>";
}

echo "<hr>";
echo "<h3>🎯 Summary</h3>";
echo "If all tests passed, your login system should work.<br>";
echo "Try logging in with: <strong>admin</strong> / <strong>password</strong><br>";
echo "<a href='admin/login.php'>→ Go to Login Page</a>";
?>




