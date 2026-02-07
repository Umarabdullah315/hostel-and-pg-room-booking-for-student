<?php
session_start();
include '../db.php';

if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header("Location: ../index.php");
    exit;
}

// Handle payment status update
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $booking_id = $_POST['booking_id'];
    $action = $_POST['action'];

    if ($action === 'mark_paid') {
        $stmt = $conn->prepare("UPDATE bookings SET payment_status = 'paid' WHERE id = ?");
        $stmt->bind_param("i", $booking_id);
        $stmt->execute();
    }
}

// Fetch all approved bookings with payment status
$payments = $conn->query("
    SELECT b.id, b.booking_date, r.room_number, r.type, b.payment_status, u.name 
    FROM bookings b 
    JOIN rooms r ON b.room_id = r.id 
    JOIN users u ON b.user_id = u.id 
    WHERE b.approval_status = 'approved'
    ORDER BY b.booking_date DESC
");
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Payment Status</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 p-6 min-h-screen">
    <div class="max-w-5xl mx-auto bg-white rounded-xl shadow-lg p-6">
        <div class="flex justify-between items-center mb-6">
            <h2 class="text-2xl font-bold flex items-center gap-2 text-gray-800">
                <!-- Heroicon: Credit Card -->
                <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 text-blue-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 7h16M4 11h16M4 15h16m-8 4h8" />
                </svg>
                Payment Status
            </h2>
            <a href="./dashboard.php" class="text-blue-600 text-sm hover:underline">&larr; Back to Dashboard</a>
        </div>

        <?php if ($payments->num_rows > 0): ?>
            <?php while ($row = $payments->fetch_assoc()): ?>
                <div class="border border-gray-200 rounded-lg p-5 mb-5 bg-gray-50 shadow-sm">
                    <p class="text-gray-700"><strong>User:</strong> <?= htmlspecialchars($row['name']) ?></p>
                    <p class="text-gray-700"><strong>Room:</strong> <?= htmlspecialchars($row['room_number']) ?> (<?= $row['type'] ?>)</p>
                    <p class="text-gray-700"><strong>Booking Date:</strong> <?= $row['booking_date'] ?></p>
                    <p class="flex items-center gap-2 mt-2">
                        <strong>Payment Status:</strong>
                        <?php if ($row['payment_status'] === 'paid'): ?>
                            <span class="text-green-600 font-medium flex items-center gap-1">
                                <!-- Heroicon: Check Circle -->
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-green-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2l4-4m5 5a9 9 0 11-18 0 9 9 0 0118 0z" />
                                </svg>
                                Paid
                            </span>
                        <?php else: ?>
                            <span class="text-yellow-600 font-medium flex items-center gap-1">
                                <!-- Heroicon: Clock -->
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-yellow-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                                </svg>
                                Pending
                            </span>
                        <?php endif; ?>
                    </p>

                    <?php if ($row['payment_status'] === 'pending'): ?>
                        <form method="post" class="mt-4">
                            <input type="hidden" name="booking_id" value="<?= $row['id'] ?>">
                            <button name="action" value="mark_paid"
                                class="flex items-center gap-2 bg-green-600 text-white px-4 py-2 rounded hover:bg-green-700 transition">
                                <!-- Heroicon: Currency Rupee -->
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 5H8m0 0v2m0-2v2m0 0h8m-8 4h8m-8 0v4m0 0h4m-4 0h4m0 0l-4 4" />
                                </svg>
                                Mark as Paid
                            </button>
                        </form>
                    <?php endif; ?>
                </div>
            <?php endwhile; ?>
        <?php else: ?>
            <div class="bg-yellow-100 border-l-4 border-yellow-500 text-yellow-700 p-4 rounded">
                <p class="font-medium">No approved bookings found.</p>
            </div>
        <?php endif; ?>
    </div>
</body>
</html>
