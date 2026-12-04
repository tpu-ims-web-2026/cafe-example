<?php
require 'config.php';
$pageTitle = 'Menu';

// Week 9: the menu was an array in this file.
// Week 10: the same rows come from the database.
// No user input in this query, so query() is enough.
$sql = 'SELECT menu_items.id, menu_items.name, menu_items.description, menu_items.price,
               menu_items.image, categories.name AS category
        FROM menu_items
        JOIN categories ON menu_items.category_id = categories.id
        ORDER BY categories.name, menu_items.price';
$menu = $pdo->query($sql)->fetchAll();

include 'includes/header.php';
?>

<section class="intro">
  <h1>Our menu</h1>
  <p>We have <?php echo count($menu); ?> items today.</p>
</section>

<section class="cards">
  <?php foreach ($menu as $item) { ?>
    <article class="card">
      <img src="images/<?php echo htmlspecialchars($item['image']); ?>" alt="<?php echo htmlspecialchars($item['name']); ?>" width="300" height="200">
      <p class="category"><?php echo htmlspecialchars($item['category']); ?></p>
      <h2><a href="dish.php?id=<?php echo $item['id']; ?>"><?php echo htmlspecialchars($item['name']); ?></a></h2>
      <p><?php echo htmlspecialchars($item['description']); ?></p>
      <p class="price">₺<?php echo $item['price']; ?></p>
      <button class="add" data-price="<?php echo $item['price']; ?>">Add to order</button>
    </article>
  <?php } ?>
</section>

<section class="info">
  <h2>Your order</h2>
  <p id="order-summary">No items yet.</p>
  <ul id="order-list"></ul>
  <button id="clear">Clear order</button>
</section>

<script src="order.js"></script>

<?php include 'includes/footer.php'; ?>
