<?php
require 'config.php';

// Which dish? The id comes from the address: dish.php?id=3
$id = (int) ($_GET['id'] ?? 0);

$stmt = $pdo->prepare('SELECT menu_items.name, menu_items.description, menu_items.price,
                              menu_items.image, categories.name AS category
                       FROM menu_items
                       JOIN categories ON menu_items.category_id = categories.id
                       WHERE menu_items.id = ?');
$stmt->execute([$id]);
$dish = $stmt->fetch();   // one row, or false if there is no such dish

if ($dish === false) {
    http_response_code(404);
    $pageTitle = 'Not found';
} else {
    $pageTitle = $dish['name'];
}

include 'includes/header.php';
?>

<section class="info">
  <?php if ($dish === false) { ?>
    <h1>Dish not found</h1>
    <p>There is no dish with this number. <a href="menu.php">Back to the menu</a></p>
  <?php } else { ?>
    <p class="category"><?php echo htmlspecialchars($dish['category']); ?></p>
    <h1><?php echo htmlspecialchars($dish['name']); ?></h1>
    <img src="images/<?php echo htmlspecialchars($dish['image']); ?>" alt="<?php echo htmlspecialchars($dish['name']); ?>" width="300" height="200">
    <p><?php echo htmlspecialchars($dish['description']); ?></p>
    <p class="price">₺<?php echo $dish['price']; ?></p>
    <p><a href="menu.php">Back to the menu</a></p>
  <?php } ?>
</section>

<?php include 'includes/footer.php'; ?>
