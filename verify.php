<?php
require_once '../includes/db.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {//automatically detects if the request method was a post or was viewed from browser(if browser they will see the below html page as decoil)
    header("Content-Type: application/json");//targeting json so the javaside JavaScript processes it well
    header("Access-Control-Allow-Origin: *");

    $key_value    = trim($_POST['key'] ?? '');//takes the post key
    $device_id    = trim($_POST['device_id'] ?? '');//takes the post device id
    $device_model = trim($_POST['device_model'] ?? '');//takes the post device model
    $device_name  = trim($_POST['device_name'] ?? '');//takes the post device name

    if (empty($key_value) || empty($device_id) || empty($device_model) || empty($device_name)) {
        echo json_encode(['status' => 'error', 'message' => 'Missing fields']);//detects error for null inputs
        exit;
    }

    // Fetch key details
    $stmt = $pdo->prepare("SELECT * FROM `keys` WHERE key_value = ?");
    $stmt->execute([$key_value]);
    $key = $stmt->fetch();

    if (!$key) {
        echo json_encode(['status' => 'error', 'message' => 'Invalid key']);
        exit;
    }

    // Calculate days remaining
    $created_at = new DateTime($key['created_at']);
    $now = new DateTime();
    $interval = $created_at->diff($now);
    $days_passed = $interval->days;
    $days_remaining = max(0, $key['duration'] - $days_passed);

    // Update key status if needed
    $new_status = $days_remaining > 0 ? 'active' : 'expired';
    if ($new_status !== $key['status']) {
        $update = $pdo->prepare("UPDATE `keys` SET `status` = ? WHERE id = ?");
        $update->execute([$new_status, $key['id']]);
        $key['status'] = $new_status; // update local variable too
    }

    // Check key status again after possible update
    if ($key['status'] !== 'active') {
        echo json_encode(['status' => 'error', 'message' => 'Key has expired']);
        exit;
    }

    // Check if device is banned
    $banCheck = $pdo->prepare("SELECT * FROM devices WHERE key_id = ? AND device_id = ? AND banned = 1");
    $banCheck->execute([$key['id'], $device_id]);
    if ($banCheck->rowCount() > 0) {
        echo json_encode(['status' => 'error', 'message' => 'Device is banned']);
        exit;
    }

    // Count total devices using this key
    $deviceCountStmt = $pdo->prepare("SELECT COUNT(*) FROM devices WHERE key_id = ?");
    $deviceCountStmt->execute([$key['id']]);
    $deviceCount = (int) $deviceCountStmt->fetchColumn();

    // Check if device already exists
    $exists = $pdo->prepare("SELECT * FROM devices WHERE key_id = ? AND device_id = ?");
    $exists->execute([$key['id'], $device_id]);

    // Register new device if not already
    if ($exists->rowCount() === 0) {
    if (!empty($key['max_devices']) && $deviceCount >= $key['max_devices']) {
        echo json_encode(['status' => 'error', 'message' => 'Maximum number of devices reached for this key']);
        exit;
    }
    
    //adds a new device to the table if it doesn't already exists
    $insert = $pdo->prepare("INSERT INTO devices (key_id, device_id, device_model, device_name, login_time, banned) VALUES (?, ?, ?, ?, NOW(), 0)");
    $insert->execute([$key['id'], $device_id, $device_model, $device_name]);

    $deviceCount++; // increment since device was added

} else {
    // ✅ Update login_time for returning device
    $updateLogin = $pdo->prepare("UPDATE devices SET login_time = NOW(), device_name = ?, device_model = ? WHERE key_id = ? AND device_id = ?");
    $updateLogin->execute([$device_name, $device_model, $key['id'], $device_id]);
}

        $insert = $pdo->prepare("INSERT INTO devices (key_id, device_id, device_model, device_name, login_time, banned) VALUES (?, ?, ?, ?, NOW(), 0)");
        $insert->execute([$key['id'], $device_id, $device_model, $device_name]);

        $deviceCount++; // increment since device was added
    }

    // Calculate remaining device slots
    $remaining_devices = is_null($key['max_devices']) ? null : max(0, $key['max_devices'] - $deviceCount);

    // Return response for the java side shared preference
    echo json_encode([
        'status' => 'success',
        'message' => 'Key validated successfully',
        'username' => $key['username'] ?: 'Guest',
        'key_type' => $key['type'],
        'days_remaining' => $days_remaining,
        'total_devices_used' => $deviceCount,
        'max_devices_allowed' => $key['max_devices'],
        'remaining_device_slots' => $remaining_devices,
        'banned' => 0
    ]);
    exit;
}
?>



