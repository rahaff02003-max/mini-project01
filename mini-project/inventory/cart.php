<?php
session_start();
include 'db.php';
include 'header.php';

if (!isset($_SESSION['cart'])) {
    $_SESSION['cart'] = [];
}

if (isset($_POST['add_to_cart'])) {
    $id = $_POST['id'];
    $name = $_POST['name'];
    $price = $_POST['price'];
    
    if (!isset($_SESSION['cart'][$id])) {
        $_SESSION['cart'][$id] = ['name' => $name, 'price' => $price, 'qty' => 1];
    } else {
        $_SESSION['cart'][$id]['qty']++;
    }
}


if (isset($_POST['update_cart'])) {
    foreach ($_POST['qty'] as $id => $qty) {
        if ($qty <= 0) {
            unset($_SESSION['cart'][$id]);
        } else {
            $_SESSION['cart'][$id]['qty'] = $qty;
        }
    }
}


if (isset($_POST['remove_item'])) {
    $id = $_POST['remove_item'];
    unset($_SESSION['cart'][$id]);
}

$cart = $_SESSION['cart'];
?>

<div class="container mt-5">
  <h3 class="text-center text-primary mb-4">🛒 Your Shopping Cart</h3>
  
  <?php if (empty($cart)): ?>
    <div class="alert alert-warning text-center">Your cart is empty.</div>
  <?php else: ?>
  <form method="post">
    <table class="table table-bordered text-center align-middle">
      <thead class="table-primary">
        <tr>
          <th>Product</th>
          <th>Price</th>
          <th>Quantity</th>
          <th>Total</th>
          <th>Action</th>
        </tr>
      </thead>
      <tbody>
        <?php $total = 0; foreach ($cart as $id => $item): 
          $total += $item['price'] * $item['qty']; ?>
          <tr>
            <td><?= htmlspecialchars($item['name']); ?></td>
            <td>$<?= number_format($item['price'], 2); ?></td>
            <td><input type="number" name="qty[<?= $id ?>]" value="<?= $item['qty']; ?>" class="form-control text-center" min="1" style="width: 80px; margin:auto;"></td>
            <td>$<?= number_format($item['price'] * $item['qty'], 2); ?></td>
            <td>
              <button name="remove_item" value="<?= $id ?>" class="btn btn-danger btn-sm">🗑 Remove</button>
            </td>
          </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
    <div class="text-end fw-bold mb-3">Total: $<?= number_format($total, 2); ?></div>
    <div class="d-flex justify-content-between">
      <button type="submit" name="update_cart" class="btn btn-success">🔄 Update Cart</button>
      <a href="checkout.php" class="btn btn-primary">💳 Finish Shopping</a>
    </div>
  </form>
  <?php endif; ?>
</div>

<?php include 'footer.php'; ?>
