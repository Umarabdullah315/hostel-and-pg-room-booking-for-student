<?php
session_start();
include 'db.php';

if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'user') {
    header("Location: index.php");
    exit;
}

$user_id = $_SESSION['user_id'];

$result = $conn->query("
    SELECT b.booking_date, r.room_number, r.type, r.rent, b.approval_status, b.payment_status
    FROM bookings b
    JOIN rooms r ON b.room_id = r.id
    WHERE b.user_id = $user_id
    ORDER BY b.booking_date DESC
");
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Booking History | PG Hostel</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://unpkg.com/lucide@latest"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Inter', sans-serif; }
    </style>
</head>
<body class="bg-gray-100 min-h-screen flex items-center justify-center p-4">

    <div class="w-full max-w-6xl bg-white rounded-2xl shadow-lg border border-gray-200 p-8 overflow-x-auto">
        <!-- Header -->
        <div class="flex justify-between items-center mb-6">
            <h2 class="text-2xl font-bold text-gray-800 flex items-center gap-2">
                <i data-lucide="history" class="w-6 h-6 text-purple-600"></i>
                Booking History
            </h2>
            <a href="dashboard.php" class="text-sm text-blue-600 hover:underline hover:text-blue-800 transition">
                ← Back to Dashboard
            </a>
        </div>

        <!-- Table -->
        <table class="min-w-full text-sm text-left border border-gray-200 rounded overflow-hidden">
            <thead class="bg-gray-50 text-gray-700 uppercase text-xs font-semibold">
                <tr>
                    <th class="px-4 py-3 border-b">Date</th>
                    <th class="px-4 py-3 border-b">Room No.</th>
                    <th class="px-4 py-3 border-b">Type</th>
                    <th class="px-4 py-3 border-b">Rent (₹)</th>
                    <th class="px-4 py-3 border-b">Status</th>
                    <th class="px-4 py-3 border-b">Payment</th>
                </tr>
            </thead>
            <tbody class="text-gray-700">
                <?php while ($row = $result->fetch_assoc()): ?>
                    <tr class="hover:bg-gray-50 transition">
                        <td class="px-4 py-3 border-b"><?= htmlspecialchars($row['booking_date']) ?></td>
                        <td class="px-4 py-3 border-b"><?= htmlspecialchars($row['room_number']) ?></td>
                        <td class="px-4 py-3 border-b"><?= htmlspecialchars($row['type']) ?></td>
                        <td class="px-4 py-3 border-b">₹<?= htmlspecialchars($row['rent']) ?></td>
                        <td class="px-4 py-3 border-b">
                            <?php
                            $status = $row['approval_status'];
                            if ($status === 'approved') {
                                echo '<span class="inline-flex items-center px-3 py-1 text-xs font-medium bg-green-100 text-green-700 rounded-full">Approved</span>';
                            } elseif ($status === 'pending') {
                                echo '<span class="inline-flex items-center px-3 py-1 text-xs font-medium bg-yellow-100 text-yellow-700 rounded-full">Pending</span>';
                            } elseif ($status === 'rejected') {
                                echo '<div class="text-red-700 text-xs font-medium">
                                        <span class="inline-flex items-center px-3 py-1 bg-red-100 rounded-full">Rejected</span><br>
                                        <span class="text-[11px] text-gray-500">Room not available</span>
                                      </div>';
                            }
                            ?>
                        </td>
                        <td class="px-4 py-3 border-b">
                            <?php
                            $payment = $row['payment_status'];
                            if ($payment === 'paid') {
                                echo '<span class="inline-flex items-center px-3 py-1 text-xs font-medium bg-blue-100 text-blue-700 rounded-full">Paid</span>';
                            } elseif ($payment === 'pending') {
                                echo '<span class="inline-flex items-center px-3 py-1 text-xs font-medium bg-gray-100 text-gray-700 rounded-full">Pending</span>';
                            } else {
                                echo '<span class="inline-flex items-center px-3 py-1 text-xs font-medium bg-red-100 text-red-700 rounded-full">Unpaid</span>';
                            }
                            ?>
                        </td>
                    </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
    </div>

    <script>
        lucide.createIcons();
    </script>
</body>
</html>
