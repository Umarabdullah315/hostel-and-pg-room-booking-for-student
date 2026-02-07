<?php
session_start();
include 'db.php';

if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'user') {
    header("Location: index.php");
    exit;
}

$user_id = $_SESSION['user_id'];

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $complaint = $_POST['complaint'];

    $stmt = $conn->prepare("INSERT INTO complaints (user_id, complaint) VALUES (?, ?)");
    $stmt->bind_param("is", $user_id, $complaint);
    $stmt->execute();

    $message = "Complaint submitted successfully.";
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Submit Complaint | PG Hostel</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://unpkg.com/lucide@latest"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Inter', sans-serif; }
    </style>
</head>
<body class="bg-gray-100 min-h-screen flex items-center justify-center p-4">

    <div class="w-full max-w-xl bg-white rounded-2xl shadow-md border border-gray-200 p-8">
        <!-- Header -->
        <div class="flex justify-between items-center mb-6">
            <h2 class="text-2xl font-bold text-gray-800 flex items-center gap-2">
                <i data-lucide="file-warning" class="w-6 h-6 text-yellow-500"></i>
                Submit Complaint
            </h2>
            <a href="dashboard.php" class="text-sm text-blue-600 hover:underline hover:text-blue-800 transition">
                ← Back to Dashboard
            </a>
        </div>

        <!-- Success Message -->
        <?php if (isset($message)): ?>
            <div class="flex items-start gap-3 bg-green-50 border border-green-200 text-green-700 px-4 py-3 rounded-lg mb-5 text-sm shadow-sm">
                <i data-lucide="check-circle" class="w-5 h-5 mt-0.5 text-green-600"></i>
                <span><?= $message ?></span>
            </div>
        <?php endif; ?>

        <!-- Complaint Form -->
        <form method="post" class="space-y-5">
            <div>
                <label for="complaint" class="block text-sm font-semibold text-gray-700 mb-2">Your Complaint</label>
                <textarea name="complaint" id="complaint" rows="5" required
                    class="w-full border border-gray-300 rounded-lg px-4 py-3 text-sm shadow-sm focus:outline-none focus:ring-2 focus:ring-yellow-400 bg-white"
                    placeholder="Describe your issue clearly..."></textarea>
            </div>

            <button type="submit"
                class="w-full bg-yellow-500 hover:bg-yellow-600 text-white py-2.5 rounded-lg font-medium shadow-sm transition">
                Submit Complaint
            </button>
        </form>
    </div>

    <script>
        lucide.createIcons();
    </script>
</body>
</html>
