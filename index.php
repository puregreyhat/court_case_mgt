<?php
session_start();
if(isset($_SESSION['admin_logged']) && $_SESSION['admin_logged']===true){
  header('Location: dashboard.php'); exit;
}
?>
<!doctype html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Login — Court Case System</title>
  <meta name="viewport" content="width=device-width,initial-scale=1">

  <!-- BOOTSTRAP -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

  <!-- ICONS -->
  <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet">

  <!-- CUSTOM CSS -->
  <style>

    /* BACKGROUND */
    body.login-bg {
      background: linear-gradient(135deg, #d9dbff, #e3e7ff, #f6f8ff);
      min-height: 100vh;
      display: flex;
      align-items: center;
      justify-content: center;
      font-family: "Inter", sans-serif;
    }

    /* LOGIN CARD */
    .login-card {
      width: 100%;
      max-width: 430px;
      padding: 35px;
      border-radius: 22px;
      backdrop-filter: blur(22px) saturate(190%);
      background: rgba(255, 255, 255, 0.65);
      border: 1px solid rgba(255, 255, 255, 0.35);
      box-shadow: 0 8px 32px rgba(0,0,0,0.12);
      animation: fadeIn .7s ease;
    }

    @keyframes fadeIn {
      from { opacity: 0; transform: translateY(10px); }
      to { opacity: 1; transform: translateY(0); }
    }

    /* ICON */
    .login-icon {
      font-size: 50px;
      color: #6c63ff;
      padding: 18px;
      border-radius: 18px;
      background: rgba(108, 99, 255, 0.12);
      margin-bottom: 10px;
    }

    /* TEXTS */
    h2 { color: #4b4b4b; font-weight: 800; }
    .text-muted { color: #6f6f6f !important; }

    /* INPUTS */
    .custom-input {
      height: 50px;
      border-radius: 12px;
      border: 1px solid #d0d0ff;
      background: rgba(255, 255, 255, 0.55);
      font-size: 15px;
      transition: .25s;
    }

    .custom-input:focus {
      border-color: #6c63ff;
      box-shadow: 0 0 0 4px rgba(108,99,255,0.2);
      background: white;
    }

    /* BUTTON */
    .custom-btn {
      height: 50px;
      font-size: 17px;
      font-weight: 600;
      border-radius: 12px;
      background: linear-gradient(135deg, #6c63ff, #8f88ff);
      border: none;
      box-shadow: 0 6px 16px rgba(108,99,255,0.25);
      transition: .25s;
    }

    .custom-btn:hover {
      transform: translateY(-2px);
      box-shadow: 0 10px 22px rgba(108,99,255,0.35);
    }

  </style>

</head>

<body class="login-bg">

  <div class="login-card text-center">

    <i class="fa-solid fa-scale-balanced login-icon"></i>
    <h2>Court Case System</h2>
    <p class="text-muted mb-4">Sign in to continue</p>

    <form action="login.php" method="post">

      <div class="mb-3 text-start">
        <label class="form-label fw-semibold">Username</label>
        <input type="text" name="username" class="form-control custom-input" required>
      </div>

      <div class="mb-3 text-start">
        <label class="form-label fw-semibold">Password</label>
        <input type="password" name="password" class="form-control custom-input" required>
      </div>

      <button class="custom-btn w-100 mt-3" type="submit">Login</button>

    </form>

  </div>

</body>
</html>
