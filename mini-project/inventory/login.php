<?php
session_start();
include 'db.php';
$error = '';

if($_SERVER['REQUEST_METHOD'] == 'POST'){
    $username = trim($_POST['username']);
    $password = trim($_POST['password']);

    $sql = "SELECT * FROM users WHERE username='$username' AND password='$password'";
    $res = $conn->query($sql);

    if($res->num_rows > 0){
        $user = $res->fetch_assoc();
        $_SESSION['username'] = $user['username'];
        $_SESSION['role'] = $user['role'];
        header("Location: dashboard.php");
        exit;
    } else {
        $error = "❌ Invalid username or password";
    }
}
?>

<?php include 'header.php'; ?>

<div class="d-flex justify-content-center align-items-center" style="min-height:70vh;">
  <div class="card shadow-lg" style="width:380px;">
    <div class="card-body">
      <h3 class="text-center text-primary mb-3">🔑 Login</h3>
      <?php if($error): ?>
        <div class="alert alert-danger text-center"><?= $error ?></div>
      <?php endif; ?>
      <form method="post">
        <div class="mb-3">
          <label class="form-label">Username</label>
          <input type="text" name="username" class="form-control" required>
        </div>
        <div class="mb-3">
          <label class="form-label">Password</label>
          <input type="password" name="password" class="form-control" required>
        </div>
        <button type="submit" class="btn btn-primary w-100">Login</button>
      </form>
      <p class="text-center mt-3 mb-0">
        Don’t have an account? <a href="register.php">Register here</a>
      </p>
    </div>
  </div>
</div>

<?php include 'footer.php'; ?>
