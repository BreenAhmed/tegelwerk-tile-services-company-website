# Tegelzetter Bedrijf Hozan - Admin Panel

## Overview
This is a complete content management system for managing work pictures on your tile installation website. The system includes a MySQL database, admin panel, and public gallery display.

## Features
- ✅ **MySQL Database**: Stores picture information (title, description, category, image path)
- ✅ **Admin Panel**: Secure login system with session management
- ✅ **Picture Management**: Add, edit, and delete work pictures
- ✅ **Image Upload**: Support for JPG, PNG, and WebP formats (up to 5MB)
- ✅ **Public Gallery**: Responsive gallery page with category filtering
- ✅ **Responsive Design**: Works on all devices

## Database Structure
The system uses a MySQL database called `tegelwerk_db` with the following table:

```sql
CREATE TABLE work_pictures (
    id INT AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(255) NOT NULL,
    description TEXT,
    image_path VARCHAR(500) NOT NULL,
    category VARCHAR(100),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);
```

## Installation & Setup

### 1. Database Setup
The database and table are automatically created when you first access the system. Make sure XAMPP is running with MySQL enabled.

### 2. File Structure
```
tegelwerk/
├── config/
│   └── database.php          # Database configuration
├── admin/
│   ├── login.php             # Admin login page
│   ├── dashboard.php         # Main admin dashboard
│   ├── add-picture.php       # Add new picture form
│   ├── edit-picture.php      # Edit existing picture
│   └── delete-picture.php    # Delete picture script
├── uploads/                  # Image upload directory
├── gallery.php               # Public gallery page
├── test-db.php              # Database test script
└── [other website files]
```

### 3. Access URLs
- **Admin Panel**: `http://localhost/tegelwerk/admin/login.php`
- **Public Gallery**: `http://localhost/tegelwerk/gallery.php`
- **Database Test**: `http://localhost/tegelwerk/test-db.php`

## Admin Panel Usage

### Login Credentials
- **Username**: `admin`
- **Password**: `tegelwerk2024`

⚠️ **Important**: Change these default credentials in `admin/login.php` for security!

### Adding Pictures
1. Login to admin panel
2. Click "Add Picture" button
3. Fill in:
   - **Title**: Picture title (required)
   - **Description**: Detailed description (required)
   - **Category**: Select from predefined categories
   - **Image**: Upload JPG, PNG, or WebP file (max 5MB)
4. Click "Add Picture"

### Editing Pictures
1. From dashboard, click "Edit" on any picture
2. Modify title, description, or category
3. Optionally upload a new image
4. Click "Update Picture"

### Deleting Pictures
1. From dashboard, click "Delete" on any picture
2. Confirm deletion
3. Picture and image file are permanently removed

## Categories
The system includes these predefined categories:
- Bathroom
- Kitchen
- Living Room
- Commercial
- Outdoor
- Custom

## Security Features
- Session-based authentication
- SQL injection prevention with prepared statements
- File upload validation
- Secure file naming (unique IDs)
- Input sanitization

## File Upload
- **Supported formats**: JPG, PNG, WebP
- **Maximum size**: 5MB
- **Storage**: Images stored in `uploads/` directory
- **Naming**: Unique filenames generated automatically

## Customization

### Adding New Categories
Edit the category options in:
- `admin/add-picture.php` (line ~150)
- `admin/edit-picture.php` (line ~180)

### Changing Admin Credentials
Edit `admin/login.php`:
```php
$admin_username = 'your_new_username';
$admin_password = 'your_new_password';
```

### Styling
All admin pages use the main `styles.css` file plus custom styles. Modify the `<style>` sections in each admin file to customize appearance.

## Troubleshooting

### Database Connection Issues
1. Ensure XAMPP MySQL is running
2. Check database credentials in `config/database.php`
3. Run `test-db.php` to diagnose issues

### Image Upload Issues
1. Check `uploads/` directory permissions (should be 755)
2. Verify file size is under 5MB
3. Ensure file format is JPG, PNG, or WebP

### Admin Login Issues
1. Verify credentials in `admin/login.php`
2. Check session configuration
3. Clear browser cookies if needed

## Maintenance

### Regular Tasks
- Monitor uploads directory size
- Backup database regularly
- Update admin credentials periodically
- Review and clean up unused images

### Backup
```bash
# Database backup
mysqldump -u root tegelwerk_db > backup_$(date +%Y%m%d).sql

# Files backup
tar -czf uploads_backup_$(date +%Y%m%d).tar.gz uploads/
```

## Support
For technical support or customization requests, contact your web developer.

---

**Last Updated**: December 2024
**Version**: 1.0
**Compatibility**: PHP 7.4+, MySQL 5.7+


