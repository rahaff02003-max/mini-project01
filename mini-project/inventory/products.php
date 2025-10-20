<?php
session_start();
include 'db.php';
include 'header.php';

if(!isset($_SESSION['username'])) {
    header("Location: login.php");
    exit;
}

$result = $conn->query("SELECT * FROM products");

$chartData = [];
$chartQuery = $conn->query("SELECT name, quantity FROM products");
while($row = $chartQuery->fetch_assoc()) {
    $chartData[] = $row;
}
?>

<div class="container mt-5">
  <h3 class="text-center text-primary mb-4">📦 Product Inventory</h3>

  <table class="table table-bordered table-striped shadow-sm text-center align-middle">
    <thead class="table-primary">
      <tr>
        <th>ID</th>
        <th>Name</th>
        <th>Category</th>
        <th>Quantity</th>
        <th>Unit</th>
        <th>Price</th>
        <th>Expiry</th>
        <?php if ($_SESSION['role'] == 'admin'): ?>
          <th>Actions</th>
        <?php endif; ?>
      </tr>
    </thead>
    <tbody>
      <?php while($row = $result->fetch_assoc()): ?>
        <tr>
          <td><?= $row['id']; ?></td>
          <td><?= htmlspecialchars($row['name']); ?></td>
          <td><?= htmlspecialchars($row['category']); ?></td>
          <td><?= $row['quantity']; ?></td>
          <td><?= htmlspecialchars($row['unit']); ?></td>
          <td>$<?= number_format($row['price'], 2); ?></td>
          <td><?= htmlspecialchars($row['expiry']); ?></td>

          <?php if ($_SESSION['role'] == 'admin'): ?>
            <td>
              <a href="edit.php?id=<?= $row['id']; ?>" class="btn btn-warning btn-sm">✏️ Edit</a>
              <a href="delete.php?id=<?= $row['id']; ?>" class="btn btn-danger btn-sm" onclick="return confirm('Are you sure?');">🗑️ Delete</a>
            </td>
          <?php endif; ?>
        </tr>
      <?php endwhile; ?>
    </tbody>
  </table>

  <hr>

<?php include 'footer.php'; ?>
