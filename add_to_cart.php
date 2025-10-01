<?php
session_start();
include 'dbcon.php';

$id = $_POST['id'];
$sql = $conn->query("SELECT * FROM cart WHERE id = $id");
$car = $sql->fetch_assoc();

$item = [
  'id' => $car['id'],
  'name' => $car['name'],
  'price' => $car['price'],
  'image' => $car['image'],
  'qty' => 1
];

if (!isset($_SESSION['cart'])) {
  $_SESSION['cart'] = [];
}

$found = false;
foreach ($_SESSION['cart'] as &$c) {
  if ($c['id'] == $item['id']) {
    $c['qty']++;
    $found = true;
    break;
  }
}
if (!$found) {
  $_SESSION['cart'][] = $item;
}

header("Location: product.php");
?>
