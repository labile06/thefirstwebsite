<?php
session_start();
$cart = $_SESSION['cart'] ?? [];
$total = 0;
?>

<!DOCTYPE html>
<html>
<head>
  <title>Your Cart</title>
  <style>

  </style>
<body>
  <h1>Your Cart</h1>
  <a href="product.php">← Continue Shopping</a>

  <div class="cart-items">
    <?php foreach ($cart as $index => $item): 
      $subtotal = $item['price'] * $item['qty'];
      $total += $subtotal;
    ?>
    <div class="cart-item">
      <img src="<?php echo $item['image']; ?>" width="60">
      <div>
        <p><?php echo $item['name']; ?></p>
        <p>$<?php echo $item['price']; ?> x <?php echo $item['qty']; ?> = $<?php echo $subtotal; ?></p>
        <form action="update_cart.php" method="post" style="display:inline;">
          <input type="hidden" name="index" value="<?php echo $index; ?>">
          <button name="action" value="add">+</button>
          <button name="action" value="sub">−</button>
        </form>
        <form action="remove_from_cart.php" method="post" style="display:inline;">
          <input type="hidden" name="index" value="<?php echo $index; ?>">
          <button>🗑</button>
        </form>
      </div>
    </div>
    <?php endforeach; ?>
  </div>

  <h3>Total: $<?php echo number_format($total, 2); ?></h3>
  <button onclick="alert('Order Placed!')">Order Now</button>
</body>
</html>

