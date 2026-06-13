# OrganicMart PHP Setup

## 1. Install a local server
- Download and install **XAMPP** or **WAMP** for Windows.
- Start **Apache** and **MySQL**.

## 2. Move this project into the server root
- For XAMPP: copy the folder to `C:\xampp\htdocs\organic-mart-new`
- For WAMP: copy the folder to `C:\wamp\www\organic-mart-new`

## 3. Create the database
- Open **phpMyAdmin** at `http://localhost/phpmyadmin`
- Create a new database or run the SQL script:
  1. Click `Import`
  2. Upload `setup.sql`
  3. Run it

## 4. Open the site in the browser
- Visit `http://localhost/organic-mart-new/index.php`

## 5. What was created
- `db.php` — connects to MySQL
- `includes/header.php` / `includes/footer.php` — shared page layout
- `products.php` — loads products from `products` table
- `cart.php` — shows the shopping cart from PHP session
- `cart-action.php` — handles add / update / remove actions with AJAX
- `js/app.js` — jQuery cart behavior
- `setup.sql` — creates the database, tables, and sample products

## 6. Next steps
- If you want, I can also add:
  - a login/register flow
  - checkout and orders tables
  - product search and categories filtering
