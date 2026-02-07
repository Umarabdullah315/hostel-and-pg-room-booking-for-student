<?php
session_start();
include '../db.php';

if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header("Location: ../index.php");
    exit;
}

// Add new room
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['room_number'])) {
    $room_number = $_POST['room_number'];
    $type = $_POST['type'];
    $rent = $_POST['rent'];
    $rating = $_POST['rating'];

    // Handle image upload
    $image_path = '';
    if (isset($_FILES['image']) && $_FILES['image']['error'] === 0) {
        $target_dir = "../uploads/";
        if (!is_dir($target_dir)) mkdir($target_dir);
        $filename = time() . '_' . basename($_FILES["image"]["name"]);
        $target_file = $target_dir . $filename;

        if (move_uploaded_file($_FILES["image"]["tmp_name"], $target_file)) {
            $image_path = "uploads/" . $filename;
        }
    }

    $stmt = $conn->prepare("INSERT INTO rooms (room_number, type, rent, image_path, rating) VALUES (?, ?, ?, ?, ?)");
    $stmt->bind_param("ssdss", $room_number, $type, $rent, $image_path, $rating);
    $stmt->execute();
}

// Fetch all rooms
$rooms = $conn->query("SELECT * FROM rooms ORDER BY id DESC");
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Manage Rooms | PG Hostel Admin</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">
    <style>
        body {
            background: #f8f9fa;
            font-family: 'Segoe UI', sans-serif;
        }
        .room-img {
            width: 100px;
            height: 70px;
            object-fit: cover;
            border-radius: 6px;
        }
        .rating-star {
            color: #ffc107;
        }
    </style>
</head>
<body>

<div class="container py-5">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2 class="fw-bold text-primary"><i class="bi bi-door-closed"></i> Manage Rooms</h2>
        <a href="./dashboard.php" class="btn btn-outline-secondary"><i class="bi bi-arrow-left"></i> Back to Dashboard</a>
    </div>

    <!-- Add Room Form -->
    <div class="card shadow-sm mb-5">
        <div class="card-header bg-primary text-white">
            <strong><i class="bi bi-plus-circle"></i> Add New Room</strong>
        </div>
        <div class="card-body">
            <form method="post" enctype="multipart/form-data" class="row g-3">
                <div class="col-md-4">
                    <label class="form-label">Room Number</label>
                    <input type="text" name="room_number" class="form-control" required>
                </div>
                <div class="col-md-4">
                    <label class="form-label">Room Type</label>
                    <input type="text" name="type" class="form-control" placeholder="e.g., AC, Non-AC" required>
                </div>
                <div class="col-md-4">
                    <label class="form-label">Rent (₹)</label>
                    <input type="number" step="0.01" name="rent" class="form-control" required>
                </div>
                <div class="col-md-6">
                    <label class="form-label">Room Image</label>
                    <input type="file" name="image" accept="image/*" class="form-control" required>
                </div>
                <div class="col-md-6">
                    <label class="form-label">Rating (0.0 - 5.0)</label>
                    <input type="number" step="0.1" min="0" max="5" name="rating" class="form-control">
                </div>
                <div class="col-12 text-end">
                    <button class="btn btn-success"><i class="bi bi-check-circle"></i> Add Room</button>
                </div>
            </form>
        </div>
    </div>

    <!-- Room List Table -->
    <div class="card shadow-sm">
        <div class="card-header bg-dark text-white">
            <strong><i class="bi bi-list-ul"></i> All Rooms</strong>
        </div>
        <div class="card-body table-responsive">
            <table class="table table-hover align-middle">
                <thead class="table-light">
                    <tr>
                        <th>ID</th>
                        <th>Room No</th>
                        <th>Type</th>
                        <th>Status</th>
                        <th>Rent</th>
                        <th>Image</th>
                        <th>Rating</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while ($room = $rooms->fetch_assoc()): ?>
                        <tr>
                            <td><?= $room['id'] ?></td>
                            <td><?= htmlspecialchars($room['room_number']) ?></td>
                            <td><?= htmlspecialchars($room['type']) ?></td>
                            <td>
                                <span class="badge bg-<?= $room['status'] === 'available' ? 'success' : 'danger' ?>">
                                    <?= ucfirst($room['status']) ?>
                                </span>
                            </td>
                            <td>₹<?= number_format($room['rent'], 2) ?></td>
                            <td>
                                <?php if ($room['image_path']): ?>
                                    <img src="../<?= $room['image_path'] ?>" alt="Room Image" class="room-img">
                                <?php else: ?>
                                    <span class="text-muted">No image</span>
                                <?php endif; ?>
                            </td>
                            <td>
                                <span class="rating-star">⭐</span>
                                <?= number_format($room['rating'], 1) ?>/5
                            </td>
                            <td>
                                <a href="updated_room.php?id=<?= $room['id'] ?>" class="btn btn-sm btn-primary"><i class="bi bi-pencil-square"></i></a>
                                <a href="delete_room.php?id=<?= $room['id'] ?>" class="btn btn-sm btn-danger" onclick="return confirm('Delete this room?');"><i class="bi bi-trash"></i></a>
                            </td>
                        </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

</body>
</html>
