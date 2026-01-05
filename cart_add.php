<?php
session_start();
header('Content-Type: application/json');

$id = intval($_POST['id'] ?? 0);
if (!$id) {
  echo json_encode(['success' => false, 'message' => 'Invalid id']);
  exit;
}

if (!isset($_SESSION['cart'])) {
  $_SESSION['cart'] = [];
}

if (isset($_SESSION['cart'][$id])) {
  $_SESSION['cart'][$id]++;
} else {
  $_SESSION['cart'][$id] = 1;
}

echo json_encode([
  'success' => true,
  'total' => array_sum($_SESSION['cart'])
]);
