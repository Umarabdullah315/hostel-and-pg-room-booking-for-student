<?php
session_start();
include 'db.php';

if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'user') {
    header("Location: index.php");
    exit;
}

$user_id = $_SESSION['user_id'];

// Fetch bookings per month
$bookingsPerMonth = [];
$months = [];

for ($i = 0; $i < 6; $i++) {
    $month = date('Y-m', strtotime("-$i months"));
    $months[] = date('M Y', strtotime($month));

    $stmt = $conn->prepare("SELECT COUNT(*) as total FROM bookings WHERE user_id = ? AND DATE_FORMAT(booking_date, '%Y-%m') = ?");
    $stmt->bind_param("is", $user_id, $month);
    $stmt->execute();
    $result = $stmt->get_result()->fetch_assoc();
    $bookingsPerMonth[] = (int)$result['total'];
}

// Reverse for chronological order
$bookingsPerMonth = array_reverse($bookingsPerMonth);
$months = array_reverse($months);

// Fetch room types distribution
$typeData = [];
$typeLabels = [];

$query = $conn->prepare("
    SELECT r.type, COUNT(*) as total 
    FROM bookings b 
    JOIN rooms r ON b.room_id = r.id 
    WHERE b.user_id = ? 
    GROUP BY r.type
");
$query->bind_param("i", $user_id);
$query->execute();
$res = $query->get_result();

while ($row = $res->fetch_assoc()) {
    $typeLabels[] = $row['type'];
    $typeData[] = $row['total'];
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>User Booking Charts</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script src="https://unpkg.com/lucide@latest"></script>
</head>
<body class="bg-gray-100 min-h-screen p-6">
    <div class="max-w-6xl mx-auto bg-white rounded-2xl shadow p-6 border border-gray-200">
        <!-- Header -->
        <div class="flex items-center justify-between mb-6">
            <h2 class="text-2xl font-bold text-gray-800 flex items-center gap-2">
                <i data-lucide="bar-chart-3" class="w-6 h-6 text-indigo-600"></i>
                My Booking Insights
            </h2>
            <a href="dashboard.php" class="text-sm text-blue-600 hover:underline">← Back to Dashboard</a>
        </div>

        <!-- Chart Area -->
        <div class="grid md:grid-cols-2 gap-8">
            <!-- Bookings Over Time -->
            <div>
                <h3 class="text-lg font-semibold text-gray-700 mb-2">Bookings in the Last 6 Months</h3>
                <canvas id="lineChart" height="180"></canvas>
            </div>

            <!-- Room Type Distribution -->
            <div>
                <h3 class="text-lg font-semibold text-gray-700 mb-2">Room Types You've Booked</h3>
                <canvas id="pieChart" height="180"></canvas>
            </div>
        </div>
    </div>

    <script>
        lucide.createIcons();

        const months = <?= json_encode($months) ?>;
        const bookings = <?= json_encode($bookingsPerMonth) ?>;
        const roomTypeLabels = <?= json_encode($typeLabels) ?>;
        const roomTypeData = <?= json_encode($typeData) ?>;

        new Chart(document.getElementById("lineChart"), {
            type: "line",
            data: {
                labels: months,
                datasets: [{
                    label: "Bookings",
                    data: bookings,
                    borderColor: "#4F46E5",
                    backgroundColor: "rgba(79, 70, 229, 0.1)",
                    tension: 0.4,
                    fill: true,
                    pointRadius: 5,
                    pointHoverRadius: 6,
                }]
            },
            options: {
                responsive: true,
                plugins: {
                    legend: { display: false }
                }
            }
        });

        new Chart(document.getElementById("pieChart"), {
            type: "doughnut",
            data: {
                labels: roomTypeLabels,
                datasets: [{
                    label: "Room Types",
                    data: roomTypeData,
                    backgroundColor: [
                        "#34D399", "#60A5FA", "#FBBF24", "#F87171", "#A78BFA"
                    ],
                    borderWidth: 1
                }]
            },
            options: {
                responsive: true,
                plugins: {
                    legend: {
                        position: "bottom"
                    }
                }
            }
        });
    </script>
</body>
</html>
