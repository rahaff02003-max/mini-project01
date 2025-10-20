<?php
session_start();
include 'db.php';
include 'header.php';

if (!isset($_SESSION['username'])) {
    header("Location: login.php");
    exit;
}

$totalProducts = $conn->query("SELECT COUNT(*) AS total FROM products")->fetch_assoc()['total'];
$totalExpired = $conn->query("SELECT COUNT(*) AS total FROM products WHERE expiry <= CURDATE()")->fetch_assoc()['total'];
$outOfStock = $conn->query("SELECT COUNT(*) AS total FROM products WHERE quantity = 0")->fetch_assoc()['total'];

$available = $conn->query("SELECT COUNT(*) AS total FROM products WHERE quantity > 0 AND expiry > CURDATE() + INTERVAL 7 DAY")->fetch_assoc()['total'];
$nearExpiry = $conn->query("SELECT COUNT(*) AS total FROM products WHERE quantity > 0 AND expiry <= CURDATE() + INTERVAL 7 DAY AND expiry > CURDATE()")->fetch_assoc()['total'];
$outStock = $conn->query("SELECT COUNT(*) AS total FROM products WHERE quantity = 0")->fetch_assoc()['total'];

$products = $conn->query("SELECT * FROM products LIMIT 5");
?>

<div class="container mt-5">
  <h2 class="text-center text-primary mb-4">📊 Dashboard Overview</h2>

  <div class="row text-center mb-5">
    <div class="col-md-4">
      <div class="card shadow-sm border-success">
        <div class="card-body">
          <h5 class="text-success">Total Products</h5>
          <h3><?= $totalProducts; ?></h3>
        </div>
      </div>
    </div>

    <div class="col-md-4">
      <div class="card shadow-sm border-warning">
        <div class="card-body">
          <h5 class="text-warning">Expired Products</h5>
          <h3><?= $totalExpired; ?></h3>
        </div>
      </div>
    </div>

    <div class="col-md-4">
      <div class="card shadow-sm border-danger">
        <div class="card-body">
          <h5 class="text-danger">Out of Stock</h5>
          <h3><?= $outOfStock; ?></h3>
        </div>
      </div>
    </div>
  </div>

  <h4 class="text-center text-success mt-4 mb-3">📈 Product Status</h4>
  <canvas id="productChart" style="max-width: 500px; height: 400px; margin: 0 auto; display: block;"></canvas>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
const ctx = document.getElementById('productChart');
new Chart(ctx, {
    type: 'pie',
    data: {
        labels: ['Available', 'Near Expiry', 'Out of Stock'],
        datasets: [{
            data: [<?= $available; ?>, <?= $nearExpiry; ?>, <?= $outStock; ?>],
            backgroundColor: [
                'rgba(50, 199, 82, 0.72)',
                'rgba(255, 160, 64, 0.72)',
                'rgba(238, 49, 49, 0.72)'
            ],
            borderColor: [
                'rgba(50, 199, 82, 0.72)',
                'rgba(255, 160, 64, 0.72)',
                'rgba(238, 49, 49, 0.72)'
            ],
            borderWidth: 1
        }]
    },
    options: {
        responsive: true
    }
});
</script>

<?php include 'footer.php'; ?>
