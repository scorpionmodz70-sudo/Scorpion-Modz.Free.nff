<?php
session_start(); // Start session to track admin login state

require_once '../includes/db.php'; // Include the database connection
//________CREDITS_____https://t.me/Newbotprexh
//________CREDITS_____https://t.me/Newbotprexh
//________CREDITS_____https://t.me/Newbotprexh
//________CREDITS_____https://t.me/Newbotprexh
//________CREDITS_____https://t.me/Newbotprexh
// Redirect to login page if the admin is not authenticated
if (!isset($_SESSION['admin_id'])) {
    header('Location: ../index.php');
    exit;
}

// Pagination setup
$perPage = 10; // Number of records to show per page
$page = isset($_GET['page']) ? max(1, intval($_GET['page'])) : 1; // Get current page number
$offset = ($page - 1) * $perPage; // Calculate SQL offset based on current page

// Get total number of keys to calculate total pages
$total_keys_count = $pdo->query("SELECT COUNT(*) FROM `keys`")->fetchColumn();
$totalPages = ceil($total_keys_count / $perPage); // Calculate total number of pages

// Fetch paginated list of keys (most recent first)
$stmt = $pdo->prepare("SELECT * FROM `keys` ORDER BY id DESC LIMIT :offset, :limit");
$stmt->bindValue(':offset', $offset, PDO::PARAM_INT); // Bind offset
$stmt->bindValue(':limit', $perPage, PDO::PARAM_INT); // Bind limit
$stmt->execute();
$keys = $stmt->fetchAll(PDO::FETCH_ASSOC); // Get results as associative array

// Fetch all keys for summary stats
$all_keys_stmt = $pdo->query("SELECT * FROM `keys`");
$all_keys = $all_keys_stmt->fetchAll(PDO::FETCH_ASSOC);

// Loop through current page's keys and calculate remaining days and status
foreach ($keys as &$key) {
    $created = strtotime($key['created_at']); // Get creation timestamp
    $now = time(); // Current timestamp
    $daysPassed = floor(($now - $created) / 86400); // Calculate how many days have passed
    $remaining = $key['duration'] - $daysPassed; // Remaining duration
    $key['remaining_days'] = max(0, $remaining); // Ensure it's not negative

    // Determine new status based on remaining days
    $newStatus = $remaining > 0 ? 'active' : 'expired';

    // If status has changed, update it in the database
    if ($newStatus !== $key['status']) {
        $updateStmt = $pdo->prepare("UPDATE `keys` SET status = ? WHERE id = ?");
        $updateStmt->execute([$newStatus, $key['id']]);
    }

    $key['calculated_status'] = $newStatus; // Store updated status in result array
}
unset($key); // Unset reference after loop

// Generate summary counts for dashboard
$total_keys = count($all_keys);
$active_keys = count(array_filter($all_keys, function ($k) {
    return $k['status'] === 'active';
}));
$expired_keys = count(array_filter($all_keys, function ($k) {
    return $k['status'] === 'expired';
}));
$private_keys = count(array_filter($all_keys, function ($k) {
    return $k['type'] === 'private';
}));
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
  <title>Admin Dashboard</title>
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
  overflow-y: auto;
  -webkit-overflow-scrolling: touch;
}

header {
  background: var(--glass-bg);
  padding: 1rem 2rem;
  display: flex;
  justify-content: space-between;
  align-items: center;
  border-bottom: 1px solid var(--glass-border);
  backdrop-filter: blur(12px);
  position: sticky;
  top: 0;
  z-index: 100;
}

header h1 {
  font-size: 1.5rem;
  font-weight: 700;
  display: flex;
  align-items: center;
  gap: 0.5rem;
  margin: 0;
}

header a {
  background: linear-gradient(135deg, var(--accent), var(--accent-dark));
  color: #fff;
  padding: 0.5rem 1rem;
  border-radius: 8px;
  text-decoration: none;
  font-weight: 500;
  transition: filter 0.3s ease;
  font-size: 0.9rem;
}

header a:hover {
  filter: brightness(1.2);
}

.container {
  max-width: 1400px;
  margin: 2rem auto;
  padding: 0 1.5rem;
  width: 100%;
  overflow: hidden;
}

.stats-grid {
  display: grid;
  grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
  gap: 1.5rem;
  margin-bottom: 2.5rem;
  width: 100%;
}

.stat-card {
  background: var(--glass-bg);
  padding: 1.5rem;
  border-radius: 12px;
  border: 1px solid var(--glass-border);
  backdrop-filter: blur(12px);
  box-shadow: 0 8px 32px rgba(0,0,0,0.2);
  transition: transform 0.3s ease, box-shadow 0.3s ease;
}

