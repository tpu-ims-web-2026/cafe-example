<?php
$pageTitle = 'Menu';

// The menu is an array. Each item is an array with three keys.
// Next week this list comes from the database instead.
$menu = [
    ['name' => 'Turkish coffee', 'price' => 60, 'image' => 'coffee.svg',
     'text' => 'Served with a glass of water and a piece of Turkish delight.'],
    ['name' => 'Tea', 'price' => 20, 'image' => 'tea.svg',
     'text' => 'Fresh black tea in a tulip glass.'],
    ['name' => 'Simit', 'price' => 25, 'image' => 'simit.svg',
     'text' => 'Baked this morning, with sesame seeds.'],
    ['name' => 'Strawberry cake', 'price' => 90, 'image' => 'cake.svg',
     'text' => 'Soft sponge cake with cream and fresh strawberries.'],
    ['name' => 'Cheese toast', 'price' => 80, 'image' => 'toast.svg',
     'text' => 'Toasted bread with melted cheese and tomato.'],
    ['name' => 'Lemonade', 'price' => 50, 'image' => 'lemonade.svg',
     'text' => 'Home-made, with fresh lemons and mint.'],
];

include 'includes/header.php';
?>

<section class="intro">
  <h1>Our menu</h1>
  <p>We have <?php echo count($menu); ?> items today.</p>
</section>

<section class="cards">
  <?php foreach ($menu as $item) { ?>
    <article class="card">
      <img src="images/<?php echo $item['image']; ?>" alt="<?php echo $item['name']; ?>" width="300" height="200">
      <h2><?php echo $item['name']; ?></h2>
      <p><?php echo $item['text']; ?></p>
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
