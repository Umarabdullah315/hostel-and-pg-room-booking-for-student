<?php
session_start();
include 'db.php';

if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'user') {
    header("Location: index.php");
    exit;
}

$user_id = $_SESSION['user_id'];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $room_id = $_POST['room_id'];

    $stmt = $conn->prepare("INSERT INTO bookings (user_id, room_id, approval_status) VALUES (?, ?, 'pending')");
    $stmt->bind_param("ii", $user_id, $room_id);
    $stmt->execute();

    $conn->query("UPDATE rooms SET status='booked' WHERE id=$room_id");

    $message = "Room booked successfully!";
}

$rooms = $conn->query("SELECT * FROM rooms WHERE status='available'");
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Book Room | PG Hostel</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://unpkg.com/lucide@latest"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Inter', sans-serif; }
    </style>
</head>
<body class="bg-gray-100 min-h-screen flex items-center justify-center px-4 py-8">

    <div class="w-full max-w-xl bg-white rounded-2xl shadow-lg border border-gray-200 p-8">
        <!-- Header -->
        <div class="flex justify-between items-center mb-6">
            <h2 class="text-2xl font-bold text-gray-800 flex items-center gap-2">
                <i data-lucide="calendar-plus" class="w-6 h-6 text-blue-600"></i>
                Book a Room
            </h2>
            <a href="dashboard.php" class="text-sm text-blue-600 hover:underline hover:text-blue-800 transition">
                ← Back to Dashboard
            </a>
        </div>

        <!-- Success message -->
        <?php if (isset($message)): ?>
            <div class="flex items-start gap-3 bg-green-50 border border-green-200 text-green-700 px-4 py-3 rounded-lg mb-5 text-sm shadow-sm">
                <i data-lucide="check-circle" class="w-5 h-5 mt-0.5 text-green-600"></i>
                <span><?= $message ?></span>
            </div>
        <?php endif; ?>

        <!-- Room Booking Form -->
        <?php if ($rooms->num_rows > 0): ?>
            <form method="post" class="space-y-6">
                <div>
                    <label for="room_id" class="block text-sm font-semibold text-gray-700 mb-2">Select Room</label>
                    <select name="room_id" id="room_id" required
                            class="w-full border border-gray-300 rounded-lg px-4 py-2.5 bg-white text-sm shadow-sm focus:outline-none focus:ring-2 focus:ring-blue-500">
                        <option value="" disabled selected>-- Choose a room --</option>
                        <?php while ($row = $rooms->fetch_assoc()): ?>
                            <option value="<?= $row['id'] ?>">
                                Room <?= $row['room_number'] ?> (<?= $row['type'] ?>) – ₹<?= $row['rent'] ?>/month
                            </option>
                        <?php endwhile; ?>
                    </select>
                </div>

                <button type="submit"
                        class="w-full bg-blue-600 text-white py-2.5 rounded-lg hover:bg-blue-700 transition text-sm font-medium shadow-md">
                    Confirm Booking
                </button>
            </form>
        <?php else: ?>
            <div class="text-gray-600 text-sm italic">
                No available rooms at the moment. Please check back later.
            </div>
        <?php endif; ?>
    </div>

    <script>
        lucide.createIcons();
    </script>
</body>
</html>
