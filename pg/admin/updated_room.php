<?php
session_start();
include '../db.php';

if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header("Location: ../index.php");
    exit;
}

if (!isset($_GET['id'])) {
    die("Room ID is required.");
}

$room_id = intval($_GET['id']);

// Fetch current room info
$stmt = $conn->prepare("SELECT * FROM rooms WHERE id = ?");
$stmt->bind_param("i", $room_id);
$stmt->execute();
$result = $stmt->get_result();
$room = $result->fetch_assoc();

if (!$room) {
    die("Room not found.");
}

// Update logic
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $room_number = $_POST['room_number'];
    $type = $_POST['type'];
    $rent = $_POST['rent'];
    $status = $_POST['status'];
    $rating = $_POST['rating'];

    $image_path = $room['image_path'];

    if (isset($_FILES['image']) && $_FILES['image']['error'] === 0) {
        $target_dir = "../uploads/";
        if (!is_dir($target_dir)) mkdir($target_dir);
        $filename = time() . '_' . basename($_FILES["image"]["name"]);
        $target_file = $target_dir . $filename;

        if (move_uploaded_file($_FILES["image"]["tmp_name"], $target_file)) {
            $image_path = "uploads/" . $filename;
        }
    }

    $update = $conn->prepare("UPDATE rooms SET room_number=?, type=?, rent=?, status=?, rating=?, image_path=? WHERE id=?");
    $update->bind_param("ssdsssi", $room_number, $type, $rent, $status, $rating, $image_path, $room_id);
    $update->execute();

    header("Location: manage_rooms.php?updated=1");
    exit;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Update Room</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">
</head>
<body class="bg-light">
    <div class="container py-5">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h2 class="text-primary"><i class="bi bi-pencil-square me-2"></i>Update Room Details</h2>
            <a href="manage_rooms.php" class="btn btn-outline-secondary">
                <i class="bi bi-arrow-left-circle me-1"></i> Back to Room List
            </a>
        </div>

        <div class="card shadow p-4">
            <form method="post" enctype="multipart/form-data" class="row g-4">
                <div class="col-md-4">
                    <label class="form-label">Room Number</label>
                    <input type="text" name="room_number" class="form-control" value="<?= htmlspecialchars($room['room_number']) ?>" required>
                </div>
                <div class="col-md-4">
                    <label class="form-label">Room Type</label>
                    <input type="text" name="type" class="form-control" value="<?= htmlspecialchars($room['type']) ?>" required>
                </div>
                <div class="col-md-4">
                    <label class="form-label">Rent (₹)</label>
                    <input type="number" step="0.01" name="rent" class="form-control" value="<?= $room['rent'] ?>" required>
                </div>

                <div class="col-md-4">
                    <label class="form-label">Status</label>
                    <select name="status" class="form-select" required>
                        <option value="available" <?= $room['status'] == 'available' ? 'selected' : '' ?>>Available</option>
                        <option value="booked" <?= $room['status'] == 'booked' ? 'selected' : '' ?>>Booked</option>
                    </select>
                </div>
                <div class="col-md-4">
                    <label class="form-label">Rating (0.0 - 5.0)</label>
                    <input type="number" step="0.1" min="0" max="5" name="rating" class="form-control" value="<?= $room['rating'] ?>">
                </div>
                <div class="col-md-4">
                    <label class="form-label">Current Image</label><br>
                    <?php if ($room['image_path']): ?>
                        <img src="../<?= $room['image_path'] ?>" alt="Room Image" width="100" class="rounded shadow-sm">
                    <?php else: ?>
                        <span class="text-muted">No image</span>
                    <?php endif; ?>
                </div>

                <div class="col-md-6">
                    <label class="form-label">Upload New Image (optional)</label>
                    <input type="file" name="image" accept="image/*" class="form-control">
                </div>

                <div class="col-12 text-end">
                    <button class="btn btn-primary">
                        <i class="bi bi-save me-1"></i>Update Room
                    </button>
                </div>
            </form>
        </div>
    </div>
</body>
</html>
