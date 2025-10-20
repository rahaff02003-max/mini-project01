<?php
session_start();
if(!isset($_SESSION['username'])) {
    header("Location: login.php");
    exit;
}
if($_SESSION['role'] != 'admin') {
    echo "<div class='alert alert-danger text-center mt-4'>🚫 You are not authorized to view this page.</div>";
    exit;
}

include 'db.php';
include 'header.php';

$total = $conn->query("SELECT COUNT(*) AS total FROM products")->fetch_assoc()['total'];
$expired = $conn->query("SELECT COUNT(*) AS expired FROM products WHERE expiry < CURDATE()")->fetch_assoc()['expired'];
$near = $conn->query("SELECT COUNT(*) AS near FROM products WHERE expiry BETWEEN CURDATE() AND DATE_ADD(CURDATE(), INTERVAL 15 DAY)")->fetch_assoc()['near'];
$out = $conn->query("SELECT COUNT(*) AS out_of_stock FROM products WHERE quantity = 0")->fetch_assoc()['out_of_stock'];
?>

<div class="container mt-5 text-center">
  <h3 class="text-primary mb-4">📈 Product Statistics Chart</h3>
  <div class="card shadow-sm p-4 mx-auto" style="max-width: 700px;">
    <canvas id="productChart" height="250"></canvas>
  </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
const ctx = document.getElementById('productChart');
new Chart(ctx, {
  type: 'bar',
  data: {
    labels: ['Total', 'Expired', 'Near Expiry', 'Out of Stock'],
    datasets: [{
      label: 'Inventory Overview',
      data: [<?= $total ?>, <?= $expired ?>, <?= $near ?>, <?= $out ?>],
      backgroundColor: ['#198754', '#ffc107', '#0dcaf0', '#dc3545']
    }]
  },
  options: {
    responsive: true,
    maintainAspectRatio: false,
    scales: {
    y: { beginAtZero: true }
    }
  }
});
</script>

<?php include 'footer.php'; ?>
