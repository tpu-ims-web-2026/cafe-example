# Little Leaf Café: Week 9 (PHP)

The café site from weeks 4–6, now with PHP.

## How to run it with XAMPP

1. Copy the `cafe` folder into `C:\xampp\htdocs\` (on a Mac: `/Applications/XAMPP/htdocs/`).
2. Open the XAMPP Control Panel and start **Apache**.
3. Open `http://localhost/cafe/` in the browser.

Opening the files by double-click (`file:///...`) does not work: PHP runs only through the server.

## What each file does

| File | What it shows |
| --- | --- |
| `includes/header.php` | The top of every page: `<head>`, logo and menu. Written once. |
| `includes/footer.php` | The bottom of every page. Written once. |
| `index.php` | Variables and `echo`. |
| `menu.php` | An array of menu items and a `foreach` loop that builds the cards. |
| `booking.php` | A form sent with POST, checked on the server, output made safe with `htmlspecialchars()`. |
| `contact.php` | The shortest page: header, content, footer. |
| `order.js` | The order list from week 6 (DOM). |
| `booking.js` | Checks the form in the browser before it is sent. |

## Try it yourself

1. Add a page `hours.php` and a link to it in the menu. You change the menu in one file only.
2. Add a seventh item to the menu array. The card appears without any new HTML.
3. Switch off JavaScript in the browser and send the empty form. The server still refuses it.