.stat-card:hover {
  transform: translateY(-5px);
  box-shadow: 0 12px 40px rgba(0,0,0,0.3);
}

.stat-card h3 {
  font-size: 0.9rem;
  color: var(--muted);
  margin: 0 0 0.75rem 0;
  font-weight: 500;
}

.stat-card .value {
  font-size: 2rem;
  font-weight: 700;
  margin: 0;
  display: flex;
  align-items: center;
  justify-content: space-between;
}

.stat-card .icon {
  width: 40px;
  height: 40px;
  border-radius: 8px;
  display: flex;
  align-items: center;
  justify-content: center;
  background: rgba(255,255,255,0.1);
}

.dashboard-header {
  display: flex;
  justify-content: space-between;
  align-items: center;
  margin-bottom: 1.5rem;
  flex-wrap: wrap;
  gap: 1rem;
  width: 100%;
}

.dashboard-header h2 {
  font-size: 1.5rem;
  margin: 0;
  font-weight: 600;
}

.btn {
  background: linear-gradient(135deg, var(--accent), var(--accent-dark));
  color: #fff;
  border: none;
  padding: 0.6rem 1.2rem;
  border-radius: 8px;
  text-decoration: none;
  font-size: 0.9rem;
  font-weight: 500;
  transition: filter 0.3s ease;
  cursor: pointer;
  display: inline-flex;
  align-items: center;
  gap: 0.5rem;
}

.btn:hover {
  filter: brightness(1.2);
}

.btn i {
  font-size: 1rem;
}

.table-wrapper {
  width: 100%;
  overflow-x: auto;
  -webkit-overflow-scrolling: touch;
  border-radius: 12px;
  border: 1px solid var(--glass-border);
  background: var(--glass-bg);
  backdrop-filter: blur(8px);
  box-shadow: 0 4px 24px rgba(0,0,0,0.1);
}

table {
  width: 100%;
  border-collapse: collapse;
  min-width: 1000px;
}

th, td {
  padding: 1rem;
  text-align: left;
}

th {
  background: rgba(0,0,0,0.2);
  color: var(--muted);
  text-transform: uppercase;
  font-size: 0.75rem;
  font-weight: 600;
  letter-spacing: 0.5px;
}

tr {
  border-bottom: 1px solid var(--glass-border);
}

tr:last-child {
  border-bottom: none;
}

tr:hover {
  background: rgba(255, 255, 255, 0.03);
}

