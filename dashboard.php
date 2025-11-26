<?php
session_start();
include 'db_connection.php';

// Check login status (optional)
if (!isset($_SESSION['logged_in'])) {
    $_SESSION['logged_in'] = true; // temporary login for testing
}

// Handle account creation
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['create_account'])) {
    $username = $_POST['username'];
    $email = $_POST['email'];
    $phone = $_POST['phone'];
    $password = md5($_POST['password']);

    $sql = "INSERT INTO users (username, email, phone, password) VALUES (?, ?, ?, ?)";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("ssss", $username, $email, $phone, $password);
    $stmt->execute();
    $stmt->close();

    echo "<script>alert('New account created successfully!');</script>";
}

// Fetch all users
$users = $conn->query("SELECT * FROM users ORDER BY created_at DESC");
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>E-Commerce Inventory Dashboard</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <style>
    body {
      background-color: #f3f4f6;
      font-family: 'Poppins', sans-serif;
    }
    nav {
      background: linear-gradient(135deg, #6c63ff, #3b82f6);
    }
    nav .nav-link {
      color: white !important;
      font-weight: 500;
    }
    nav .nav-link:hover {
      color: #ffe082 !important;
    }
    .container-section {
      padding: 50px 20px;
    }
    .card {
      border-radius: 10px;
      box-shadow: 0 3px 10px rgba(0,0,0,0.1);
    }
    footer {
      text-align: center;
      background-color: #6c63ff;
      color: white;
      padding: 15px;
      margin-top: 40px;
    }
  </style>
</head>
<body>

<!-- Navbar -->
<nav class="navbar navbar-expand-lg navbar-dark">
  <div class="container">
    <a class="navbar-brand fw-bold" href="#">Inventory Dashboard</a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
      <span class="navbar-toggler-icon"></span>
    </button>
    <div class="collapse navbar-collapse" id="navbarNav">
      <ul class="navbar-nav ms-auto">
        <li class="nav-item"><a class="nav-link" href="#home">Home</a></li>
        <li class="nav-item"><a class="nav-link" href="#account">Account</a></li>
        <li class="nav-item"><a class="nav-link" href="#users">Users List</a></li>
        <li class="nav-item"><a class="nav-link" href="#contact">Contact Now</a></li>
        <li class="nav-item"><a class="nav-link" href="login.php">Logout</a></li>
      </ul>
    </div>
  </div>
</nav>

<!-- Home Section -->
<section id="home" class="container-section text-center">
  <div class="container">
    <h2 class="fw-bold text-primary">Welcome to the Inventory Dashboard 🎉</h2>
    <p class="mt-3 text-muted">Manage your e-commerce users, create new accounts, and connect with us easily.</p>
  </div>
</section>

<!-- Account Creation -->
<section id="account" class="container-section bg-white">
  <div class="container">
    <h3 class="text-center mb-4 text-success">Create New Account</h3>
    <div class="card p-4 mx-auto" style="max-width: 600px;">
      <form method="POST">
        <div class="mb-3">
          <label class="form-label">Username</label>
          <input type="text" name="username" class="form-control" placeholder="Enter username" required>
        </div>
        <div class="mb-3">
          <label class="form-label">Email</label>
          <input type="email" name="email" class="form-control" placeholder="Enter email" required>
        </div>
        <div class="mb-3">
          <label class="form-label">Phone</label>
          <input type="text" name="phone" class="form-control" placeholder="Enter phone number" required>
        </div>
        <div class="mb-3">
          <label class="form-label">Password</label>
          <input type="password" name="password" class="form-control" placeholder="Enter password" required>
        </div>
        <button type="submit" name="create_account" class="btn btn-primary w-100">Create Account</button>
      </form>
    </div>
  </div>
</section>

<!-- Users List -->
<section id="users" class="container-section">
  <div class="container">
    <h3 class="text-center mb-4 text-info">Registered Users</h3>
    <div class="table-responsive">
      <table class="table table-bordered table-hover align-middle text-center bg-white">
        <thead class="table-primary">
          <tr>
            <th>ID</th>
            <th>Username</th>
            <th>Email</th>
            <th>Phone</th>
            <th>Created At</th>
          </tr>
        </thead>
        <tbody>
          <?php while ($row = $users->fetch_assoc()): ?>
          <tr>
            <td><?= $row['id'] ?></td>
            <td><?= htmlspecialchars($row['username']) ?></td>
            <td><?= htmlspecialchars($row['email']) ?></td>
            <td><?= htmlspecialchars($row['phone']) ?></td>
            <td><?= htmlspecialchars($row['created_at']) ?></td>
          </tr>
          <?php endwhile; ?>
        </tbody>
      </table>
    </div>
  </div>
</section>

<!-- Contact Now -->
<section id="contact" class="container-section bg-white">
  <div class="container">
    <h3 class="text-center mb-4 text-warning">Contact Now</h3>
    <div class="card p-4 mx-auto" style="max-width: 600px;">
      <form>
        <div class="mb-3">
          <label class="form-label">Your Name</label>
          <input type="text" class="form-control" placeholder="Enter your name">
        </div>
        <div class="mb-3">
          <label class="form-label">Email</label>
          <input type="email" class="form-control" placeholder="Enter your email">
        </div>
        <div class="mb-3">
          <label class="form-label">Message</label>
          <textarea class="form-control" rows="4" placeholder="Write your message"></textarea>
        </div>
        <button type="submit" class="btn btn-warning w-100 text-white">Send Message</button>
      </form>
    </div>
  </div>
</section>

<footer>
  <p>© 2025 E-Commerce Inventory Dashboard | All Rights Reserved</p>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>