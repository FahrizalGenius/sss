
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Login - ENPEROR</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css">
  <style>
    body, html {
      height: 100%;
      margin: 0;
      font-family: 'Segoe UI', sans-serif;
      overflow: hidden;
      background-color: #f0f0f0;
    }

    .login-container {
      display: flex;
      height: 100vh;
      animation: fadeIn 1s ease-in-out;
    }

    .left-panel {
      background: #1d1d1d;
      flex: 1;
      position: relative;
      border-right: 3px solid #007bff;
      overflow: hidden;
      animation: slideInLeft 1.2s ease;
    }

    .left-panel img.bg-img {
      width: 110%;
      height: 110%;
      object-fit: cover;
      position: absolute;
      top: -5%;
      left: -5%;
    }

    .logo-top-center {
      position: absolute;
      top: 20px;
      left: 50%;
      transform: translateX(-50%);
      color: white;
      font-weight: bold;
      font-size: 1.6rem;
      display: flex;
      align-items: center;
      justify-content: center;
      z-index: 2;
    }

    .right-panel {
      flex: 1;
      display: flex;
      justify-content: center;
      align-items: center;
      background-color: #fff;
      animation: slideInRight 1.2s ease;
    }

    .login-box {
      width: 80%;
      max-width: 350px;
      animation: fadeInUp 1s ease-in-out;
    }

    .form-control {
      background-color: #e8e8e8;
      border: none;
      border-radius: 6px;
      padding: 12px 15px;
      font-size: 0.95rem;
    }

    .btn-login {
      background-color: #3f51b5;
      color: white;
      border: none;
      padding: 6px 12px;
      font-size: 0.85rem;
      width: 30%;
      border-radius: 6px;
      float: right;
    }

    .btn-login:hover {
      background-color: #2f3aa5;
    }

    .thick-line {
      border: 0;
      height: 3px;
      background-color: black;
      width: 100%;
      margin-top: 10px;
      margin-bottom: 15px;
    }

    .signup-link {
      font-size: 0.9rem;
      display: flex;
      justify-content: space-between;
      align-items: center;
    }

    .signup-link span {
      font-style: italic;
    }

    .signup-link a {
      text-decoration: none;
      color: #3f51b5;
      font-weight: bold;
    }

    /* Animations */
    @keyframes fadeIn {
      from { opacity: 0; }
      to { opacity: 1; }
    }

    @keyframes fadeInUp {
      from {
        opacity: 0;
        transform: translateY(40px);
      }
      to {
        opacity: 1;
        transform: translateY(0);
      }
    }

    @keyframes slideInLeft {
      from {
        transform: translateX(-100px);
        opacity: 0;
      }
      to {
        transform: translateX(0);
        opacity: 1;
      }
    }

    @keyframes slideInRight {
      from {
        transform: translateX(100px);
        opacity: 0;
      }
      to {
        transform: translateX(0);
        opacity: 1;
      }
    }
  </style>
</head>
<body>

<div class="login-container">
  <!-- Panel Kiri -->
  <div class="left-panel">
    <img src="LOGO.jpg" alt="Background Logo" class="bg-img">
    <div class="logo-top-center">
      <a class="navbar-brand fw-bold" href="#"><i class="bi bi-controller"></i> ENPEROR</a>
    </div>
  </div>

  <!-- Panel Kanan -->
  <div class="right-panel">
    <div class="login-box">
      <h4 class="mb-4 fw-bold text-uppercase">Login</h4>
      <form method="POST" action="login_action.php">
  <div class="mb-3">
    <input type="email" name="email" class="form-control" placeholder="EMAIL" required>
  </div>
  <div class="mb-3">
    <input type="password" name="password" class="form-control" placeholder="PASSWORD" required>
  </div>
  <div class="mb-3">
    <button type="submit" class="btn btn-login">LOGIN</button>
    <div style="clear: both;"></div>
    <hr class="thick-line">
  </div>
</form>

      <div class="signup-link">
        <span>Don't have an account?</span>
        <a href="sign.php">Sign In</a>
      </div>
    </div>
  </div>
</div>

</body>
</html>
