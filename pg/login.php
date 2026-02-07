<?php
session_start();
include 'db.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $email = $_POST['email'];
    $password = $_POST['password'];

    $stmt = $conn->prepare("SELECT * FROM users WHERE email=?");
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $res = $stmt->get_result();
    $user = $res->fetch_assoc();

    if ($user && password_verify($password, $user['password'])) {
        $_SESSION['user_id'] = $user['id'];
        $_SESSION['role'] = $user['role'];
        header("Location: dashboard.php");
        exit;
    } else {
        $error = "Invalid email or password!";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <title>Login | PG Hostel Management</title>
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <script src="https://cdn.tailwindcss.com"></script>
  <script src="https://unpkg.com/lucide@latest"></script>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700&display=swap" rel="stylesheet">
  <style>
    body {
      font-family: 'Inter', sans-serif;
    }
  </style>
</head>
<body class="bg-gradient-to-br from-blue-100 to-purple-100 flex items-center justify-center min-h-screen">

  <div class="bg-white shadow-2xl rounded-2xl p-10 w-full max-w-md border border-gray-200">
    
    <!-- PG Hostel Logo Section -->
    <div class="flex flex-col items-center mb-6">
      <div class="bg-blue-600 rounded-full p-3 shadow-md mb-3">
        <i data-lucide="building" class="text-white w-8 h-8"></i>
      </div>
      <h1 class="text-3xl font-bold text-gray-800">PG Hostel Login</h1>
      <p class="text-sm text-gray-500 mt-1">Access your hostel management dashboard</p>
    </div>

    <?php if (isset($error)): ?>
      <div class="bg-red-100 text-red-700 text-sm px-4 py-2 rounded mb-4 border border-red-200">
        <?= $error ?>
      </div>
    <?php endif; ?>

    <!-- Login Form -->
    <form method="POST" class="space-y-5">
      <div class="relative">
        <i data-lucide="mail" class="absolute left-3 top-1/2 -translate-y-1/2 text-gray-400 w-5 h-5"></i>
        <input type="email" name="email" placeholder="Email address" required
               class="pl-10 pr-4 py-3 w-full border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent transition" />
      </div>

      <div class="relative">
        <i data-lucide="lock" class="absolute left-3 top-1/2 -translate-y-1/2 text-gray-400 w-5 h-5"></i>
        <input type="password" name="password" placeholder="Password" required
               class="pl-10 pr-4 py-3 w-full border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent transition" />
      </div>

      <button type="submit"
              class="w-full bg-blue-600 text-white py-3 rounded-lg font-semibold hover:bg-blue-700 transition duration-150 shadow">
        LOGIN
      </button>
    </form>

    <!-- Register Link -->
    <div class="text-center mt-5">
      <a href="register.php" class="text-sm text-blue-600 hover:underline">New user? Create an account</a>
    </div>
  </div>

  <script>
    lucide.createIcons();
  </script>
</body>
</html>
