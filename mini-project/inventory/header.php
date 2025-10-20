<?php
if (session_status() === PHP_SESSION_NONE) {
  session_start();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Food Inventory System</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

  <style>
    body {
      background-color: #f8f9fa;
      font-family: "Poppins", sans-serif;
    }

    .navbar {
      background: linear-gradient(90deg, #e3f2fd, #bbdefb);
      box-shadow: 0 3px 6px rgba(0,0,0,0.1);
    }

    .navbar-brand {
      font-weight: bold;
      color: #0d6efd !important;
    }

    .nav-link {
      color: #0d47a1 !important;
      font-weight: 500;
      transition: 0.3s;
    }

    .nav-link:hover {
      color: #1565c0 !important;
      text-decoration: underline;
    }

    .logout-link {
      color: red !important;
      font-weight: 600;
    }

    footer {
      position: fixed;
      bottom: 0;
      width: 100%;
      background-color: #e3f2fd;
      text-align: center;
      padding: 10px;
      color: #0d47a1;
      font-weight: 500;
    }

    .intro-section {
      text-align: center;
      background: linear-gradient(to right, #bbdefb, #e3f2fd);
      padding: 30px;
      border-radius: 12px;
      margin: 20px auto;
      max-width: 800px;
      box-shadow: 0 3px 6px rgba(0,0,0,0.1);
    }

    .intro-section h2 {
      color: #0d47a1;
      font-weight: bold;
    }

    .intro-section p {
      color: #37474f;
      font-size: 1.1rem;
    }
  </style>
</head>
<body>

<nav class="navbar navbar-expand-lg">
  <div class="container">
    <a class="navbar-brand" href="index.php">🥫 Food Inventory</a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
      <span class="navbar-toggler-icon"></span>
    </button>
    
    <div class="collapse navbar-collapse" id="navbarNav">
      <ul class="navbar-nav ms-auto">
        <?php if(isset($_SESSION['username'])): ?>
          <li class="nav-item"><a class="nav-link" href="dashboard.php">📊 Dashboard</a></li>
          <li class="nav-item"><a class="nav-link" href="shop.php">🛒 Shop</a></li>
          <li class="nav-item"><a class="nav-link" href="cart.php">🛍️ Cart</a></li>
          <li class="nav-item"><a class="nav-link" href="products.php">📦 Products</a></li>
          <li class="nav-item"><a class="nav-link logout-link" href="logout.php">🚪 Logout</a></li>
        <?php else: ?>
          <li class="nav-item"><a class="nav-link" href="login.php">🔑 Login</a></li>
          <li class="nav-item"><a class="nav-link" href="register.php">📝 Register</a></li>
        <?php endif; ?>
      </ul>
    </div>
  </div>
</nav>

<?php if(basename($_SERVER['PHP_SELF']) == "index.php"): ?>
  <div class="intro-section mt-4">
    <h2>Welcome to Food Inventory Management 🍽️</h2>
    <p>
      This system helps you track your grocery store’s stock in real time.  
      Admins can manage products easily, while users can shop online  
      and stay updated on available items.  
      Enjoy a smooth, organized shopping and management experience!
    </p>
  </div>
<?php endif; ?>
