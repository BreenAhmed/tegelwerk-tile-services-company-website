<?php
session_start();

// Check if logged in
if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
    header('Location: login.php');
    exit();
}

require_once '../config/database.php';

$message = '';
$error = '';
$picture = null;

// Get picture ID from URL
$id = $_GET['id'] ?? null;
if (!$id) {
    header('Location: dashboard.php');
    exit();
}

// Get picture data
try {
    $stmt = $pdo->prepare("SELECT * FROM work_pictures WHERE id = ?");
    $stmt->execute([$id]);
    $picture = $stmt->fetch();
    
    if (!$picture) {
        header('Location: dashboard.php');
        exit();
    }
} catch (PDOException $e) {
    $error = 'Database error: ' . $e->getMessage();
}

if ($_POST) {
    $title = trim($_POST['title'] ?? '');
    $description = trim($_POST['description'] ?? '');
    $category = trim($_POST['category'] ?? '');
    
    // Validate inputs
    if (empty($title) || empty($description)) {
        $error = 'Title and description are required.';
    } else {
        try {
            $updateFields = ['title', 'description', 'category'];
            $updateValues = [$title, $description, $category];
            
            // Handle image upload if new image is selected
            if (isset($_FILES['image']) && $_FILES['image']['error'] === UPLOAD_ERR_OK) {
                $file = $_FILES['image'];
                $allowed_types = ['image/jpeg', 'image/jpg', 'image/png', 'image/webp'];
                
                if (!in_array($file['type'], $allowed_types)) {
                    $error = 'Only JPG, PNG, and WebP images are allowed.';
                } elseif ($file['size'] > 5 * 1024 * 1024) { // 5MB limit
                    $error = 'Image size must be less than 5MB.';
                } else {
                    // Create uploads directory if it doesn't exist
                    $upload_dir = '../uploads/';
                    if (!is_dir($upload_dir)) {
                        mkdir($upload_dir, 0755, true);
                    }
                    
                    // Generate unique filename
                    $extension = pathinfo($file['name'], PATHINFO_EXTENSION);
                    $filename = uniqid() . '.' . $extension;
                    $filepath = $upload_dir . $filename;
                    
                    if (move_uploaded_file($file['tmp_name'], $filepath)) {
                        // Remove old image
                        $old_image_path = '../' . $picture['image_path'];
                        if (file_exists($old_image_path)) {
                            unlink($old_image_path);
                        }
                        
                        // Update database with new image
                        $stmt = $pdo->prepare("UPDATE work_pictures SET title = ?, description = ?, image_path = ?, category = ? WHERE id = ?");
                        $stmt->execute([$title, $description, 'uploads/' . $filename, $category, $id]);
                        
                        $message = 'Picture updated successfully!';
                        $picture['title'] = $title;
                        $picture['description'] = $description;
                        $picture['category'] = $category;
                        $picture['image_path'] = 'uploads/' . $filename;
                    } else {
                        $error = 'Failed to upload new image.';
                    }
                }
            } else {
                // Update without changing image
                $stmt = $pdo->prepare("UPDATE work_pictures SET title = ?, description = ?, category = ? WHERE id = ?");
                $stmt->execute([$title, $description, $category, $id]);
                
                $message = 'Picture updated successfully!';
                $picture['title'] = $title;
                $picture['description'] = $description;
                $picture['category'] = $category;
            }
        } catch (PDOException $e) {
            $error = 'Database error: ' . $e->getMessage();
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Picture - Admin Dashboard</title>
    <link rel="stylesheet" href="../styles.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        .admin-form {
            min-height: 100vh;
            background: #f8f9fa;
            padding: 2rem;
        }
        .form-container {
            max-width: 800px;
            margin: 0 auto;
            background: white;
            padding: 2rem;
            border-radius: 10px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        }
        .form-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 2rem;
            padding-bottom: 1rem;
            border-bottom: 2px solid #f0f0f0;
        }
        .form-header h1 {
            margin: 0;
            color: #333;
        }
        .back-btn {
            padding: 0.5rem 1rem;
            background: #6c757d;
            color: white;
            text-decoration: none;
            border-radius: 5px;
            transition: background 0.3s;
        }
        .back-btn:hover {
            background: #5a6268;
        }
        .form-group {
            margin-bottom: 1.5rem;
        }
        .form-group label {
            display: block;
            margin-bottom: 0.5rem;
            color: #555;
            font-weight: 500;
        }
        .form-group input,
        .form-group textarea,
        .form-group select {
            width: 100%;
            padding: 0.75rem;
            border: 2px solid #e1e5e9;
            border-radius: 5px;
            font-size: 1rem;
            transition: border-color 0.3s;
            font-family: inherit;
        }
        .form-group input:focus,
        .form-group textarea:focus,
        .form-group select:focus {
            outline: none;
            border-color: #667eea;
        }
        .form-group textarea {
            min-height: 120px;
            resize: vertical;
        }
        
        .current-image {
            margin-bottom: 1rem;
        }
        
        .current-image img {
            max-width: 200px;
            height: auto;
            border-radius: 5px;
            border: 2px solid #e1e5e9;
        }
        
        .submit-btn {
            background: #667eea;
            color: white;
            border: none;
            padding: 0.75rem 2rem;
            border-radius: 5px;
            font-size: 1rem;
            font-weight: 600;
            cursor: pointer;
            transition: background 0.3s;
        }
        
        .submit-btn:hover {
            background: #5a6fd8;
        }
        
        /* Responsive Admin Edit Form */
        @media (max-width: 768px) {
            .admin-form {
                padding: 1rem;
            }
            
            .form-container {
                padding: 1.5rem;
                margin: 0.5rem;
            }
            
            .form-header {
                flex-direction: column;
                gap: 1rem;
                text-align: center;
            }
            
            .form-header h1 {
                font-size: 1.5rem;
            }
            
            .current-image img {
                max-width: 150px;
            }
        }
        
        @media (max-width: 480px) {
            .admin-form {
                padding: 0.5rem;
            }
            
            .form-container {
                padding: 1rem;
                margin: 0.25rem;
            }
            
            .form-group input,
            .form-group textarea,
            .form-group select {
                padding: 0.6rem;
                font-size: 0.9rem;
            }
            
            .submit-btn {
                width: 100%;
                padding: 0.75rem;
            }
            
            .current-image img {
                max-width: 100%;
            }
        }
            min-height: 120px;
            resize: vertical;
        }
        .current-image {
            margin: 1rem 0;
            padding: 1rem;
            background: #f8f9fa;
            border-radius: 5px;
            text-align: center;
        }
        .current-image img {
            max-width: 300px;
            max-height: 200px;
            border-radius: 5px;
            margin-bottom: 1rem;
        }
        .file-input {
            position: relative;
            display: inline-block;
            cursor: pointer;
            width: 100%;
        }
        .file-input input[type=file] {
            position: absolute;
            opacity: 0;
            width: 100%;
            height: 100%;
            cursor: pointer;
        }
        .file-input-label {
            display: block;
            padding: 0.75rem;
            border: 2px dashed #e1e5e9;
            border-radius: 5px;
            text-align: center;
            color: #666;
            transition: all 0.3s;
        }
        .file-input:hover .file-input-label {
            border-color: #667eea;
            background: #f8f9ff;
        }
        .submit-btn {
            background: #ffc107;
            color: #333;
            padding: 0.75rem 2rem;
            border: none;
            border-radius: 5px;
            font-size: 1rem;
            font-weight: 600;
            cursor: pointer;
            transition: background 0.3s;
        }
        .submit-btn:hover {
            background: #e0a800;
        }
        .message {
            padding: 1rem;
            border-radius: 5px;
            margin-bottom: 1rem;
        }
        .message.success {
            background: #d4edda;
            color: #155724;
            border: 1px solid #c3e6cb;
        }
        .message.error {
            background: #f8d7da;
            color: #721c24;
            border: 1px solid #f5c6cb;
        }
        .preview-image {
            max-width: 300px;
            max-height: 200px;
            margin-top: 1rem;
            border-radius: 5px;
            display: none;
        }
        
        /* Admin Back Link Styles */
        .admin-back-link {
            position: absolute;
            top: 20px;
            left: 20px;
            z-index: 1000;
        }
        
        .admin-back-link a {
            display: flex;
            align-items: center;
            gap: 0.5rem;
            padding: 0.75rem 1rem;
            background: rgba(0, 0, 0, 0.8);
            color: white;
            text-decoration: none;
            border-radius: 25px;
            font-weight: 500;
            transition: all 0.3s ease;
            backdrop-filter: blur(10px);
        }
        
        .admin-back-link a:hover {
            background: rgba(0, 0, 0, 0.9);
            transform: translateX(-5px);
        }
        
        .admin-back-link i {
            font-size: 1.1rem;
        }
        
        /* Responsive Admin Back Link */
        @media (max-width: 768px) {
            .admin-back-link {
                top: 15px;
                left: 15px;
            }
            
            .admin-back-link a {
                padding: 0.6rem 0.8rem;
                font-size: 0.9rem;
            }
        }
        
        @media (max-width: 480px) {
            .admin-back-link {
                top: 10px;
                left: 10px;
            }
            
            .admin-back-link a {
                padding: 0.5rem 0.7rem;
                font-size: 0.85rem;
            }
        }
    </style>
