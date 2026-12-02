<?php
$pageTitle = 'Home';
$cafeName = 'Little Leaf Café';
$opens = '08:00';
$closes = '22:00';

include 'includes/header.php';
?>

<section class="intro">
  <h1>Welcome to <?php echo $cafeName; ?></h1>
  <p>Fresh coffee, tea and home-made treats, every day.</p>
  <p>We are open every day, <?php echo $opens . '–' . $closes; ?>.</p>
  <p><a class="button" href="menu.php">See the menu</a></p>
</section>

<?php include 'includes/footer.php'; ?>
