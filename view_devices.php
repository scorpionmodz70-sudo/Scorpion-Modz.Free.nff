<?php
session_start();
require_once '../../includes/db.php';

if (!isset($_SESSION['admin_id'])) {
    header('Location: ../../index.php');
    exit;
}

// Ensure key ID is provided
$key_id = $_GET['id'] ?? null;
if (!$key_id) {
    echo "Key ID not specified.";
    exit;
}

// Handle ban/unban action
if (isset($_GET['ban']) && isset($_GET['device'])) {
    $ban = $_GET['ban'] == 1 ? 1 : 0;
    $device_id = $_GET['device'];

    $banStmt = $pdo->prepare("UPDATE devices SET banned = ? WHERE key_id = ? AND device_id = ?");
    $banStmt->execute([$ban, $key_id, $device_id]);

    header("Location: view_devices.php?id=" . $key_id);
    exit;
}

// Fetch devices
$stmt = $pdo->prepare("SELECT * FROM devices WHERE key_id = ? ORDER BY login_time DESC");
$stmt->execute([$key_id]);
$devices = $stmt->fetchAll(PDO::FETCH_ASSOC);
$deviceCount = count($devices);

// Fetch key info
$keyStmt = $pdo->prepare("SELECT max_devices FROM `keys` WHERE id = ?");
$keyStmt->execute([$key_id]);
$key = $keyStmt->fetch(PDO::FETCH_ASSOC);
$maxDevicesText = is_numeric($key['max_devices']) ? "$deviceCount / {$key['max_devices']}" : "$deviceCount / Unlimited";
?>



<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <title>Devices for Key #<?= htmlspecialchars($key_id) ?></title>
  <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no" />
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet" />
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" />
  <style>
:root {
  --bg: linear-gradient(135deg, #0f2027, #203a43, #2c5364);
  --glass-bg: rgba(255, 255, 255, 0.05);
  --glass-border: rgba(255, 255, 255, 0.15);
  --accent: #00c6ff;
  --accent-dark: #0072ff;
  --text: #f1f5f9;
  --muted: #94a3b8;
  --danger: #ef4444;
  --success: #22c55e;
  --warning: #facc15;
}

* {
  box-sizing: border-box;
}

html, body {
  height: 100%;
  margin: 0;
  padding: 0;
  overflow-x: hidden;
}

body {
  background: var(--bg);
  color: var(--text);
  font-family: 'Inter', sans-serif;
  line-height: 1.5;
  min-height: 100vh;
  padding: 2rem 1.5rem;
}

.container {
  max-width: 1200px;
  margin: 0 auto;
  width: 100%;
}

.header {
  text-align: center;
  margin-bottom: 2rem;
}

.header h2 {
  font-size: 1.5rem;
  font-weight: 600;
  margin-bottom: 0.5rem;
  display: flex;
  align-items: center;
  justify-content: center;
  gap: 0.75rem;
}

.header p {
  color: var(--muted);
  font-size: 1rem;
}

.status-badge {
  display: inline-flex;
  align-items: center;
  gap: 0.5rem;
  padding: 0.35rem 0.75rem;
  border-radius: 20px;
  font-size: 0.85rem;
  font-weight: 500;
}

.banned {
  background: rgba(239, 68, 68, 0.15);
  color: var(--danger);
}

.allowed {
  background: rgba(34, 197, 94, 0.15);
  color: var(--success);
}

.table-wrapper {
  width: 100%;
  overflow-x: auto;
  -webkit-overflow-scrolling: touch;
  border-radius: 16px;
  border: 1px solid var(--glass-border);
  background: var(--glass-bg);
  backdrop-filter: blur(8px);
  box-shadow: 0 4px 24px rgba(0,0,0,0.1);
}

table {
  width: 100%;
  border-collapse: collapse;
  min-width: 800px;
}

th, td {
  padding: 1rem;
  text-align: left;
  border-bottom: 1px solid var(--glass-border);
}

th {
  background: rgba(0,0,0,0.2);
  color: var(--muted);
  text-transform: uppercase;
  font-size: 0.75rem;
  font-weight: 600;
  letter-spacing: 0.5px;
}

tr:hover {
  background: rgba(255, 255, 255, 0.03);
}

.action-btn {
  display: inline-flex;
  align-items: center;
  gap: 0.5rem;
  padding: 0.5rem 1rem;
  border-radius: 6px;
  font-size: 0.85rem;
  font-weight: 500;
  text-decoration: none;
  transition: filter 0.3s ease;
}

.btn-ban {
  background: var(--danger);
  color: white;
}

.btn-unban {
  background: var(--success);
  color: white;
}

.action-btn:hover {
  filter: brightness(1.2);
}

@media (max-width: 768px) {
  body {
    padding: 1.5rem 1rem;
  }
  
  .header h2 {
    font-size: 1.3rem;
  }
  
  th, td {
    padding: 0.75rem;
  }
}
  </style>
</head>
<body>
  <div class="container">
    <div class="header">
      <h2><i class="fas fa-desktop"></i> Devices for Key #<?= htmlspecialchars($key_id) ?></h2>
      <p><strong>Devices Used:</strong> <?= $maxDevicesText ?></p>
    </div>

    <div class="table-wrapper">
      <table>
        <thead>
          <tr>
            <th>Device ID</th>
            <th>Name</th>
            <th>Model</th>
            <th>Login Time</th>
            <th>Status</th>
            <th>Action</th>
          </tr>
        </thead>
        <tbody>
        <?php foreach ($devices as $device): ?>
          <tr>
            <td><?= htmlspecialchars($device['device_id']) ?></td>
            <td><?= htmlspecialchars($device['device_name']) ?></td>
            <td><?= htmlspecialchars($device['device_model']) ?></td>
            <td><?= htmlspecialchars($device['login_time']) ?></td>
            <td>
              <span class="status-badge <?= $device['banned'] ? 'banned' : 'allowed' ?>">
                <i class="fas <?= $device['banned'] ? 'fa-ban' : 'fa-check-circle' ?>"></i>
                <?= $device['banned'] ? 'Banned' : 'Allowed' ?>
              </span>
            </td>
            <td>
              <?php if ($device['banned']): ?>
                <a href="?id=<?= $key_id ?>&ban=0&device=<?= urlencode($device['device_id']) ?>" class="action-btn btn-unban">
                  <i class="fas fa-unlock"></i> Unban
                </a>
              <?php else: ?>
                <a href="?id=<?= $key_id ?>&ban=1&device=<?= urlencode($device['device_id']) ?>" class="action-btn btn-ban">
                  <i class="fas fa-ban"></i> Ban
                </a>
              <?php endif; ?>
            </td>
          </tr>
        <?php endforeach; ?>
        </tbody>
      </table>
    </div>
  </div>
</body>
</html>