//Add your desired dummy place holder here ---NOTE -It most be html,css, JavaScript only dont include php features
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Retired Gamer — Mobile Modding Profile</title>
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <style>
    body {
      font-family: 'Segoe UI', sans-serif;
      background-color: #0a0a0a;
      color: #f0f0f0;
      margin: 0;
      padding: 0;
      line-height: 1.7;
    }
    header {
      background: #11131a;
      padding: 40px 20px 20px 20px;
      text-align: center;
      box-shadow: 0 0 15px #00ffaa50;
    }
    header h1 {
      margin: 0;
      font-size: 34px;
      color: #00ffaa;
      text-shadow: 0 0 6px #00ffaa;
    }
    header p {
      margin-top: 8px;
      color: #ccc;
      font-size: 16px;
    }
    .section {
      padding: 20px;
      border-bottom: 1px solid #1a1a1a;
    }
    h2 {
      margin: 0;
      font-size: 22px;
      color: #00ffe7;
      text-shadow: 0 0 4px #00ffe7;
      cursor: pointer;
      display: flex;
      justify-content: space-between;
      align-items: center;
    }
    .content {
      max-height: 0;
      overflow: hidden;
      transition: max-height 0.4s ease-out;
      margin-top: 10px;
    }
    .content p, .content ul {
      font-size: 16px;
    }
    ul {
      padding-left: 20px;
    }
    li {
      margin-bottom: 8px;
    }
    a {
      color: #00ccff;
      text-decoration: none;
    }
    a:hover {
      text-decoration: underline;
    }
    footer {
      text-align: center;
      padding: 20px;
      background: #11131a;
      font-size: 13px;
      color: #777;
      box-shadow: 0 -1px 8px #00ffaa30;
    }
    .toggle-icon {
      font-size: 18px;
    }
  </style>
</head>
<body>

<header>
  <h1>Retired Gamer</h1>
  <p>Reverse Engineer • Modder • Tool Dev</p>
</header>

<div class="section">
  <h2 onclick="toggleSection(this)">About Me <span class="toggle-icon">+</span></h2>
  <div class="content">
    <p>I’m a reverse engineering addict and mobile/console modder obsessed with taking games apart, building tools, and rewriting their rules. From mod menus to memory scanners, I enjoy every byte of the hacking process.</p>
  </div>
</div>

<div class="section">
  <h2 onclick="toggleSection(this)">Skills & Expertise <span class="toggle-icon">+</span></h2>
  <div class="content">
    <ul>
      <li>APK / XAPK unpacking & modding</li>
      <li>ARMv7 / ARM64 Assembly Patching</li>
      <li>IL2CPP Dumping & Runtime Hooks</li>
      <li>Android Mod Menus (JNI, C++)</li>
      <li>JAVA, PHP, JavaScript, Android Tools</li>
    </ul>
  </div>
</div>

<div class="section">
  <h2 onclick="toggleSection(this)">Projects & Tools <span class="toggle-icon">+</span></h2>
  <div class="content">
    <ul>
      <li><strong>APK Modder Pro</strong> — Automates APK decompiling, patching & rebuilding</li>
      <li><strong>IL2CPP Dumper</strong> — Custom C++ runtime metadata extractor</li>
      <li><strong>Offset Searcher</strong> — Parses dump.cs for RVA/Offset data</li>
      <li><strong>Memory Dump Analyzer</strong> — Finds valuable offsets from running games</li>
    </ul>
  </div>
</div>

<div class="section">
  <h2 onclick="toggleSection(this)">Game Hacking Experience <span class="toggle-icon">+</span></h2>
  <div class="content">
    <ul>
      <li>PS3 ISO Modding (via cable & host)</li>
      <li>APK asset swaps & Smali patching</li>
      <li>In-game mod menus with real-time memory editing</li>
      <li>GameGuardian Lua scripts & auto-offset searchers</li>
    </ul>
  </div>
</div>

<div class="section">
  <h2 onclick="toggleSection(this)">Contact <span class="toggle-icon">+</span></h2>
  <div class="content">
    <ul>
      <li>Email: <a href="mailto:Unavailable@noreply.com">Unavailable@noreply.com</a></li>
      <li>Telegram: <a href="https://t.me/Newbotprexh">@Newbotprexh</a></li>
      <li>Channel: <a href="https://t.me/retiredgamermods">@retiredgamermods</a></li>
      <li>GitHub: <a href="https://github.com/Retired-Gamer1">Retired-Gamer1</a></li>
    </ul>
  </div>
</div>

<footer>
  &copy; 2025 Retired Gamer. Modding never retires.
</footer>

<script>
  function toggleSection(element) {
    const content = element.nextElementSibling;
    const icon = element.querySelector('.toggle-icon');
    if (content.style.maxHeight) {
      content.style.maxHeight = null;
      icon.textContent = '+';
    } else {
      content.style.maxHeight = content.scrollHeight + 'px';
      icon.textContent = '–';
    }
  }
</script>

</body>
</html>