<?php
session_start();
include 'db.php';
include 'header.php';

if (empty($_SESSION['cart'])) {
    echo "<div class='alert alert-warning text-center mt-5'>🛒 Your cart is empty!</div>";
    include 'footer.php';
    exit;
}

foreach ($_SESSION['cart'] as $id => $item) {
    $qty = $item['qty'];
    $conn->query("UPDATE products SET quantity = quantity - $qty WHERE id = $id");
}

$_SESSION['cart'] = [];
?>

<div class="container mt-5 text-center">
  <div class="alert alert-success">
    🎉 Thank you for shopping with us!<br>Visit us again soon 💚
  </div>
  <a href="shop.php" class="btn btn-primary mt-3">Back to Shop</a>
</div>

<?php include 'footer.php'; ?>
