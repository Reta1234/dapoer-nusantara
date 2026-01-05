<?php
session_start();

header('Content-Type: application/json');

$id = intval($_POST['id'] ?? 0);

if (!$id || !isset($_SESSION['cart'][$id])) {
  echo json_encode(['success' => false, 'message' => 'Item tidak ditemukan']);
  exit;
}

unset($_SESSION['cart'][$id]);

echo json_encode([
  'success' => true,
  'message' => 'Item dihapus'
]);
