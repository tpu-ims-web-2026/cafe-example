# Little Leaf Café: Week 11 (CRUD and search)

The café site from week 10, now with an admin page to add, edit and delete dishes, a page for each dish and a search.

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
| `dish.php` | One dish, chosen by the address: `dish.php?id=3`. Unknown id: “Dish not found”. |
| `search.php` | A search form (GET) and a prepared `LIKE` query. |
| `admin-menu.php` | The list of dishes with Edit and Delete, and the form to add a dish. |
| `edit-dish.php` | Changes one dish: `edit-dish.php?id=3`. |
| `delete-dish.php` | Deletes one dish; accepts only POST. |
| `bookings.php` | Lists all bookings, newest first. From week 12 only the admin can open it. |
| `contact.php` | The shortest page: header, content, footer. |
| `order.js` | The order list from week 6 (DOM). |
| `booking.js` | Checks the form in the browser before it is sent. |

## Try it yourself

1. Open `http://localhost/cafe/admin-menu.php`, add a dish, edit its price, delete it.
2. Search for `tea`, then for `cake`. Search for something that does not exist.
3. Open `dish.php?id=999`: the page says the dish was not found.
4. The admin pages are open to everyone this week. In week 12 a login protects them.
