<?php
session_start();

// Check if logged in
if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
    header('Location: login.php');
    exit();
}

require_once '../config/database.php';

// Handle logout
if (isset($_GET['logout'])) {
    session_destroy();
    header('Location: login.php');
    exit();
}

// Get all work pictures
$stmt = $pdo->query("SELECT * FROM work_pictures ORDER BY created_at DESC");
$pictures = $stmt->fetchAll();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard - Tegelzetter Bedrijf Hozan</title>
    <link rel="stylesheet" href="../styles.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        .admin-dashboard {
            min-height: 100vh;
            background: #f8f9fa;
        }
        .admin-header {
            background: white;
            padding: 1rem 2rem;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        
        .admin-header-left {
            display: flex;
            align-items: center;
        }
        
        .admin-header-center {
            flex: 1;
            text-align: center;
        }
        
        .admin-logo-link {
            text-decoration: none;
            color: var(--primary-teal);
            display: flex;
            align-items: center;
            gap: 0.5rem;
            padding: 0.5rem 1rem;
            border-radius: 5px;
            transition: all 0.3s ease;
        }
        
        .admin-logo-link:hover {
            background: rgba(0, 206, 209, 0.1);
            transform: translateY(-2px);
        }
        
        .admin-logo {
            display: flex;
            align-items: center;
            gap: 0.5rem;
            font-weight: 600;
        }
        
        .admin-logo i {
            font-size: 1.2rem;
        }
        .admin-header h1 {
            margin: 0;
            color: #333;
        }
        .admin-nav {
            display: flex;
            gap: 1rem;
            align-items: center;
        }
        .admin-nav a {
            padding: 0.5rem 1rem;
            background: #667eea;
            color: white;
            text-decoration: none;
            border-radius: 5px;
            transition: background 0.3s;
        }
        .admin-nav a:hover {
            background: #5a6fd8;
        }
        .logout-btn {
            padding: 0.5rem 1rem;
            background: #e74c3c;
            color: white;
            text-decoration: none;
            border-radius: 5px;
            transition: background 0.3s;
        }
        .logout-btn:hover {
            background: #c0392b;
        }
        .admin-content {
            padding: 2rem;
            max-width: 1200px;
            margin: 0 auto;
        }
        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 1rem;
            margin-bottom: 2rem;
        }
        .stat-card {
            background: white;
            padding: 1.5rem;
            border-radius: 10px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
            text-align: center;
        }
        .stat-number {
            font-size: 2rem;
            font-weight: 700;
            color: #667eea;
            margin-bottom: 0.5rem;
        }
        .stat-label {
            color: #666;
            font-size: 0.9rem;
        }
        
        /* Responsive Admin Dashboard */
        @media (max-width: 768px) {
            .admin-header {
                padding: 1rem;
                flex-direction: column;
                gap: 1rem;
                text-align: center;
            }
            
            .admin-header-left,
            .admin-header-center {
                order: 1;
            }
            
            .admin-nav {
                order: 2;
            }
            
            .admin-nav {
                flex-wrap: wrap;
                justify-content: center;
            }
            
            .admin-content {
                padding: 1rem;
            }
            
            .stats-grid {
                grid-template-columns: 1fr;
                gap: 0.75rem;
            }
            
            .stat-card {
                padding: 1rem;
            }
            
            .stat-number {
                font-size: 1.5rem;
            }
        }
        
        @media (max-width: 480px) {
            .admin-header h1 {
                font-size: 1.5rem;
            }
            
            .admin-nav {
                gap: 0.5rem;
            }
            
            .admin-nav a,
            .logout-btn {
                padding: 0.4rem 0.8rem;
                font-size: 0.9rem;
            }
            
            .admin-content {
                padding: 0.75rem;
            }
        }
        
        .pictures-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(300px, 1fr));
            gap: 1.5rem;
        }
        .picture-card {
            background: white;
            border-radius: 10px;
            overflow: hidden;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
            transition: transform 0.3s;
        }
        .picture-card:hover {
            transform: translateY(-5px);
        }
        .picture-image {
            width: 100%;
            height: 200px;
            object-fit: cover;
        }
        .picture-info {
            padding: 1rem;
        }
        .picture-title {
            font-size: 1.1rem;
            font-weight: 600;
            margin-bottom: 0.5rem;
            color: #333;
        }
        .picture-description {
            color: #666;
            margin-bottom: 0.5rem;
        }
        
        .picture-actions {
            display: flex;
            gap: 0.5rem;
        }
        
        .picture-actions a {
            padding: 0.4rem 0.8rem;
            text-decoration: none;
            border-radius: 5px;
            font-size: 0.9rem;
            transition: background 0.3s;
        }
        
        .edit-btn {
            background: #28a745;
            color: white;
        }
        
        .edit-btn:hover {
            background: #218838;
        }
        
        .delete-btn {
            background: #dc3545;
            color: white;
        }
        
        .delete-btn:hover {
            background: #c82333;
        }
        
        /* Responsive Pictures Grid */
        @media (max-width: 768px) {
            .pictures-grid {
                grid-template-columns: repeat(auto-fill, minmax(250px, 1fr));
                gap: 1rem;
            }
            
            .picture-card {
                margin-bottom: 1rem;
            }
            
            .picture-actions {
                flex-direction: column;
                gap: 0.5rem;
            }
            
            .picture-actions a {
                text-align: center;
                padding: 0.5rem;
            }
        }
        
        @media (max-width: 480px) {
            .pictures-grid {
                grid-template-columns: 1fr;
                gap: 0.75rem;
            }
            
            .picture-info {
                padding: 0.75rem;
            }
            
            .picture-title {
                font-size: 1rem;
            }
        }
            margin-bottom: 1rem;
            line-height: 1.5;
        }
        .picture-category {
            display: inline-block;
            background: #e3f2fd;
            color: #1976d2;
            padding: 0.25rem 0.75rem;
            border-radius: 15px;
            font-size: 0.8rem;
            margin-bottom: 1rem;
        }
        .picture-actions {
            display: flex;
            gap: 0.5rem;
        }
        .btn {
            padding: 0.5rem 1rem;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            text-decoration: none;
            font-size: 0.9rem;
            transition: background 0.3s;
        }
        .btn-edit {
            background: #ffc107;
            color: #333;
        }
        .btn-edit:hover {
            background: #e0a800;
        }
        .btn-delete {
            background: #dc3545;
            color: white;
        }
        .btn-delete:hover {
            background: #c82333;
        }
        .empty-state {
            text-align: center;
            padding: 3rem;
            color: #666;
        }
        .empty-state i {
            font-size: 3rem;
            margin-bottom: 1rem;
            color: #ddd;
        }
    </style>
