<?php
$pageTitle = 'Book a table';

// Empty values for the first visit, before the form is sent.
$name = '';
$guests = '';
$errors = [];
$thankYou = '';

// This part runs only when the form is sent with POST.
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name'] ?? '');
    $guests = trim($_POST['guests'] ?? '');

    // Server-side validation: never trust what comes from the browser.
    if ($name === '') {
        $errors[] = 'Please write your name.';
    }
    if ((int) $guests < 1 || (int) $guests > 8) {
        $errors[] = 'Guests must be between 1 and 8.';
    }

    if (count($errors) === 0) {
        $thankYou = 'Thank you, ' . htmlspecialchars($name) . '! Your table for '
                  . (int) $guests . ' is booked.';
        // Next weeks: save the booking in the database here.
        $name = '';
        $guests = '';
    }
}

include 'includes/header.php';
?>

<section class="info">
  <h1>Book a table</h1>

  <?php if ($thankYou !== '') { ?>
    <p class="success"><?php echo $thankYou; ?></p>
  <?php } ?>

  <?php foreach ($errors as $error) { ?>
    <p class="error"><?php echo $error; ?></p>
  <?php } ?>

  <form id="booking-form" method="post" action="booking.php">
    <label for="guest-name">Your name</label>
    <input id="guest-name" name="name" type="text"
           value="<?php echo htmlspecialchars($name); ?>">

    <label for="guests">Number of guests (1–8)</label>
    <input id="guests" name="guests" type="number"
           value="<?php echo htmlspecialchars($guests); ?>">

    <button type="submit">Book</button>
  </form>
  <p id="booking-message"></p>
</section>

<script src="booking.js"></script>

<?php include 'includes/footer.php'; ?>
