<?php
require 'config.php';
$pageTitle = 'Admin: edit a dish';
// Week 12: only the admin may open this page, checked with a session.

$id = (int) ($_GET['id'] ?? 0);
$errors = [];

// READ the dish we are going to change.
$stmt = $pdo->prepare('SELECT name, description, price FROM menu_items WHERE id = ?');
$stmt->execute([$id]);
$dish = $stmt->fetch();

if ($dish === false) {
    http_response_code(404);
    include 'includes/header.php';
    echo '<section class="info"><h1>Dish not found</h1><p><a href="admin-menu.php">Back</a></p></section>';
    include 'includes/footer.php';
    exit;
}

// The form starts with the values from the database.
$name = $dish['name'];
$description = $dish['description'];
$price = $dish['price'];

// UPDATE: the form was sent.
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name'] ?? '');
    $description = trim($_POST['description'] ?? '');
    $price = trim($_POST['price'] ?? '');

    if ($name === '') {
        $errors[] = 'Please write a name.';
    }
    if ($description === '') {
        $errors[] = 'Please write a description.';
    }
    if ((int) $price < 1 || (int) $price > 1000) {
        $errors[] = 'The price must be between 1 and 1000.';
    }

    if (count($errors) === 0) {
        $stmt = $pdo->prepare('UPDATE menu_items SET name = ?, description = ?, price = ? WHERE id = ?');
        $stmt->execute([$name, $description, (int) $price, $id]);

        header('Location: admin-menu.php');
        exit;
    }
}

include 'includes/header.php';
?>

<section class="info">
  <h1>Edit a dish</h1>

  <?php foreach ($errors as $error) { ?>
    <p class="error"><?php echo $error; ?></p>
  <?php } ?>

  <!-- The id stays in the address, so the form is sent back to edit-dish.php?id=… -->
  <form method="post" action="edit-dish.php?id=<?php echo $id; ?>">
    <label for="name">Name</label>
    <input id="name" name="name" type="text" value="<?php echo htmlspecialchars($name); ?>">

    <label for="description">Description</label>
    <input id="description" name="description" type="text" value="<?php echo htmlspecialchars($description); ?>">

    <label for="price">Price (₺)</label>
    <input id="price" name="price" type="number" value="<?php echo htmlspecialchars($price); ?>">

    <button type="submit">Save</button>
  </form>
  <p><a href="admin-menu.php">Cancel</a></p>
</section>

<?php include 'includes/footer.php'; ?>
