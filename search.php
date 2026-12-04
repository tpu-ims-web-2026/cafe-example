<?php
require 'config.php';
$pageTitle = 'Search';

// A search only reads, so the form uses GET: the words appear in the address
// and the result page can be bookmarked or shared.
$q = trim($_GET['q'] ?? '');
$results = [];

if ($q !== '') {
    $stmt = $pdo->prepare('SELECT id, name, price
                           FROM menu_items
                           WHERE name LIKE ? OR description LIKE ?
                           ORDER BY name');
    $like = '%' . $q . '%';            // % = any text before or after
    $stmt->execute([$like, $like]);
    $results = $stmt->fetchAll();
}

include 'includes/header.php';
?>

<section class="info">
  <h1>Search the menu</h1>

  <form method="get" action="search.php">
    <label for="q">Word to search for</label>
    <input id="q" name="q" type="text" value="<?php echo htmlspecialchars($q); ?>">
    <button type="submit">Search</button>
  </form>

  <?php if ($q !== '') { ?>
    <?php if (count($results) === 0) { ?>
      <p>Nothing found for “<?php echo htmlspecialchars($q); ?>”.</p>
    <?php } else { ?>
      <p><?php echo count($results); ?> found for “<?php echo htmlspecialchars($q); ?>”:</p>
      <ul class="results">
        <?php foreach ($results as $row) { ?>
          <li>
            <a href="dish.php?id=<?php echo $row['id']; ?>"><?php echo htmlspecialchars($row['name']); ?></a>
            · ₺<?php echo $row['price']; ?>
          </li>
        <?php } ?>
      </ul>
    <?php } ?>
  <?php } ?>
</section>

<?php include 'includes/footer.php'; ?>
