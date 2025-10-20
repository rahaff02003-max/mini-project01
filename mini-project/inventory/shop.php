<?php
session_start();
include 'db.php';
include 'header.php';

// جلب المنتجات المتوفرة فقط (الكمية > 0 وغير منتهية الصلاحية)
$query = "SELECT * FROM products WHERE quantity > 0 AND expiry > CURDATE()";
$products = $conn->query($query);
?>

<div class="container mt-5">
  <h3 class="text-center text-primary mb-4">🛍️ Welcome to Our Online Shop</h3>

  <div class="row">
    <?php if ($products->num_rows > 0): ?>
      <?php while ($row = $products->fetch_assoc()): ?>
        <div class="col-md-3 mb-4">
          <div class="card shadow-sm h-100 border-light" style="background-color: #f9f9ff;">
            <div class="card-body text-center">
              <h5 class="card-title text-dark"><?= htmlspecialchars($row['name']); ?></h5>
              <p class="text-muted mb-1"><?= htmlspecialchars($row['category']); ?></p>
              <p class="fw-bold text-success mb-3">$<?= number_format($row['price'], 2); ?></p>

              <form method="post" action="cart.php">
                <input type="hidden" name="id" value="<?= $row['id']; ?>">
                <input type="hidden" name="name" value="<?= htmlspecialchars($row['name']); ?>">
                <input type="hidden" name="price" value="<?= $row['price']; ?>">
                <button type="submit" name="add_to_cart" class="btn btn-primary w-100">
                  🛒 Add to Cart
                </button>
              </form>
            </div>
          </div>
        </div>
      <?php endwhile; ?>
    <?php else: ?>
      <div class="col-12">
        <div class="alert alert-warning text-center">
          🚫 No products available right now.
        </div>
      </div>
    <?php endif; ?>
  </div>
</div>

<?php include 'footer.php'; ?>
