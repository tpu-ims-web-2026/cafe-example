<?php
require 'config.php';
$pageTitle = 'Admin: menu';
// Week 12: only the admin may open this page, checked with a session.

// The categories, for the drop-down list in the form.
$categories = $pdo->query('SELECT id, name FROM categories ORDER BY name')->fetchAll();
$categoryIds = array_column($categories, 'id');

// Empty values for the form.
$name = '';
$description = '';
$price = '';
$image = '';
$categoryId = 0;
$errors = [];

// CREATE: the add form was sent.
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name'] ?? '');
    $description = trim($_POST['description'] ?? '');
    $price = trim($_POST['price'] ?? '');
    $image = trim($_POST['image'] ?? '');
    $categoryId = (int) ($_POST['category_id'] ?? 0);

    if ($name === '') {
        $errors[] = 'Please write a name.';
    }
    if ($description === '') {
        $errors[] = 'Please write a description.';
    }
    if ((int) $price < 1 || (int) $price > 1000) {
        $errors[] = 'The price must be between 1 and 1000.';
    }
    if ($image === '') {
        $errors[] = 'Please write an image file name, for example tea.svg.';
    }
    if (!in_array($categoryId, $categoryIds)) {
        $errors[] = 'Please choose a category.';
    }

    if (count($errors) === 0) {
        $stmt = $pdo->prepare('INSERT INTO menu_items (category_id, name, description, price, image)
                               VALUES (?, ?, ?, ?, ?)');
        $stmt->execute([$categoryId, $name, $description, (int) $price, $image]);

        // Go back to this page with GET, so a reload does not add the dish twice.
        header('Location: admin-menu.php');
        exit;
    }
}

// READ: every dish, for the list.
$dishes = $pdo->query('SELECT menu_items.id, menu_items.name, menu_items.price,
                              categories.name AS category
                       FROM menu_items
                       JOIN categories ON menu_items.category_id = categories.id
                       ORDER BY categories.name, menu_items.name')->fetchAll();

include 'includes/header.php';
?>

<section class="info">
  <h1>Admin: menu</h1>

  <table>
    <tr><th>Dish</th><th>Category</th><th>Price</th><th></th><th></th></tr>
    <?php foreach ($dishes as $dish) { ?>
      <tr>
        <td><?php echo htmlspecialchars($dish['name']); ?></td>
        <td><?php echo htmlspecialchars($dish['category']); ?></td>
        <td>₺<?php echo $dish['price']; ?></td>
        <td><a href="edit-dish.php?id=<?php echo $dish['id']; ?>">Edit</a></td>
        <td>
          <!-- DELETE goes with POST, never with a plain link -->
          <form method="post" action="delete-dish.php" class="inline">
            <input type="hidden" name="id" value="<?php echo $dish['id']; ?>">
            <button type="submit">Delete</button>
          </form>
        </td>
      </tr>
    <?php } ?>
  </table>
</section>

<section class="info">
  <h2>Add a dish</h2>

  <?php foreach ($errors as $error) { ?>
    <p class="error"><?php echo $error; ?></p>
  <?php } ?>

  <form method="post" action="admin-menu.php">
    <label for="category_id">Category</label>
    <select id="category_id" name="category_id">
      <option value="0">Choose…</option>
      <?php foreach ($categories as $category) { ?>
        <option value="<?php echo $category['id']; ?>" <?php if ($category['id'] == $categoryId) { echo 'selected'; } ?>>
          <?php echo htmlspecialchars($category['name']); ?>
        </option>
      <?php } ?>
    </select>

    <label for="name">Name</label>
    <input id="name" name="name" type="text" value="<?php echo htmlspecialchars($name); ?>">

    <label for="description">Description</label>
    <input id="description" name="description" type="text" value="<?php echo htmlspecialchars($description); ?>">

    <label for="price">Price (₺)</label>
    <input id="price" name="price" type="number" value="<?php echo htmlspecialchars($price); ?>">

    <label for="image">Image file in the images folder</label>
    <input id="image" name="image" type="text" value="<?php echo htmlspecialchars($image); ?>">

    <button type="submit">Add</button>
  </form>
</section>

<?php include 'includes/footer.php'; ?>
