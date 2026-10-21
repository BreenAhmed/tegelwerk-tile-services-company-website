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

if ($_POST) {
    $title = trim($_POST['title'] ?? '');
    $description = trim($_POST['description'] ?? '');
    $category = trim($_POST['category'] ?? '');
    

    
    // Validate inputs
    if (empty($title) || empty($description)) {
        $error = 'Title and description are required.';
    } elseif (!isset($_FILES['image'])) {
        $error = 'No image file was uploaded.';
    } elseif ($_FILES['image']['error'] !== UPLOAD_ERR_OK) {
        $error_codes = [
            UPLOAD_ERR_INI_SIZE => 'File too large (php.ini limit)',
            UPLOAD_ERR_FORM_SIZE => 'File too large (form limit)',
            UPLOAD_ERR_PARTIAL => 'File partially uploaded',
            UPLOAD_ERR_NO_FILE => 'No file uploaded',
            UPLOAD_ERR_NO_TMP_DIR => 'No temp directory',
            UPLOAD_ERR_CANT_WRITE => 'Cannot write to disk',
            UPLOAD_ERR_EXTENSION => 'Upload stopped by extension'
        ];
        $error = 'Upload error: ' . ($error_codes[$_FILES['image']['error']] ?? 'Unknown error') . ' (Code: ' . $_FILES['image']['error'] . ')';
    } else {
        $file = $_FILES['image'];
        $allowed_types = ['image/jpeg', 'image/jpg', 'image/png', 'image/webp', 'image/pjpeg'];
        

        
        // Check file extension as backup to MIME type
        $extension = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
        $allowed_extensions = ['jpg', 'jpeg', 'png', 'webp'];
        
        if (!in_array($file['type'], $allowed_types) && !in_array($extension, $allowed_extensions)) {
            $error = 'Only JPG, PNG, and WebP images are allowed. Detected type: ' . $file['type'] . ', Extension: ' . $extension;
        } elseif ($file['size'] > 5 * 1024 * 1024) { // 5MB limit
            $error = 'Image size must be less than 5MB. Current size: ' . round($file['size'] / 1024 / 1024, 2) . 'MB';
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

                try {
                    $stmt = $pdo->prepare("INSERT INTO work_pictures (title, description, image_path, category) VALUES (?, ?, ?, ?)");
                    $stmt->execute([$title, $description, 'uploads/' . $filename, $category]);
                    
                    $message = 'Picture added successfully!';
                    $title = $description = $category = ''; // Clear form

                } catch (PDOException $e) {
                    $error = 'Database error: ' . $e->getMessage();

                    // Remove uploaded file if database insert fails
                    unlink($filepath);
                }
            } else {
                $error = 'Failed to upload image. Check server permissions and temp directory.';

            }
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add Picture - Admin Dashboard</title>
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
            transition: border-color 0.3s;
        }
        
        .file-input:hover .file-input-label {
            border-color: #667eea;
            color: #667eea;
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
        
        /* Responsive Admin Form */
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
        }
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
            background: #28a745;
            color: white;
            padding: 0.75rem 2rem;
            border: none;
            border-radius: 5px;
            font-size: 1rem;
            font-weight: 600;
            cursor: pointer;
            transition: background 0.3s;
        }
        .submit-btn:hover {
            background: #218838;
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
                <h1>Add New Work Picture</h1>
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
            
            <form method="POST" enctype="multipart/form-data">
                <!-- Maximum file size: 5MB -->
                <input type="hidden" name="MAX_FILE_SIZE" value="5242880">
                <div class="form-group">
                    <label for="title">Picture Title *</label>
                    <input type="text" id="title" name="title" value="<?php echo htmlspecialchars($title ?? ''); ?>" required>
                </div>
                
                <div class="form-group">
                    <label for="description">Description *</label>
                    <textarea id="description" name="description" required><?php echo htmlspecialchars($description ?? ''); ?></textarea>
                </div>
                
                <div class="form-group">
                    <label for="category">Category</label>
                    <select id="category" name="category">
                        <option value="">Select Category</option>
                        <option value="Bathroom" <?php echo ($category ?? '') === 'Bathroom' ? 'selected' : ''; ?>>Bathroom</option>
                        <option value="Kitchen" <?php echo ($category ?? '') === 'Kitchen' ? 'selected' : ''; ?>>Kitchen</option>
                        <option value="Living Room" <?php echo ($category ?? '') === 'Living Room' ? 'selected' : ''; ?>>Living Room</option>
                        <option value="Commercial" <?php echo ($category ?? '') === 'Commercial' ? 'selected' : ''; ?>>Commercial</option>
                        <option value="Outdoor" <?php echo ($category ?? '') === 'Outdoor' ? 'selected' : ''; ?>>Outdoor</option>
                        <option value="Custom" <?php echo ($category ?? '') === 'Custom' ? 'selected' : ''; ?>>Custom</option>
                    </select>
                </div>
                
                <div class="form-group">
                    <label for="image">Image *</label>
                    <div class="file-input">
                        <input type="file" id="image" name="image" accept="image/*" required onchange="previewImage(this)">
                        <div class="file-input-label">
                            <i class="fas fa-cloud-upload-alt"></i><br>
                            Click to select image or drag and drop<br>
                            <small>JPG, PNG, WebP up to 5MB</small>
                        </div>
                    </div>
                    <img id="preview" class="preview-image" alt="Preview">
                </div>
                
                <button type="submit" class="submit-btn">
                    <i class="fas fa-plus"></i> Add Picture
                </button>
            </form>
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
