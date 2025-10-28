<?php
session_start();
require_once 'includes/db.php';//calling db.php to get database infos and establish a connection to the script

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username'] ?? '');//takes your input user name
    $password = $_POST['password'] ?? '';//password input getter
    $remember = isset($_POST['remember']);//checks if the remember me check box was clicked

    if (!$username || !$password) {
        $error = "Username and password are required.";//error message 
    } else {
        $stmt = $pdo->prepare("SELECT * FROM admins WHERE username = ?");//select the admin table where your credentials where stored
        $stmt->execute([$username]);
        $admin = $stmt->fetch();

        if ($admin && password_verify($password, $admin['password'])) {
            $_SESSION['admin_id'] = $admin['id'];
            $_SESSION['admin_username'] = $admin['username'];

            if ($remember) {
                setcookie('remember_admin', $username, time() + (86400 * 30), "/");
            } else {
                setcookie('remember_admin', '', time() - 3600, "/");
            }

            header('Location: admin/dashboard.php');// redirects to dashboard page
            exit;
        } else {
            $error = "Invalid username or password.";
        }
    }
}

$rememberedUsername = $_COOKIE['remember_admin'] ?? '';

//AND BELOW IS THE HTML CONTRUCTOR FOR THE LOGIN CARD DESIGN 
//________FILL FREE TO UPDATE THE DESIGN
//________FILL FREE TO UPDATE THE DESIGN
//________CREDITS_____https://t.me/Newbotprexh
//________CREDITS_____https://t.me/Newbotprexh
//________CREDITS_____https://t.me/Newbotprexh
//________CREDITS_____https://t.me/Newbotprexh
//________CREDITS_____https://t.me/Newbotprexh
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8" />
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Admin Login</title>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
<style>
:root {
  --primary: #00c6ff;
  --secondary: #0072ff;
  --error: #ff4e4e;
  --bg: linear-gradient(135deg, #0f2027, #203a43, #2c5364);
  --glass-bg: rgba(255,255,255,0.05);
  --glass-border: rgba(255,255,255,0.2);
  --text: #e0e0e0;
}

* { margin: 0; padding: 0; box-sizing: border-box; }

html, body {
  height: 100vh;
  font-family: 'Segoe UI', sans-serif;
  background: var(--bg);
  color: var(--text);
  overflow: hidden;
}

#vanta-bg {
  position: fixed;
  inset: 0;
  z-index: -1;
}

.container {
  position: relative;
  top: 50%;
  left: 50%;
  transform: translate(-50%, -50%);
  width: 90%;
  max-width: 380px;
  background: var(--glass-bg);
  border: 1px solid var(--glass-border);
  border-radius: 16px;
  padding: 2.5rem;
  backdrop-filter: blur(16px);
  -webkit-backdrop-filter: blur(16px);
  box-shadow: 0 8px 32px rgba(0,0,0,0.37);
}

h2 {
  text-align: center;
  margin-bottom: 1.8rem;
  font-size: 1.8rem;
}

.form-group {
  margin-bottom: 1.2rem;
}

label {
  font-size: 0.9rem;
  margin-bottom: 0.4rem;
  display: block;
}

input[type="text"],
input[type="password"] {
  width: 100%;
  padding: 0.7rem 1rem;
  font-size: 1rem;
  color: var(--text);
  background: rgba(255,255,255,0.08);
  border: 1px solid rgba(255,255,255,0.2);
  border-radius: 10px;
  outline: none;
  transition: 0.3s ease;
  backdrop-filter: blur(4px);
}

input[type="text"]:focus,
input[type="password"]:focus {
  border-color: var(--primary);
  box-shadow: 0 0 0 3px rgba(0,198,255,0.3);
}

.remember-row {
  display: flex;
  align-items: center;
  gap: 8px;
  font-size: 0.85rem;
  margin: 0.8rem 0 1.4rem;
}

.submit-btn {
  width: 100%;
  padding: 0.75rem;
  font-size: 1rem;
  font-weight: 600;
  color: #fff;
  border: none;
  border-radius: 10px;
  background: linear-gradient(135deg, var(--primary), var(--secondary));
  box-shadow: 0 4px 14px rgba(0,114,255,0.4);
  cursor: pointer;
  transition: background 0.3s ease;
}

.submit-btn:hover {
  background: linear-gradient(135deg, var(--secondary), var(--primary));
}

.error {
  background: rgba(255,78,78,0.1);
  border-left: 3px solid var(--error);
  padding: 0.7rem;
  border-radius: 6px;
  margin-bottom: 1rem;
  font-size: 0.85rem;
  color: var(--error);
}

.footer-note {
  text-align: center;
  margin-top: 1.6rem;
  font-size: 0.75rem;
  color: #aaa;
}

@media (max-width: 480px) {
  .container {
    padding: 2rem 1.5rem;
  }
}
</style>
</head>
<body>

//________CREDITS_____https://t.me/Newbotprexh
//________CREDITS_____https://t.me/Newbotprexh
//________CREDITS_____https://t.me/Newbotprexh
//________CREDITS_____https://t.me/Newbotprexh
//________CREDITS_____https://t.me/Newbotprexh


<div id="vanta-bg"></div>

<div class="container">
  <h2><i class="fas fa-user-shield"></i> Admin Panel</h2>

  <?php if (isset($error)): ?>
    <div class="error">
      <i class="fas fa-exclamation-circle"></i> <?= htmlspecialchars($error); ?>
    </div>
  <?php endif; ?>

  <form method="post">
    <div class="form-group">
      <label for="username">Username</label>
      <input id="username" name="username" type="text" value="<?= htmlspecialchars($rememberedUsername) ?>" required>
    </div>

    <div class="form-group">
      <label for="password">Password</label>
      <input id="password" name="password" type="password" required>
    </div>

    <div class="remember-row">
      <input type="checkbox" id="remember" name="remember" <?= $rememberedUsername ? 'checked' : '' ?>>
      <label for="remember">Remember me</label>
    </div>

    <button type="submit" class="submit-btn">Login</button>
  </form>

  <div class="footer-note">© <?= date('Y') ?> Secure Admin</div>
</div>

<script src="https://cdnjs.cloudflare.com/ajax/libs/three.js/r134/three.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/vanta@latest/dist/vanta.net.min.js"></script>
<script>
VANTA.NET({
  el: "#vanta-bg",
  mouseControls: true,
  touchControls: true,
  gyroControls: false,
  minHeight: 200.00,
  minWidth: 200.00,
  scale: 1.00,
  scaleMobile: 1.00,
  color: 0x00c6ff,
  backgroundColor: 0x0,
  points: 18.00,
  maxDistance: 22.00,
  spacing: 20.00
})
</script>

</body>
</html>
//________CREDITS_____https://t.me/Newbotprexh
//________CREDITS_____https://t.me/Newbotprexh
//________CREDITS_____https://t.me/Newbotprexh
//________CREDITS_____https://t.me/Newbotprexh
//________CREDITS_____https://t.me/Newbotprexh