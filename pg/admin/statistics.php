<?php
include '../db.php';

// Total Rooms
$rooms = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as total FROM rooms"))['total'];

// Total Bookings
$bookings = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as total FROM bookings"))['total'];

// Total Users
$users = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as total FROM users WHERE role='user'"))['total'];

// Total Complaints
$complaints = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as total FROM complaints"))['total'];

// Data to pass to JS
$stats = [
    'Rooms' => $rooms,
    'Bookings' => $bookings,
    'Users' => $users,
    'Complaints' => $complaints
];
?>

<div class="bg-white p-6 rounded-2xl mt-8 shadow border">
    <h3 class="text-xl font-bold text-gray-800 mb-4">📊 PG Hostel Statistics</h3>
    <canvas id="statsChart" height="120"></canvas>
</div>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    const ctx = document.getElementById('statsChart').getContext('2d');
    new Chart(ctx, {
        type: 'bar',
        data: {
            labels: <?php echo json_encode(array_keys($stats)); ?>,
            datasets: [{
                label: 'Count',
                data: <?php echo json_encode(array_values($stats)); ?>,
                backgroundColor: ['#6366F1', '#10B981', '#F59E0B', '#EF4444'],
                borderRadius: 6
            }]
        },
        options: {
            responsive: true,
            scales: {
                y: {
                    beginAtZero: true,
                    ticks: {
                        precision: 0
                    }
                }
            }
        }
    });
</script>
