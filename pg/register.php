<?php
session_start();
include 'db.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $name = $_POST['name'];
    $email = $_POST['email'];
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);

    $stmt = $conn->prepare("INSERT INTO users (name, email, password) VALUES (?, ?, ?)");
    $stmt->bind_param("sss", $name, $email, $password);

    if ($stmt->execute()) {
        $_SESSION['user_id'] = $stmt->insert_id;
        $_SESSION['role'] = 'user';
        header("Location: dashboard.php");
        exit;
    } else {
        $error = "Email already exists!";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <title>Register | PG Hostel Management</title>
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
    
    <!-- Logo / Icon Header -->
    <div class="flex flex-col items-center mb-6">
      <div class="bg-blue-600 rounded-full p-3 shadow-md mb-3">
        <i data-lucide="user-plus" class="text-white w-8 h-8"></i>
      </div>
      <h1 class="text-3xl font-bold text-gray-800">Create an Account</h1>
      <p class="text-sm text-gray-500 mt-1">Register to access the hostel dashboard</p>
    </div>

    <!-- Error -->
    <?php if (isset($error)): ?>
      <div class="bg-red-100 text-red-700 text-sm px-4 py-2 rounded mb-4 border border-red-200">
        <?= htmlspecialchars($error) ?>
      </div>
    <?php endif; ?>

    <!-- Register Form -->
    <form method="POST" class="space-y-5">
      <div class="relative">
        <i data-lucide="user" class="absolute left-3 top-1/2 -translate-y-1/2 text-gray-400 w-5 h-5"></i>
        <input type="text" name="name" placeholder="Full Name" required
               class="pl-10 pr-4 py-3 w-full border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent transition" />
      </div>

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
        REGISTER
      </button>
    </form>

    <!-- Back to Login -->
    <div class="text-center mt-5">
      <a href="index.php" class="text-sm text-blue-600 hover:underline">Already have an account? Login</a>
    </div>
  </div>

  <script>
    lucide.createIcons();
  </script>
</body>
</html>
