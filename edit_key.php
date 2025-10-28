<?php
session_start(); // Start the session to manage admin authentication

require_once __DIR__ . '/../../includes/db.php'; // Include the database connection file

// Check if the admin is logged in
if (!isset($_SESSION['admin_id'])) {
    header('Location: ../../index.php'); // Redirect to login if not authenticated
    exit;
}

//________CREDITS_____https://t.me/Newbotprexh
//________CREDITS_____https://t.me/Newbotprexh
//________CREDITS_____https://t.me/Newbotprexh
//________CREDITS_____https://t.me/Newbotprexh
//________CREDITS_____https://t.me/Newbotprexh

// Get the 'id' parameter from the URL
$id = $_GET['id'] ?? null;

// If no ID is provided, redirect back to the dashboard
if (!$id) {
    header("Location: ../dashboard.php");
    exit;
}

// Fetch the key details from the database
$stmt = $pdo->prepare("SELECT * FROM `keys` WHERE id = ?");
$stmt->execute([$id]);
$key = $stmt->fetch();

// If the key doesn't exist, show an error message and stop execution
if (!$key) {
    echo "Key not found.";
    exit;
}

// Handle form submission to update the key
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $key_value = trim($_POST['key_value']);       // Updated key value
    $username = trim($_POST['username']);         // Updated associated username
    $type = $_POST['type'];                       // Updated key type: 'private' or 'public'
    $duration = intval($_POST['duration']);       // Updated duration in days
    $status = $_POST['status'];                   // Updated status: 'active', 'inactive', etc.

    // Determine the max device count based on key type
    $max_devices = null;
    if ($type === 'private') {
        $max_devices = 1; // Private keys allow only one device
    } elseif (isset($_POST['max_devices'])) {
        $max_devices = intval($_POST['max_devices']);
        if ($max_devices < 1) {
            $max_devices = null; // Treat zero or negative as unlimited
        }
    }

    // Validate inputs before updating
    if ($key_value && $type && $duration > 0) {
        $update = $pdo->prepare("UPDATE `keys` 
            SET key_value = ?, username = ?, type = ?, duration = ?, status = ?, max_devices = ? 
            WHERE id = ?"
        );
        $update->execute([$key_value, $username, $type, $duration, $status, $max_devices, $id]);

        // Redirect back to the dashboard after successful update
        header('Location: ../dashboard.php');
        exit;
    } else {
        // Set error message if validation fails
        $error = "Please complete all required fields.";
    }
}
?>

//________CREDITS_____https://t.me/Newbotprexh
//________CREDITS_____https://t.me/Newbotprexh
//________CREDITS_____https://t.me/Newbotprexh
//________CREDITS_____https://t.me/Newbotprexh
//________CREDITS_____https://t.me/Newbotprexh


<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <title>Edit License Key</title>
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
  display: flex;
  justify-content: center;
  align-items: center;
}

.edit-container {
  max-width: 500px;
  width: 100%;
}

.glass-card {
  background: var(--glass-bg);
  padding: 2rem;
  border-radius: 16px;
  border: 1px solid var(--glass-border);
  backdrop-filter: blur(12px);
  box-shadow: 0 8px 32px rgba(0,0,0,0.2);
  width: 100%;
}

h2 {
  text-align: center;
  font-size: 1.5rem;
  margin-bottom: 1.5rem;
  font-weight: 600;
  color: var(--text);
  display: flex;
  align-items: center;
  justify-content: center;
  gap: 0.75rem;
}

.form-group {
  margin-bottom: 1.25rem;
}

label {
  display: block;
  margin-bottom: 0.5rem;
  font-size: 0.9rem;
  color: var(--muted);
  font-weight: 500;
}

input, select {
  display: block;
  width: 100%;
  padding: 0.9rem 1rem;
  background: rgba(255,255,255,0.1);
  border: 1px solid var(--glass-border);
  border-radius: 10px;
  font-size: 1rem;
  color: var(--text);
  transition: all 0.3s ease;
}

input:focus, select:focus {
  outline: none;
  border-color: var(--accent);
  box-shadow: 0 0 0 3px rgba(0, 198, 255, 0.2);
}

input::placeholder {
  color: rgba(255,255,255,0.4);
}

.btn {
  background: linear-gradient(135deg, var(--accent), var(--accent-dark));
  color: #fff;
  border: none;
  padding: 1rem;
  border-radius: 10px;
  font-size: 1rem;
  font-weight: 600;
  cursor: pointer;
  width: 100%;
  margin-top: 0.5rem;
  transition: filter 0.3s ease;
  display: flex;
  align-items: center;
  justify-content: center;
  gap: 0.5rem;
}

.btn:hover {
  filter: brightness(1.2);
}

.btn-secondary {
  background: rgba(255,255,255,0.1);
  margin-bottom: 1rem;
}

.btn-secondary:hover {
  background: rgba(255,255,255,0.2);
}