.status {
  display: inline-flex;
  align-items: center;
  gap: 0.5rem;
  padding: 0.35rem 0.75rem;
  border-radius: 20px;
  font-size: 0.85rem;
  font-weight: 500;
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

.key {
  font-family: monospace;
  max-width: 160px;
  overflow: hidden;
  text-overflow: ellipsis;
  white-space: nowrap;
}

.actions {
  position: relative;
}

.menu-trigger {
  cursor: pointer;
  width: 32px;
  height: 32px;
  display: flex;
  align-items: center;
  justify-content: center;
  border-radius: 6px;
  transition: background 0.2s ease;
}

.menu-trigger:hover {
  background: rgba(255,255,255,0.1);
}

.dropdown {
  display: none;
  position: absolute;
  right: 0;
  top: 100%;
  background: var(--glass-bg);
  border: 1px solid var(--glass-border);
  border-radius: 8px;
  min-width: 160px;
  z-index: 100;
  backdrop-filter: blur(8px);
  box-shadow: 0 4px 12px rgba(0,0,0,0.2);
}

.dropdown.show {
  display: block;
}

.dropdown a {
  display: flex;
  align-items: center;
  gap: 0.5rem;
  padding: 0.75rem 1rem;
  color: var(--text);
  text-decoration: none;
  font-size: 0.85rem;
  transition: background 0.2s ease;
}

.dropdown a:hover {
  background: rgba(255,255,255,0.1);
}

.dropdown a i {
  width: 18px;
  text-align: center;
}

.logout-btn {
  background: linear-gradient(135deg, var(--danger), #b91c1c);
  color: #fff;
  border: none;
  padding: 0.6rem 1.2rem;
  border-radius: 8px;
  text-decoration: none;
  font-size: 0.9rem;
  font-weight: 500;
  transition: filter 0.3s ease;
  display: inline-flex;
  align-items: center;
  gap: 0.5rem;
  margin-top: 2rem;
}

.logout-btn:hover {
  filter: brightness(1.2);
}

.pagination {
  display: flex;
  justify-content: center;
  align-items: center;
  gap: 0.5rem;
  margin-top: 2rem;
  flex-wrap: wrap;
  width: 100%;
}

.pagination a {
  display: inline-flex;
  align-items: center;
  justify-content: center;
  width: 40px;
  height: 40px;
  border-radius: 8px;
  background: rgba(255,255,255,0.1);
  color: var(--text);
  text-decoration: none;
  font-weight: 500;
  transition: all 0.3s ease;
}

.pagination a:hover {
  background: linear-gradient(135deg, var(--accent), var(--accent-dark));
}

.pagination a.active {
  background: linear-gradient(135deg, var(--accent), var(--accent-dark));
  box-shadow: 0 4px 12px rgba(0, 198, 255, 0.3);
}

/* Responsive adjustments */
@media (max-width: 768px) {
  .stats-grid {
    grid-template-columns: repeat(2, 1fr);
  }
  
  .container {
    padding: 0 1rem;
  }
  
  header {
    padding: 1rem;
  }
  
  .stat-card {
    padding: 1rem;
  }
  
  .stat-card .value {
    font-size: 1.75rem;
  }
}

@media (max-width: 480px) {
  .stats-grid {
    grid-template-columns: 1fr;
  }
  
  .dashboard-header {
    flex-direction: column;
    align-items: flex-start;
  }
  
  .pagination a {
    width: 36px;
    height: 36px;
    font-size: 0.85rem;
  }
  
  th, td {
    padding: 0.75rem;
  }
}

/* Fix for mobile scrolling */
@media (max-width: 1024px) {
  body {
    overflow-y: auto;
  }
  
  .table-wrapper {
    -webkit-overflow-scrolling: touch;
  }
}
  </style>
</head>

<body>
  <header>
    <h1><i class="fas fa-key"></i> License Manager</h1>
    <a href="actions/add_key.php"><i class="fas fa-plus"></i> Add Key</a>
  </header>

  <div class="container">
    <div class="stats-grid">
      <div class="stat-card">
        <h3>Total Keys</h3>
        <div class="value">
          <?= $total_keys ?>
          <div class="icon">
            <i class="fas fa-key"></i>
          </div>
        </div>
      </div>
      <div class="stat-card">
        <h3>Active Keys</h3>
        <div class="value">
          <?= $active_keys ?>
          <div class="icon">
            <i class="fas fa-check-circle"></i>
          </div>
        </div>
      </div>
      <div class="stat-card">
        <h3>Expired Keys</h3>
        <div class="value">
          <?= $expired_keys ?>
          <div class="icon">
            <i class="fas fa-times-circle"></i>
          </div>
        </div>
      </div>
      <div class="stat-card">
        <h3>Private Keys</h3>
        <div class="value">
          <?= $private_keys ?>
          <div class="icon">
            <i class="fas fa-lock"></i>
          </div>
        </div>
      </div>
    </div>

    <div class="dashboard-header">
      <h2><i class="fas fa-table"></i> Keys Management</h2>
      <div class="actions">
        <a class="btn" href="actions/add_key.php"><i class="fas fa-plus"></i> Add Key</a>
      </div>
    </div>

    <div class="table-wrapper">
      <table>
        <thead>
          <tr>
            <th>ID</th>
            <th>License Key</th>
            <th>User</th>
            <th>Type</th>
            <th>Devices</th>
            <th>Remaining</th>
            <th>Status</th>
            <th>Actions</th>
          </tr>
        </thead>
        <tbody>
          <?php foreach ($keys as $key): ?>
          <tr>
            <td><?= $key['id'] ?></td>
            <td class="key"><?= htmlspecialchars(substr($key['key_value'],0,5)) ?>...</td>
            <td><?= htmlspecialchars($key['username'] ?: '-') ?></td>
            <td>
              <?= $key['type']==='private' ? 
                '<span class="status private-type"><i class="fas fa-lock"></i> Private</span>' : 
                '<span class="status public-type"><i class="fas fa-globe"></i> Public</span>' ?>
            </td>
            <td><?= is_numeric($key['max_devices']) ? htmlspecialchars($key['max_devices']) : 'Unlimited' ?></td>
            <td><?= $key['remaining_days'] ?> days</td>
            <td>
              <?= $key['calculated_status']==='active' ? 
                '<span class="status status-active"><i class="fas fa-check-circle"></i> Active</span>' : 
                '<span class="status status-expired"><i class="fas fa-times-circle"></i> Expired</span>' ?>
            </td>
            <td class="actions">
              <div class="menu-trigger" onclick="toggleMenu(this)">
                <i class="fas fa-ellipsis-v"></i>
              </div>
              <div class="dropdown">
                <a href="actions/edit_key.php?id=<?= $key['id'] ?>"><i class="fas fa-edit"></i> Edit</a>
                <a href="#" onclick="copyText('<?= htmlspecialchars($key['key_value']) ?>');return false;"><i class="fas fa-copy"></i> Copy</a>
                <a href="users/view_devices.php?id=<?= $key['id'] ?>"><i class="fas fa-desktop"></i> Devices</a>
                <a href="actions/delete_key.php?id=<?= $key['id'] ?>" onclick="return confirm('Delete this key?')"><i class="fas fa-trash"></i> Delete</a>
              </div>
            </td>
          </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
    </div>

    <div class="pagination">
      <?php if ($page > 1): ?>
        <a href="?page=<?= $page-1 ?>"><i class="fas fa-chevron-left"></i></a>
      <?php endif; ?>
      
      <?php for ($i = 1; $i <= $totalPages; $i++): ?>
        <a class="<?= $i == $page ? 'active' : '' ?>" href="?page=<?= $i ?>"><?= $i ?></a>
      <?php endfor; ?>
      
      <?php if ($page < $totalPages): ?>
        <a href="?page=<?= $page+1 ?>"><i class="fas fa-chevron-right"></i></a>
      <?php endif; ?>
    </div>
    
    <div style="text-align: center;">
      <a class="logout-btn" href="../logout.php"><i class="fas fa-sign-out-alt"></i> Logout</a>
    </div>
  </div>

  <script>
    function copyText(text) {
      navigator.clipboard.writeText(text).then(() => {
        alert("License key copied to clipboard!");
      });
    }
    
    function toggleMenu(button) {
      // Close all other dropdowns first
      document.querySelectorAll('.dropdown').forEach(dropdown => {
        if (dropdown !== button.nextElementSibling) {
          dropdown.classList.remove('show');
        }
      });
      
      // Toggle current dropdown
      const dropdown = button.nextElementSibling;
      dropdown.classList.toggle('show');
      
      // Stop propagation to prevent immediate closing
      event.stopPropagation();
    }
    
    // Close dropdowns when clicking elsewhere
    document.addEventListener('click', () => {
      document.querySelectorAll('.dropdown').forEach(dropdown => {
        dropdown.classList.remove('show');
      });
    });
    
    // Prevent body scrolling when dropdown is open (for mobile)
    document.addEventListener('touchmove', function(e) {
      const openDropdowns = document.querySelectorAll('.dropdown.show');
      if (openDropdowns.length > 0) {
        e.preventDefault();
      }
    }, { passive: false });
  </script>
</body>
</html>

//________CREDITS_____https://t.me/Newbotprexh
//________CREDITS_____https://t.me/Newbotprexh
//________CREDITS_____https://t.me/Newbotprexh
//________CREDITS_____https://t.me/Newbotprexh
//________CREDITS_____https://t.me/Newbotprexh
//________CREDITS_____https://t.me/Newbotprexh
//________CREDITS_____https://t.me/Newbotprexh
//________CREDITS_____https://t.me/Newbotprexh
//________CREDITS_____https://t.me/Newbotprexh
//________CREDITS_____https://t.me/Newbotprexh
//________CREDITS_____https://t.me/Newbotprexh
//________CREDITS_____https://t.me/Newbotprexh
//________CREDITS_____https://t.me/Newbotprexh
//________CREDITS_____https://t.me/Newbotprexh
//________CREDITS_____https://t.me/Newbotprexh
//________CREDITS_____https://t.me/Newbotprexh
//________CREDITS_____https://t.me/Newbotprexh
//________CREDITS_____https://t.me/Newbotprexh
//________CREDITS_____https://t.me/Newbotprexh
//________CREDITS_____https://t.me/Newbotprexh
//________CREDITS_____https://t.me/Newbotprexh
//________CREDITS_____https://t.me/Newbotprexh
//________CREDITS_____https://t.me/Newbotprexh
//________CREDITS_____https://t.me/Newbotprexh
//________CREDITS_____https://t.me/Newbotprexh
//________CREDITS_____https://t.me/Newbotprexh
//________CREDITS_____https://t.me/Newbotprexh
//________CREDITS_____https://t.me/Newbotprexh
//________CREDITS_____https://t.me/Newbotprexh
//________CREDITS_____https://t.me/Newbotprexh