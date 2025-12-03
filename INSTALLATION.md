# SoleSprint Installation Guide

## Prerequisites

- **Web Server**: Apache 2.4+ with mod_rewrite enabled
- **PHP**: Version 7.4 or higher
- **MySQL**: Version 5.7+ or MariaDB 10.2+
- **PHP Extensions Required**:
  - PDO
  - pdo_mysql
  - mbstring
  - openssl

## Installation Steps

### 1. Set Up Web Server

#### Using XAMPP (Recommended for Development)

1. Download and install [XAMPP](https://www.apachefriends.org/)
2. Start Apache and MySQL services
3. Navigate to `C:\xampp\htdocs\` (Windows) or `/Applications/XAMPP/htdocs/` (Mac)
4. Create a folder named `solesprint`
5. Copy all project files into this folder

#### Using WAMP

1. Download and install [WAMP](https://www.wampserver.com/)
2. Start WAMP services
3. Navigate to `C:\wamp64\www\`
4. Create a folder named `solesprint`
5. Copy all project files into this folder

#### Using MAMP (Mac)

1. Download and install [MAMP](https://www.mamp.info/)
2. Start MAMP services
3. Navigate to `/Applications/MAMP/htdocs/`
4. Create a folder named `solesprint`
5. Copy all project files into this folder

### 2. Create Database

1. Open phpMyAdmin (usually at `http://localhost/phpmyadmin`)
2. Click "New" to create a new database
3. Name it `solesprint`
4. Set collation to `utf8mb4_general_ci`
5. Click "Create"

### 3. Import Database Schema

1. In phpMyAdmin, select the `solesprint` database
2. Click the "Import" tab
3. Click "Choose File" and select `schema.sql`
4. Click "Go" to import the table structure
5. Repeat the process with `seed.sql` to import sample data

### 4. Configure Database Connection

1. Open `php/db_connect.php` in a text editor
2. Update the database credentials:

```php
define('DB_HOST', 'localhost');
define('DB_NAME', 'solesprint');
define('DB_USER', 'root');
define('DB_PASS', ''); // Default is empty for XAMPP/WAMP
```

**For production environments**, use a secure password and a dedicated database user.

### 5. Configure Admin Password

1. Open `admin/orders.php`
2. Change the admin password:

```php
$adminPassword = 'your_secure_password_here';
```

### 6. Set Up Image Folders

Create the following folder structure in the project root:

```
images/
├── products/
├── banners/
└── brands/
```

Set proper permissions:
- **Linux/Mac**: `chmod 755 images/`
- **Windows**: Usually no changes needed

### 7. Configure Email Settings (Optional)

For order confirmation emails to work:

1. Open `php/functions.php`
2. Update the `sendEmail()` function with your SMTP settings
3. For development, consider using a service like [Mailtrap](https://mailtrap.io/)

**Example using PHP mail() function:**
The default setup uses PHP's `mail()` function, which works on most servers but may require additional configuration.

**For production**, consider using PHPMailer or SwiftMailer with SMTP.

### 8. Test the Installation

1. Open your browser and go to:
   - `http://localhost/solesprint/` (XAMPP/WAMP)
   - Or your configured local URL

2. You should see the SoleSprint homepage
z
3. Test the following:
   - ✓ Browse products
   - ✓ View product details
   - ✓ Add items to cart
   - ✓ Complete checkout process
   - ✓ Access admin panel at `/admin/orders.php`

### 9. Configure Apache (Enable mod_rewrite)

For clean URLs without `.php` extensions:

1. **XAMPP**: Edit `C:\xampp\apache\conf\httpd.conf`
2. **WAMP**: Edit `C:\wamp64\bin\apache\apache2.x.x\conf\httpd.conf`

Find and uncomment (remove the `#`):
```apache
LoadModule rewrite_module modules/mod_rewrite.so
```

Find and change:
```apache
AllowOverride None
```
to:
```apache
AllowOverride All
```

Restart Apache.

## Folder Structure

```
solesprint/
├── admin/
│   └── orders.php          # Admin order management
├── css/
│   └── style.css           # Main stylesheet
├── images/                 # Product and site images
├── includes/
│   ├── header.php          # Site header
│   └── footer.php          # Site footer
├── js/
│   └── main.js             # Main JavaScript
├── php/
│   ├── db_connect.php      # Database connection
│   ├── functions.php       # Helper functions
│   └── cart_actions.php    # Cart API
├── .htaccess               # Apache configuration
├── 404.php                 # 404 error page
├── about.php               # About page
├── brands.php              # Brands listing
├── cart.php                # Shopping cart
├── checkout.php            # Checkout form
├── contact.php             # Contact form
├── faq.php                 # FAQ page
├── index.php               # Homepage
├── men.php                 # Men's products
├── mockup-review.php       # Order review
├── order-confirmation.php  # Order confirmation
├── product.php             # Product details
├── women.php               # Women's products
├── schema.sql              # Database schema
└── seed.sql                # Sample data
```

## Adding Product Images

1. Place product images in `images/products/`
2. Update the `image_url` field in the database:
   - Example: `/images/products/shoe-name.jpg`

3. Recommended image specifications:
   - Format: JPG or PNG
   - Dimensions: 800x800px minimum
   - File size: Under 500KB
   - Background: White or transparent

## Security Checklist

Before deploying to production:

- [ ] Change admin password in `admin/orders.php`
- [ ] Use strong database credentials
- [ ] Enable HTTPS
- [ ] Update `php/db_connect.php` with production database details
- [ ] Set proper file permissions (644 for files, 755 for directories)
- [ ] Remove or protect `schema.sql` and `seed.sql`
- [ ] Configure proper email settings
- [ ] Test all forms for validation
- [ ] Enable error logging instead of displaying errors

## Troubleshooting

### Database Connection Errors
- Verify MySQL service is running
- Check database credentials in `php/db_connect.php`
- Ensure database exists and is imported correctly

### 404 Errors
- Check that `.htaccess` is in the root directory
- Verify `mod_rewrite` is enabled in Apache
- Ensure `AllowOverride All` is set in Apache config

### Cart Not Working
- Check that PHP sessions are enabled
- Verify write permissions on session directory
- Clear browser cookies and try again

### Images Not Displaying
- Check image paths in database match actual file locations
- Verify `images/` folder has proper permissions
- Use absolute paths starting with `/`

## Support

For issues or questions:
- Email: support@solesprint.com
- Review code comments for inline documentation
- Check PHP error logs for detailed error messages

## Production Deployment

When ready for production:

1. Export your database with real product data
2. Upload all files via FTP/SFTP
3. Import database on production server
4. Update `php/db_connect.php` with production credentials
5. Configure SSL certificate
6. Set up automated backups
7. Configure email properly
8. Test all functionality thoroughly

---

**SoleSprint** - High-End Running Shoes E-commerce Platform
Version 1.0 | Built with PHP, MySQL, JavaScript, CSS
