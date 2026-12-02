<<<<<<< HEAD
# Stationary-Store
=======
# Stationary Hub BD

A fresh Laravel 11 stationery e-commerce starter built for PHP 8.2+, MySQL and XAMPP on Windows.

## Included
- Customer registration, login, logout and per-user order history
- Product catalogue, category browsing, search, price filters and sorting
- Session-based shopping cart
- Checkout with cash on delivery, stock validation and database transactions
- Admin dashboard, product creation/deletion and order status management
- Responsive storefront and persistent light/dark theme toggle
- MySQL migrations and sample catalogue seeder

## Requirements
- XAMPP with PHP 8.2+ and MySQL
- Composer 2
- Apache `mod_rewrite` enabled

## Install on XAMPP
1. Extract this folder to `C:\xampp\htdocs\stationary-hub-bd`.
2. Start Apache and MySQL in XAMPP.
3. Open phpMyAdmin at `http://localhost/phpmyadmin` and create a database named `stationary_hub_bd` using `utf8mb4_unicode_ci`.
4. Open Command Prompt in `C:\xampp\htdocs\stationary-hub-bd`.
5. Run:
   ```bat
   composer install
   copy .env.example .env
   ```
6. Edit `.env` and confirm:
   ```env
   APP_NAME="Stationary Hub BD"
   APP_URL=http://localhost/stationary-hub-bd/public
   DB_CONNECTION=mysql
   DB_HOST=127.0.0.1
   DB_PORT=3306
   DB_DATABASE=stationary_hub_bd
   DB_USERNAME=root
   DB_PASSWORD=
   SESSION_DRIVER=file
   CACHE_STORE=file
   ```
   If your MySQL root account has a password, enter it in `DB_PASSWORD`.
7. Run:
   ```bat
   C:\xampp\php\php.exe artisan key:generate
   C:\xampp\php\php.exe artisan migrate --seed
   ```
8. Open `http://localhost/stationary-hub-bd/public`.

## Admin login
- Email: `admin@stationaryhub.local`
- Password: `password`

**Immediately change the seeded admin password before using this on any network or production server.** This is a local-development starter, not a production deployment.

## Cleaner localhost URL (optional)
To use `http://stationary-hub-bd.test` without `/public`, configure an Apache VirtualHost with `DocumentRoot "C:/xampp/htdocs/stationary-hub-bd/public"`, enable `mod_rewrite`, add `AllowOverride All`, and add `127.0.0.1 stationary-hub-bd.test` to the Windows hosts file. Restart Apache. Set `APP_URL=http://stationary-hub-bd.test` in `.env`.

## Notes
- This archive contains the application source, not Laravel's `vendor` dependencies. `composer install` downloads those dependencies.
- Product images are optional. Products without uploaded image URLs display designed placeholder artwork.
- The payment flow currently supports cash on delivery only. No payment gateway, email/SMS service, coupon engine, or image upload workflow is configured.
- The admin interface currently supports adding products by image URL and deleting products. Category creation/editing, customer management and inventory reports are not included yet.
- Use HTTPS, a unique strong admin password, secure environment settings, backups and proper payment integration before any public launch.
>>>>>>> 9e581c9 (Add stationary-hub-bd Laravel project)