.error {
  color: var(--danger);
  margin-bottom: 1.5rem;
  font-size: 0.95rem;
  text-align: center;
  padding: 0.75rem;
  background: rgba(239, 68, 68, 0.15);
  border-radius: 8px;
  border-left: 3px solid var(--danger);
}

.note {
  font-size: 0.85rem;
  color: var(--muted);
  margin: -0.5rem 0 1rem 0;
  line-height: 1.5;
}

.status-active { 
  background: rgba(34, 197, 94, 0.15); 
  color: var(--success); 
}
.status-expired { 
  background: rgba(239, 68, 68, 0.15); 
  color: var(--danger); 
}
.private-type { 
  background: rgba(250, 204, 21, 0.15);
  color: var(--warning); 
}
.public-type { 
  background: rgba(34, 197, 94, 0.15);
  color: var(--success); 
}

@media (max-width: 480px) {
  body {
    padding: 1.5rem 1rem;
  }
  
  .glass-card {
    padding: 1.5rem;
  }
  
  h2 {
    font-size: 1.3rem;
  }
}
  </style>
</head>
<body>
<div class="edit-container">
  <div class="glass-card">
    <h2><i class="fas fa-edit"></i> Edit License Key</h2>

    <?php if (isset($error)): ?>
      <div class="error"><i class="fas fa-exclamation-circle"></i> <?= htmlspecialchars($error) ?></div>
    <?php endif; ?>

    <form method="post">
      <div class="form-group">
        <label for="key_value">License Key</label>
        <input type="text" id="key_value" name="key_value" value="<?= htmlspecialchars($key['key_value']) ?>" required>
      </div>

      <button type="button" class="btn btn-secondary" onclick="generateCode()">
        <i class="fas fa-random"></i> Generate New Key
      </button>

      <div class="form-group">
        <label for="username">Username (optional)</label>
        <input type="text" name="username" id="username" value="<?= htmlspecialchars($key['username']) ?>" placeholder="Leave blank if not assigned">
      </div>

      <div class="form-group">
        <label for="type">Key Type</label>
        <select name="type" id="type" onchange="updateDeviceField()">
          <option value="public" <?= $key['type'] === 'public' ? 'selected' : '' ?>>Public</option>
          <option value="private" <?= $key['type'] === 'private' ? 'selected' : '' ?>>Private</option>
        </select>
      </div>

      <div id="maxDevicesWrapper" style="display:<?= $key['type'] === 'public' ? 'block' : 'none' ?>;">
        <div class="form-group">
          <label for="max_devices">Max Devices (public only)</label>
          <input type="number" name="max_devices" id="max_devices" 
                 value="<?= $key['type'] === 'public' ? htmlspecialchars($key['max_devices']) : '' ?>" 
                 placeholder="Leave empty for unlimited" min="1">
        </div>
      </div>

      <div id="deviceNote" class="note">
        <?= $key['type'] === 'private' ? 
          '<i class="fas fa-info-circle"></i> Private keys are automatically locked to 1 device.' : 
          '<i class="fas fa-info-circle"></i> Set max devices for this public key. Leave empty for unlimited devices.' ?>
      </div>

      <div class="form-group">
        <label for="duration">Duration (in days)</label>
        <input type="number" name="duration" id="duration" value="<?= htmlspecialchars($key['duration']) ?>" required min="1">
      </div>

      <div class="form-group">
        <label for="status">Status</label>
        <select name="status" id="status">
          <option value="active" <?= $key['status'] === 'active' ? 'selected' : '' ?>>Active</option>
          <option value="expired" <?= $key['status'] === 'expired' ? 'selected' : '' ?>>Expired</option>
        </select>
      </div>

      <button type="submit" class="btn">
        <i class="fas fa-save"></i> Update License Key
      </button>
    </form>
  </div>
</div>

<script>
  function generateCode() {
    const charset = 'ABCDEFGHIJKLMNOPQRSTUVWXYZ0123456789';
    let code = '';
    for (let i = 0; i < 16; i++) {
      code += charset.charAt(Math.floor(Math.random() * charset.length));
    }
    document.getElementById("key_value").value = code;
  }

  function updateDeviceField() {
    const type = document.getElementById("type").value;
    const deviceField = document.getElementById("maxDevicesWrapper");
    const note = document.getElementById("deviceNote");

    if (type === 'private') {
      deviceField.style.display = 'none';
      note.innerHTML = '<i class="fas fa-info-circle"></i> Private keys are automatically locked to 1 device.';
    } else {
      deviceField.style.display = 'block';
      note.innerHTML = '<i class="fas fa-info-circle"></i> Set max devices for this public key. Leave empty for unlimited devices.';
    }
  }

  // Initialize on load
  document.addEventListener('DOMContentLoaded', function() {
    updateDeviceField();
  });
</script>
</body>
</html>