</head>
<body>
    <div class="admin-dashboard">
        <div class="admin-header">
            <div class="admin-header-left">
                <a href="../index.php" class="admin-logo-link">
                    <div class="admin-logo">
                        <i class="fas fa-home"></i>
                        <span>Back to Website</span>
                    </div>
                </a>
            </div>
            <div class="admin-header-center">
                <h1>Admin Dashboard</h1>
            </div>
            <div class="admin-nav">
                <a href="add-picture.php"><i class="fas fa-plus"></i> Add Picture</a>
                <a href="../index.php"><i class="fas fa-home"></i> View Website</a>
                <a href="?logout=1" class="logout-btn"><i class="fas fa-sign-out-alt"></i> Logout</a>
            </div>
        </div>
        
        <div class="admin-content">
            <?php if (isset($_GET['deleted'])): ?>
                <div class="message success">Picture deleted successfully!</div>
            <?php endif; ?>
            
            <?php if (isset($_GET['error'])): ?>
                <div class="message error">An error occurred while deleting the picture.</div>
            <?php endif; ?>
            
            <div class="stats-grid">
                <div class="stat-card">
                    <div class="stat-number"><?php echo count($pictures); ?></div>
                    <div class="stat-label">Total Pictures</div>
                </div>
                <div class="stat-card">
                    <div class="stat-number"><?php echo count(array_unique(array_column($pictures, 'category'))); ?></div>
                    <div class="stat-label">Categories</div>
                </div>
                <div class="stat-card">
                    <div class="stat-number"><?php echo date('Y'); ?></div>
                    <div class="stat-label">Current Year</div>
                </div>
            </div>
            
            <h2>Work Pictures</h2>
            
            <?php if (empty($pictures)): ?>
                <div class="empty-state">
                    <i class="fas fa-images"></i>
                    <h3>No pictures yet</h3>
                    <p>Start by adding your first work picture to showcase your projects.</p>
                    <a href="add-picture.php" class="btn btn-edit">Add First Picture</a>
                </div>
            <?php else: ?>
                <div class="pictures-grid">
                    <?php foreach ($pictures as $picture): ?>
                        <div class="picture-card">
                            <img src="../<?php echo htmlspecialchars($picture['image_path']); ?>" 
                                 alt="<?php echo htmlspecialchars($picture['title']); ?>" 
                                 class="picture-image">
                            <div class="picture-info">
                                <h3 class="picture-title"><?php echo htmlspecialchars($picture['title']); ?></h3>
                                <p class="picture-description"><?php echo htmlspecialchars($picture['description']); ?></p>
                                <?php if ($picture['category']): ?>
                                    <span class="picture-category"><?php echo htmlspecialchars($picture['category']); ?></span>
                                <?php endif; ?>
                                <div class="picture-actions">
                                    <a href="edit-picture.php?id=<?php echo $picture['id']; ?>" class="btn btn-edit">
                                        <i class="fas fa-edit"></i> Edit
                                    </a>
                                    <a href="delete-picture.php?id=<?php echo $picture['id']; ?>" 
                                       class="btn btn-delete"
                                       onclick="return confirm('Are you sure you want to delete this picture?')">
                                        <i class="fas fa-trash"></i> Delete
                                    </a>
                                </div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
        </div>
    </div>
</body>
</html>
