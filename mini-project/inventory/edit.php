<?php
session_start();
if(!isset($_SESSION['username']) || $_SESSION['role'] != 'admin') {
    echo "<div class='alert alert-danger text-center mt-4'>🚫 You are not authorized to view this page.</div>";
    exit;
}

include 'db.php';
include 'header.php';

if(!isset($_GET['id'])) {
    echo "<div class='alert alert-warning'>No product selected.</div>";
    exit;
}

$id = intval($_GET['id']);
$product = $conn->query("SELECT * FROM products WHERE id=$id")->fetch_assoc();

if(!$product) {
    echo "<div class='alert alert-warning'>Product not found.</div>";
    exit;
}

if($_SERVER['REQUEST_METHOD'] == 'POST') {
    $name = $_POST['name'];
    $category = $_POST['category'];
    $quantity = intval($_POST['quantity']);
    $unit = $_POST['unit'];
    $price = floatval($_POST['price']);
    $expiry = $_POST['expiry'];

    $conn->query("UPDATE products SET name='$name', category='$category', quantity=$quantity, unit='$unit', price=$price, expiry='$expiry' WHERE id=$id");
    echo "<div class='alert alert-success'>✅ Product updated successfully!</div>";
    $product = $conn->query("SELECT * FROM products WHERE id=$id")->fetch_assoc(); // تحديث البيانات
}
?>

<div class="container mt-4">
    <h3 class="text-center text-primary mb-4">✏️ Edit Product</h3>
    <form method="post" class="mx-auto" style="max-width: 500px;">
        <div class="mb-3">
            <label class="form-label">Name</label>
            <input type="text" name="name" class="form-control" value="<?= htmlspecialchars($product['name']) ?>" required>
        </div>
        <div class="mb-3">
            <label class="form-label">Category</label>
            <input type="text" name="category" class="form-control" value="<?= htmlspecialchars($product['category']) ?>" required>
        </div>
        <div class="mb-3">
            <label class="form-label">Quantity</label>
            <input type="number" name="quantity" class="form-control" value="<?= $product['quantity'] ?>" required>
        </div>
        <div class="mb-3">
            <label class="form-label">Unit</label>
            <input type="text" name="unit" class="form-control" value="<?= htmlspecialchars($product['unit']) ?>" required>
        </div>
        <div class="mb-3">
            <label class="form-label">Price</label>
            <input type="number" step="0.01" name="price" class="form-control" value="<?= $product['price'] ?>" required>
        </div>
        <div class="mb-3">
            <label class="form-label">Expiry</label>
            <input type="date" name="expiry" class="form-control" value="<?= $product['expiry'] ?>" required>
        </div>
        <button type="submit" class="btn btn-success w-100">💾 Save Changes</button>
    </form>
</div>

<?php include 'footer.php'; ?>
