# PHP Single-Vendor E-Commerce

A modular, component-based eCommerce application built with PHP (PDO) and MySQL. It includes a storefront and an admin panel with products management, order management, and reports/analytics.

## Features
- Storefront: product listing, filters, product details, cart, checkout, order confirmation, printable invoice
- Admin: login/logout, dashboard analytics, products CRUD with image upload, orders management, reports (CSV export)
- Secure: prepared statements, CSRF tokens, server/client validation
- UI: Bootstrap 5, responsive, Chart.js for charts

## Requirements
- PHP 8+
- MySQL 5.7+/8+
- Apache (XAMPP recommended)

## Setup
1. Create a MySQL database, e.g., `ecom_db`.
2. Import `database.sql` into your database.
3. Update database credentials in `config.php`.
4. Ensure `uploads/` is writable by the web server.
5. Start Apache and navigate to `/Ecom/`.

Admin login default:
- Username: `admin`
- Password: `admin123`

## Project Structure
- `config.php` – app config
- `inc/`
  - `db.php` – PDO connection
  - `functions.php` – helper functions
  - `csrf.php` – CSRF token utilities
- `components/`
  - `header.php`, `footer.php`, `navbar.php`, `alerts.php`
- `public/assets/`
  - `css/styles.css`
  - `js/app.js`
- Storefront pages: `index.php`, `product_list.php`, `product_detail.php`, `cart.php`, `checkout.php`, `order_confirm.php`, `invoice.php`
- `admin/`
  - `login.php`, `logout.php`, `dashboard.php`, `products.php`, `product_form.php`, `product_delete.php`, `orders.php`, `order_view.php`, `reports.php`, `api/analytics.php`, `export_sales_csv.php`, `export_inventory_csv.php`
- `uploads/` – product images

## Notes
- This app uses Bootstrap & Chart.js via CDN.
- Payment is simulated; no real gateway integration.
- For production, harden security (password policy, HTTPS, stricter input validation, file upload restrictions).
