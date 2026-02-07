<?php
session_start();
include '../db.php';

if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header("Location: ../index.php");
    exit;
}

if (!isset($_GET['id'])) {
    die("Room ID not specified.");
}

$room_id = intval($_GET['id']);

// Fetch image path for cleanup
$stmt = $conn->prepare("SELECT image_path FROM rooms WHERE id = ?");
$stmt->bind_param("i", $room_id);
$stmt->execute();
$result = $stmt->get_result();
$room = $result->fetch_assoc();

if ($room) {
    // Delete image file if it exists
    if (!empty($room['image_path']) && file_exists("../" . $room['image_path'])) {
        unlink("../" . $room['image_path']);
    }

    // Delete room record
    $delete = $conn->prepare("DELETE FROM rooms WHERE id = ?");
    $delete->bind_param("i", $room_id);
    $delete->execute();
}

header("Location: manage_rooms.php?deleted=1");
exit;
