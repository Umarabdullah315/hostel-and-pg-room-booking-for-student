<?php
session_start();
include 'db.php';
$user_id = $_SESSION['user_id'];

if (!isset($_SESSION['name'])) {
    $stmt = $conn->prepare("SELECT name FROM users WHERE id = ?");
    $stmt->bind_param("i", $user_id);
    $stmt->execute();
    $stmt->bind_result($name);
    if ($stmt->fetch()) {
        $_SESSION['name'] = $name;
    }
    $stmt->close();
}

if (!isset($_SESSION['user_id'])) {
    header("Location: index.php");
    exit;
}

$role = $_SESSION['role'];
$rooms = $conn->query("SELECT * FROM rooms ORDER BY room_number");
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Dashboard | PG Hostel</title>
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <script src="https://cdn.tailwindcss.com"></script>
  <script src="https://unpkg.com/lucide@latest"></script>
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700&display=swap" rel="stylesheet">
  <style>
    body { font-family: 'Inter', sans-serif; }
  </style>
</head>
<body class="bg-gradient-to-br from-indigo-50 to-blue-100 text-gray-800">

<div class="flex min-h-screen">

  <!-- Sidebar -->
  <aside class="w-64 bg-white shadow-xl border-r hidden lg:flex flex-col justify-between">
    <div>
      <div class="p-6 border-b flex items-center gap-3">
        <div class="bg-indigo-600 p-2 rounded-full">
          <i data-lucide="building" class="text-white w-6 h-6"></i>
        </div>
        <div>
          <h1 class="text-xl font-bold">PG Hostel</h1>
<p class="text-sm text-gray-500">Hi, <span class="text-indigo-600"><?= htmlspecialchars($_SESSION['name']) ?></span></p>
        </div>
      </div>
      <nav class="p-4 space-y-2 text-sm font-medium">
        <a href="dashboard.php" class="flex items-center gap-2 px-3 py-2 rounded-lg bg-indigo-100 text-indigo-700">
          <i data-lucide="home" class="w-4 h-4"></i> All Rooms
        </a>
        <a href="book_room.php" class="flex items-center gap-2 px-3 py-2 rounded-lg hover:bg-indigo-50">
          <i data-lucide="calendar-plus" class="w-4 h-4"></i> Book Room
        </a>
        <a href="complaint.php" class="flex items-center gap-2 px-3 py-2 rounded-lg hover:bg-indigo-50">
          <i data-lucide="file-warning" class="w-4 h-4"></i> Submit Complaint
        </a>
        <a href="view_history.php" class="flex items-center gap-2 px-3 py-2 rounded-lg hover:bg-indigo-50">
          <i data-lucide="history" class="w-4 h-4"></i> View History
        </a>
        <a href="charts.php" class="flex items-center gap-2 px-3 py-2 rounded-lg hover:bg-indigo-50">
          <i data-lucide="bar-chart-2" class="w-4 h-4"></i> Charts & Stats
        </a>
      </nav>
    </div>
    <div class="p-4">
      <a href="logout.php" class="flex items-center gap-2 px-3 py-2 rounded-lg text-red-600 hover:bg-red-50">
        <i data-lucide="log-out" class="w-4 h-4"></i> Logout
      </a>
    </div>
  </aside>

  <!-- Main Content -->
  <main class="flex-1 p-6">
    <div class="flex items-center justify-between mb-6">
      <h2 class="text-3xl font-semibold flex items-center gap-2 text-gray-800">
        <i data-lucide="bed" class="w-6 h-6 text-green-600"></i> Available Rooms
      </h2>
    </div>

    <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 xl:grid-cols-4 gap-6">
      <?php while($room = $rooms->fetch_assoc()): ?>
        <div class="bg-white rounded-xl border shadow-sm hover:shadow-lg transition transform hover:scale-[1.02]">
          <?php if (!empty($room['image_path']) && file_exists($room['image_path'])): ?>
            <img src="<?= htmlspecialchars($room['image_path']) ?>" alt="Room Image" class="w-full h-44 object-cover rounded-t-xl">
          <?php else: ?>
            <div class="w-full h-44 bg-gray-200 flex items-center justify-center text-gray-500 text-sm rounded-t-xl">
              No Image
            </div>
          <?php endif; ?>
          <div class="p-4">
            <h3 class="text-lg font-semibold text-gray-800 mb-1">Room <?= htmlspecialchars($room['room_number']) ?></h3>
            <p class="text-sm text-gray-600">Type: <span class="font-medium"><?= htmlspecialchars($room['type']) ?></span></p>
            <p class="text-sm text-gray-600">Rent: ₹<?= htmlspecialchars($room['rent']) ?>/month</p>
            <p class="text-sm text-gray-600">Status: 
              <span class="font-medium <?= $room['status'] === 'available' ? 'text-green-600' : 'text-red-600' ?>">
                <?= ucfirst($room['status']) ?>
              </span>
            </p>
            <div class="mt-4">
              <?php if ($room['status'] === 'available'): ?>
                <a href="book_room.php?room_id=<?= $room['id'] ?>" class="inline-block bg-indigo-600 text-white px-4 py-1 rounded-lg text-sm hover:bg-indigo-700 transition">
                  Book Now
                </a>
              <?php else: ?>
                <span class="inline-block bg-gray-300 text-gray-600 px-4 py-1 rounded-lg text-sm cursor-not-allowed">
                  Unavailable
                </span>
              <?php endif; ?>
            </div>
          </div>
        </div>
      <?php endwhile; ?>
    </div>
  </main>
</div>

<script>
  lucide.createIcons();
</script>
</body>
</html>
