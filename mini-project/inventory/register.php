<?php
session_start();
include 'db.php';
$error = '';
$success = '';

if($_SERVER['REQUEST_METHOD'] == 'POST'){
    $username = trim($_POST['username']);
    $password = trim($_POST['password']);
    $confirm = trim($_POST['confirm']);
    $role = $_POST['role'];

    if($password !== $confirm){
        $error = "❌ Passwords do not match!";
    } else {
        $check = $conn->query("SELECT * FROM users WHERE username='$username'");
        if($check->num_rows > 0){
            $error = "⚠️ Username already exists!";
        } else {
            $conn->query("INSERT INTO users (username, password, role) VALUES ('$username', '$password', '$role')");
            $success = "✅ Registration successful! You can now login.";
        }
    }
}
?>

<?php include 'header.php'; ?>

<div class="d-flex justify-content-center align-items-center" style="min-height:70vh;">
  <div class="card shadow-lg" style="width:400px;">
    <div class="card-body">
      <h3 class="text-center text-success mb-3">🧾 Register</h3>
      <?php if($error): ?><div class="alert alert-danger text-center"><?= $error ?></div><?php endif; ?>
      <?php if($success): ?><div class="alert alert-success text-center"><?= $success ?></div><?php endif; ?>

      <form method="post">
        <div class="mb-3">
          <label class="form-label">Username</label>
          <input type="text" name="username" class="form-control" required>
        </div>
        <div class="mb-3">
          <label class="form-label">Password</label>
          <input type="password" name="password" class="form-control" required>
        </div>
        <div class="mb-3">
          <label class="form-label">Confirm Password</label>
          <input type="password" name="confirm" class="form-control" required>
        </div>
        <div class="mb-3">
          <label class="form-label">Role</label>
          <select name="role" class="form-select" required>
            <option value="user">User</option>
            <option value="admin">Admin</option>
          </select>
        </div>
        <button type="submit" class="btn btn-success w-100">Register</button>
      </form>
      <p class="text-center mt-3 mb-0">
        Already have an account? <a href="login.php">Login here</a>
      </p>
    </div>
  </div>
</div>

<?php include 'footer.php'; ?>
