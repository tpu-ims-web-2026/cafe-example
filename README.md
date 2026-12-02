# Little Leaf Café: Week 10 (PHP + MySQL)

The café site from week 9, now with a database: the menu comes from a table and every booking is saved.

## How to run it with XAMPP

1. Copy the `cafe` folder into `C:\xampp\htdocs\` (on a Mac: `/Applications/XAMPP/htdocs/`).
2. Open the XAMPP Control Panel and start **Apache** and **MySQL**.
3. Open `http://localhost/phpmyadmin`, click **New**, create a database called `cafe` (collation `utf8mb4_unicode_ci`).
4. Click the `cafe` database, open **Import**, choose `database.sql` and click **Import**.
5. Open `http://localhost/cafe/` in the browser.

Opening the files by double-click (`file:///...`) does not work: PHP runs only through the server.

## What each file does

| File | What it shows |
| --- | --- |
| `config.php` | The only file that knows where the database is. Creates `$pdo`. |
| `database.sql` | The three tables and the sample rows. |
| `includes/header.php` | The top of every page: `<head>`, logo and menu. Written once. |
| `includes/footer.php` | The bottom of every page. Written once. |
| `index.php` | Variables and `echo`. |
| `menu.php` | Reads the menu from the database with a JOIN; a `foreach` builds the cards. |
| `booking.php` | A form sent with POST, checked on the server, saved with a prepared statement. |
| `bookings.php` | Lists all bookings, newest first. From week 12 only the admin can open it. |
| `contact.php` | The shortest page: header, content, footer. |
| `order.js` | The order list from week 6 (DOM). |
| `booking.js` | Checks the form in the browser before it is sent. |

## Try it yourself

1. In phpMyAdmin, add a seventh row to `menu_items`. Reload the menu: the card appears.
2. Make a booking, then open `http://localhost/cafe/bookings.php`. Your booking is in the list.
3. Add a third category, `Desserts`, and move the strawberry cake into it with an UPDATE.
4. Export the database (Export tab, format SQL) and compare the file with `database.sql`.
