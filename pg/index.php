<?php
session_start();
if (isset($_SESSION['user_id'])) {
    if ($_SESSION['role'] === 'admin') {
        header("Location: admin/dashboard.php");
    } else {
        header("Location: dashboard.php");
    }
    exit;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>PG Hostel Management System</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://unpkg.com/lucide@latest"></script>
</head>
<body class="bg-gradient-to-r from-indigo-50 to-blue-100 min-h-screen flex items-center justify-center px-6 py-12">

    <div class="bg-white max-w-3xl w-full p-8 rounded-2xl shadow-lg border border-gray-200 text-center">
        <div class="flex items-center justify-center gap-3 mb-4">
            <i data-lucide="building-2" class="w-10 h-10 text-indigo-700"></i>
            <h1 class="text-3xl md:text-4xl font-bold text-indigo-700">PG Hostel Management</h1>
        </div>
        <p class="text-gray-600 mb-8 text-md md:text-lg">Efficiently manage rooms, bookings, payments, and complaints in your PG hostel.</p>

        <div class="flex flex-col md:flex-row justify-center gap-6">
            <a href="admin/login.php" class="flex items-center justify-center gap-2 bg-indigo-600 text-white px-6 py-3 rounded-xl shadow hover:bg-indigo-700 transition text-lg">
                <i data-lucide="shield-check" class="w-6 h-6"></i>
                Admin Login
            </a>
            <a href="login.php" class="flex items-center justify-center gap-2 bg-green-600 text-white px-6 py-3 rounded-xl shadow hover:bg-green-700 transition text-lg">
                <i data-lucide="log-in" class="w-6 h-6"></i>
                User Login
            </a>
        </div>
    </div>

    <script>
        lucide.createIcons();
    </script>
</body>
</html>
