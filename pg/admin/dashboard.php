<?php
session_start();
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header("Location: index.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Admin Dashboard</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://unpkg.com/lucide@latest"></script>
</head>
<body class="bg-gray-100 min-h-screen p-6">
    <div class="max-w-6xl mx-auto bg-white shadow-md rounded-2xl p-6 border border-gray-200">
        <div class="flex justify-between items-center mb-6">
            <h2 class="text-2xl font-bold text-gray-800 flex items-center gap-2">
                <i data-lucide="settings" class="w-6 h-6 text-indigo-600"></i>
                Admin Dashboard
            </h2>
            <a href="../logout.php" class="text-sm text-red-600 hover:underline">Logout</a>
        </div>

        <div class="grid md:grid-cols-3 gap-6 text-center">
            <a href="manage_rooms.php" class="bg-indigo-100 p-6 rounded-xl hover:bg-indigo-200 transition">
                <i data-lucide="home" class="w-8 h-8 mx-auto mb-2 text-indigo-600"></i>
                <h3 class="text-lg font-semibold text-gray-700">Manage Rooms</h3>
            </a>
            <a href="approve_bookings.php" class="bg-green-100 p-6 rounded-xl hover:bg-green-200 transition">
                <i data-lucide="check-square" class="w-8 h-8 mx-auto mb-2 text-green-600"></i>
                <h3 class="text-lg font-semibold text-gray-700">Approve Bookings</h3>
            </a>
            <a href="payment_status.php" class="bg-yellow-100 p-6 rounded-xl hover:bg-yellow-200 transition">
                <i data-lucide="credit-card" class="w-8 h-8 mx-auto mb-2 text-yellow-600"></i>
                <h3 class="text-lg font-semibold text-gray-700">Payment Status</h3>
            </a>
            <a href="respond_complaints.php" class="bg-red-100 p-6 rounded-xl hover:bg-red-200 transition">
                <i data-lucide="message-circle" class="w-8 h-8 mx-auto mb-2 text-red-600"></i>
                <h3 class="text-lg font-semibold text-gray-700">Respond to Complaints</h3>
            </a>

            <a href="statistics.php" class="bg-yellow-100 p-6 rounded-xl hover:bg-yellow-200 transition">
                <i data-lucide="chart-area" class="w-8 h-8 mx-auto mb-2 text-red-600"></i>
                <h3 class="text-lg font-semibold text-gray-700">Statistics</h3>
            </a>
        </div>
    </div>

    <script>
        lucide.createIcons();
    </script>
</body>
</html>
