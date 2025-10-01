<?php
session_start();
$index = $_POST['index'];
$action = $_POST['action'];

if ($action == "add") {
  $_SESSION['cart'][$index]['qty']++;
} elseif ($action == "sub") {
  $_SESSION['cart'][$index]['qty']--;
  if ($_SESSION['cart'][$index]['qty'] <= 0) {
    unset($_SESSION['cart'][$index]);
    $_SESSION['cart'] = array_values($_SESSION['cart']); // reindex
  }
}
header("Location: cart.php");
?>