</head>
<body>
    <div class="admin-form">
        <div class="form-container">
            <div class="admin-back-link">
                <a href="../index.php">
                    <i class="fas fa-arrow-left"></i>
                    <span>Back to Website</span>
                </a>
            </div>
            <div class="form-header">
                <h1>Edit Work Picture</h1>
                <a href="dashboard.php" class="back-btn">
                    <i class="fas fa-arrow-left"></i> Back to Dashboard
                </a>
            </div>
            
            <?php if ($message): ?>
                <div class="message success"><?php echo htmlspecialchars($message); ?></div>
            <?php endif; ?>
            
            <?php if ($error): ?>
                <div class="message error"><?php echo htmlspecialchars($error); ?></div>
            <?php endif; ?>
            
            <?php if ($picture): ?>
                <form method="POST" enctype="multipart/form-data">
                    <div class="form-group">
                        <label for="title">Picture Title *</label>
                        <input type="text" id="title" name="title" value="<?php echo htmlspecialchars($picture['title']); ?>" required>
                    </div>
                    
                    <div class="form-group">
                        <label for="description">Description *</label>
                        <textarea id="description" name="description" required><?php echo htmlspecialchars($picture['description']); ?></textarea>
                    </div>
                    
                    <div class="form-group">
                        <label for="category">Category</label>
                        <select id="category" name="category">
                            <option value="">Select Category</option>
                            <option value="Bathroom" <?php echo $picture['category'] === 'Bathroom' ? 'selected' : ''; ?>>Bathroom</option>
                            <option value="Kitchen" <?php echo $picture['category'] === 'Kitchen' ? 'selected' : ''; ?>>Kitchen</option>
                            <option value="Living Room" <?php echo $picture['category'] === 'Living Room' ? 'selected' : ''; ?>>Living Room</option>
                            <option value="Commercial" <?php echo $picture['category'] === 'Commercial' ? 'selected' : ''; ?>>Commercial</option>
                            <option value="Outdoor" <?php echo $picture['category'] === 'Outdoor' ? 'selected' : ''; ?>>Outdoor</option>
                            <option value="Custom" <?php echo $picture['category'] === 'Custom' ? 'selected' : ''; ?>>Custom</option>
                        </select>
                    </div>
                    
                    <div class="form-group">
                        <label>Current Image</label>
                        <div class="current-image">
                            <img src="../<?php echo htmlspecialchars($picture['image_path']); ?>" 
                                 alt="<?php echo htmlspecialchars($picture['title']); ?>">
                            <p><small>Current image: <?php echo basename($picture['image_path']); ?></small></p>
                        </div>
                    </div>
                    
                    <div class="form-group">
                        <label for="image">Upload New Image (Optional)</label>
                        <div class="file-input">
                            <input type="file" id="image" name="image" accept="image/*" onchange="previewImage(this)">
                            <div class="file-input-label">
                                <i class="fas fa-cloud-upload-alt"></i><br>
                                Click to select new image or drag and drop<br>
                                <small>JPG, PNG, WebP up to 5MB</small>
                            </div>
                        </div>
                        <img id="preview" class="preview-image" alt="Preview">
                    </div>
                    
                    <button type="submit" class="submit-btn">
                        <i class="fas fa-save"></i> Update Picture
                    </button>
                </form>
            <?php endif; ?>
        </div>
    </div>
    
    <script>
        function previewImage(input) {
            const preview = document.getElementById('preview');
            const file = input.files[0];
            
            if (file) {
                const reader = new FileReader();
                reader.onload = function(e) {
                    preview.src = e.target.result;
                    preview.style.display = 'block';
                }
                reader.readAsDataURL(file);
            } else {
                preview.style.display = 'none';
            }
        }
    </script>
</body>
</html>
