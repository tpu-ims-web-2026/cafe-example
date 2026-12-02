<?php
require 'config.php';
$pageTitle = 'Bookings';

// All bookings, newest first.
// Week 12: only the admin may open this page, checked with a session.
$bookings = $pdo->query('SELECT guest_name, guests, created_at
                         FROM bookings
                         ORDER BY created_at DESC')->fetchAll();

include 'includes/header.php';
?>

<section class="info">
  <h1>Bookings</h1>

  <?php if (count($bookings) === 0) { ?>
    <p>No bookings yet.</p>
  <?php } else { ?>
    <table>
      <tr><th>Name</th><th>Guests</th><th>Booked at</th></tr>
      <?php foreach ($bookings as $booking) { ?>
        <tr>
          <td><?php echo htmlspecialchars($booking['guest_name']); ?></td>
          <td><?php echo $booking['guests']; ?></td>
          <td><?php echo $booking['created_at']; ?></td>
        </tr>
      <?php } ?>
    </table>
  <?php } ?>
</section>

<?php include 'includes/footer.php'; ?>
