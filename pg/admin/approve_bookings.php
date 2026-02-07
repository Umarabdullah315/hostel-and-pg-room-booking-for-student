<?php
session_start();
include '../db.php';

if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header("Location: ../index.php");
    exit;
}

// Handle approval or rejection
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $booking_id = $_POST['booking_id'];
    $action = $_POST['action'];

    if ($action === 'approve') {
        $stmt = $conn->prepare("UPDATE bookings SET approval_status = 'approved' WHERE id = ?");
        $stmt->bind_param("i", $booking_id);
        $stmt->execute();

        $result = $conn->query("SELECT room_id FROM bookings WHERE id = $booking_id");
        $room_id = $result->fetch_assoc()['room_id'];
        $conn->query("UPDATE rooms SET status = 'booked' WHERE id = $room_id");

    } elseif ($action === 'reject') {
        $stmt = $conn->prepare("UPDATE bookings SET approval_status = 'rejected' WHERE id = ?");
        $stmt->bind_param("i", $booking_id);
        $stmt->execute();
    }
}

// Fetch pending bookings
$bookings = $conn->query("
    SELECT b.id, b.booking_date, r.room_number, r.type, u.name 
    FROM bookings b 
    JOIN rooms r ON b.room_id = r.id 
    JOIN users u ON b.user_id = u.id 
    WHERE b.approval_status = 'pending'
    ORDER BY b.booking_date DESC
");
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Booking Approvals</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 min-h-screen p-6">
    <div class="max-w-5xl mx-auto bg-white rounded-xl shadow-lg p-6">
        <div class="flex items-center justify-between mb-6">
            <h2 class="text-2xl font-bold text-gray-800 flex items-center gap-2">
                <!-- Heroicon: Clipboard Check -->
                <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 text-blue-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2l4-4m-5-9h6a2 2 0 0 1 2 2v16a2 2 0 0 1-2 2h-6a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2z" />
                </svg>
                Pending Booking Approvals
            </h2>
            <a href="./dashboard.php" class="text-blue-600 text-sm hover:underline">
                &larr; Back to Dashboard
            </a>
        </div>

        <?php if ($bookings->num_rows > 0): ?>
            <?php while ($row = $bookings->fetch_assoc()): ?>
                <div class="border border-gray-200 rounded-lg p-5 mb-5 bg-gray-50 shadow-sm">
                    <p class="text-gray-700"><strong>User:</strong> <?= htmlspecialchars($row['name']) ?></p>
                    <p class="text-gray-700"><strong>Room:</strong> <?= htmlspecialchars($row['room_number']) ?> (<?= $row['type'] ?>)</p>
                    <p class="text-gray-700"><strong>Booking Date:</strong> <?= $row['booking_date'] ?></p>

                    <form method="post" class="mt-4 flex gap-3">
                        <input type="hidden" name="booking_id" value="<?= $row['id'] ?>">

                        <!-- Approve Button -->
                        <button name="action" value="approve" class="flex items-center gap-2 bg-green-600 text-white px-4 py-2 rounded hover:bg-green-700 transition">
                            <!-- Heroicon: Check -->
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                            </svg>
                            Approve
                        </button>

                        <!-- Reject Button -->
                        <button name="action" value="reject" class="flex items-center gap-2 bg-red-600 text-white px-4 py-2 rounded hover:bg-red-700 transition">
                            <!-- Heroicon: X Circle -->
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                            </svg>
                            Reject
                        </button>
                    </form>
                </div>
            <?php endwhile; ?>
        <?php else: ?>
            <div class="bg-yellow-100 border-l-4 border-yellow-500 text-yellow-700 p-4 rounded">
                <p class="font-medium">No pending bookings to review.</p>
            </div>
        <?php endif; ?>
    </div>
</body>
</html>
