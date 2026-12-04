<?php
require 'config.php';
// Week 12: only the admin may open this page, checked with a session.

// DELETE only with POST: a plain link can be opened by accident,
// by the browser loading pages ahead, or by a search engine.
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: admin-menu.php');
    exit;
}

$id = (int) ($_POST['id'] ?? 0);

$stmt = $pdo->prepare('DELETE FROM menu_items WHERE id = ?');
$stmt->execute([$id]);

header('Location: admin-menu.php');
exit;
