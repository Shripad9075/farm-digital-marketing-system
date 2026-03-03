<?php
// admin/login.php
session_start();

$message = "";

// Handle login
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $username = trim($_POST['username']);
    $password = trim($_POST['password']);

    // Hardcoded validation
    if ($username === "admin" && $password === "1234") {
        $_SESSION['user_role'] = "admin";
        $_SESSION['user_id'] = 1; // static ID for demo
        header("Location: dashboard.php");
        exit;
    } else {
        $message = "Invalid username or password!";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Admin Login</title>
  <style>
    /* Page fade-in */
    @keyframes fadeIn {
      from { opacity: 0; transform: translateY(20px); }
      to { opacity: 1; transform: translateY(0); }
    }

    /* Background image with overlay */
    body {
      margin: 0;
      padding: 0;
      font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
      height: 100vh;
      display: flex;
      justify-content: center;
      align-items: center;
      background: linear-gradient(rgba(0,0,0,0.3), rgba(0,0,0,0.3)),
                  url('../assets/farm3.webp') no-repeat center center/cover;
      animation: fadeIn 1s ease forwards;
      color: #fff;
    }

    .login-box {
      background: rgba(255, 255, 255, 0.1);
      backdrop-filter: blur(10px);
      padding: 40px 35px;
      border-radius: 15px;
      box-shadow: 0 10px 30px rgba(0,0,0,0.3);
      width: 350px;
      text-align: center;
      animation: fadeIn 1.2s ease forwards;
    }

    .login-box h2 {
      margin-bottom: 25px;
      font-size: 2rem;
      text-shadow: 2px 2px 6px rgba(0,0,0,0.5);
    }

    .login-box input {
      width: 100%;
      padding: 12px;
      margin: 10px 0;
      border: none;
      border-radius: 10px;
      outline: none;
      font-size: 1rem;
    }

    .login-btn {
      width: 100%;
      padding: 12px;
      margin-top: 15px;
      background: #FF6F61;
      border: none;
      color: #fff;
      font-size: 1.1rem;
      font-weight: bold;
      border-radius: 10px;
      cursor: pointer;
      transition: transform 0.3s, background 0.3s, box-shadow 0.3s;
    }

    .login-btn:hover {
      background: #e65c50;
      transform: translateY(-5px) scale(1.05);
      box-shadow: 0 10px 25px rgba(0,0,0,0.4);
    }

    .error {
      margin-top: 15px;
      color: #ffdddd;
      background: rgba(255,0,0,0.4);
      padding: 10px;
      border-radius: 8px;
      animation: fadeIn 0.8s ease;
    }

    .back a {
      display: inline-block;
      margin-top: 20px;
      padding: 10px 25px;
      background: #00BFFF;
      color: #fff;
      font-weight: bold;
      text-decoration: none;
      border-radius: 10px;
      transition: transform 0.3s, background 0.3s, box-shadow 0.3s;
    }

    .back a:hover {
      background: #009acd;
      transform: translateY(-3px) scale(1.05);
      box-shadow: 0 8px 20px rgba(0,0,0,0.3);
    }

    @media (max-width: 400px) {
      .login-box { width: 90%; padding: 30px 20px; }
      .login-box h2 { font-size: 1.5rem; }
    }
  </style>
</head>
<body>

  <div class="login-box">
    <h2>Admin Login</h2>
    <form method="POST">
      <input type="text" name="username" placeholder="Enter Username" required>
      <input type="password" name="password" placeholder="Enter Password" required>
      <button type="submit" class="login-btn">Login</button>
    </form>

    <?php if ($message): ?>
      <div class="error"><?php echo $message; ?></div>
    <?php endif; ?>

    <div class="back">
      <a href="../index.php">⬅ Back to Home</a>
    </div>
  </div>

</body>
</html>
