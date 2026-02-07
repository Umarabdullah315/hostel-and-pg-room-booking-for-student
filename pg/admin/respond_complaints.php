<?php
session_start();
include '../db.php';

if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header("Location: ../index.php");
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $complaint_id = $_POST['complaint_id'];
    $response = $_POST['response'];

    $stmt = $conn->prepare("UPDATE complaints SET response = ?, status = 'resolved' WHERE id = ?");
    $stmt->bind_param("si", $response, $complaint_id);
    $stmt->execute();
}

$complaints = $conn->query("
    SELECT c.id, c.complaint, c.status, c.response, u.name, c.created_at 
    FROM complaints c 
    JOIN users u ON c.user_id = u.id 
    ORDER BY c.created_at DESC
");
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Respond to Complaints</title>
  <script src="https://cdn.tailwindcss.com"></script>
  <script src="https://unpkg.com/lucide@latest"></script>
</head>
<body class="bg-gray-100 min-h-screen py-10 px-4 sm:px-6 lg:px-8" onload="lucide.createIcons()">

  <div class="max-w-5xl mx-auto">
    <div class="flex justify-between items-center mb-8">
      <h1 class="text-3xl font-bold text-gray-800 flex items-center gap-2">
        <i data-lucide="inbox" class="w-6 h-6 text-blue-600"></i> Respond to Complaints
      </h1>
      <a href="./dashboard.php" class="text-sm text-blue-600 hover:underline">← Back to Dashboard</a>
    </div>

    <?php if ($complaints->num_rows > 0): ?>
      <div class="space-y-6">
        <?php while ($row = $complaints->fetch_assoc()): ?>
          <div class="bg-white p-6 rounded-xl shadow border border-gray-200">
            <div class="flex justify-between items-center mb-2">
              <h2 class="text-lg font-semibold text-gray-700">
                Complaint from <span class="text-blue-600"><?= htmlspecialchars($row['name']) ?></span>
              </h2>
              <span class="text-sm text-gray-400"><?= date("d M Y, h:i A", strtotime($row['created_at'])) ?></span>
            </div>

            <p class="text-gray-700 mb-4"><?= nl2br(htmlspecialchars($row['complaint'])) ?></p>

            <p class="text-sm mb-4">
              <span class="font-semibold">Status:</span>
              <span class="<?= $row['status'] === 'pending' ? 'text-yellow-600' : 'text-green-600' ?>">
                <?= ucfirst($row['status']) ?>
              </span>
            </p>

            <?php if ($row['status'] === 'pending'): ?>
              <form method="post" class="space-y-3">
                <input type="hidden" name="complaint_id" value="<?= $row['id'] ?>">
                <textarea name="response" required rows="3"
                  class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:ring-2 focus:ring-blue-500 focus:outline-none"
                  placeholder="Write your response here..."></textarea>
                <button type="submit"
                  class="bg-green-600 text-white px-5 py-2 rounded-lg hover:bg-green-700 transition">
                  Send Response
                </button>
              </form>
            <?php else: ?>
              <div class="bg-green-100 border border-green-300 text-green-800 text-sm rounded-lg p-4">
                <strong>Response:</strong><br>
                <?= nl2br(htmlspecialchars($row['response'])) ?>
              </div>
            <?php endif; ?>
          </div>
        <?php endwhile; ?>
      </div>
    <?php else: ?>
      <p class="text-gray-500 text-sm text-center">No complaints available.</p>
    <?php endif; ?>
  </div>

  <script>lucide.createIcons();</script>
</body>
</html>
