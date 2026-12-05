# Online Store (Topic A)
E-commerce platform for managing and selling products online.

## Features
- Product catalog with categories, prices, stock, and product images;
- Category filter and product search;
- A shopping cart (session- or cookie-based) with add / update quantity / remove;
- Checkout that creates an order and its order items, and decrements stock;
- Customer accounts with an order history;
- Admin area: manage products/categories, view orders;
- AJAX: add-to-cart and live cart count (or category filter) without a page reload.

## Technology stack

- PHP
- MySQL
- HTML / CSS / JavaScript
- AJAX
- Composer (for PHP dependencies)
- Bootstrap (for responsive design)

## Step-by-step setup

1. Clone the repository:
   ```bash
   git clone https://github.com/srengty/online-store-w17.git online-store
   ```
2. Navigate to the project directory:
   ```bash
   cd online-store
   ```
3. Install PHP dependencies using Composer:
   ```bash
   composer install
   ```
4. Set up the MySQL database and import the schema.
5. Configure the database connection in the project.
6. Start the PHP development server:
   ```bash
   php artisan serve
   ```
7. Open your browser and go to `http://localhost:8000` to access the application.

## Demo accounts
| Role | Email | Password |
|------|-------|----------|
| Admin | admin@example.com | admin123 |
| Customer | customer@example.com | customer123 |

## How to run the tests

1. Ensure you have set up the development environment as described in the setup section.
2. Run the tests using the following command:
   ```bash
   php artisan test
   ```
