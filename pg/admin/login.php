<?php
session_start();
include '../db.php'; // adjust path if db.php is elsewhere

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['email']);
    $password = $_POST['password'];

    // Prepare and execute query
    $stmt = $conn->prepare("SELECT id, password FROM users WHERE email = ? AND role = 'admin' LIMIT 1");
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $stmt->store_result();

    // Check if admin exists
    if ($stmt->num_rows === 1) {
        $stmt->bind_result($id, $hashed_password);
        $stmt->fetch();

        if (password_verify($password, $hashed_password)) {
            // Valid credentials
            $_SESSION['user_id'] = $id;
            $_SESSION['role'] = 'admin';
            header("Location: dashboard.php");
            exit;
        }
    }

    // Invalid credentials
    header("Location: index.php?error=Invalid+email+or+password");
    exit;
} else {
    // Disallow GET access to this file
    header("Location: index.php");
    exit;
}
