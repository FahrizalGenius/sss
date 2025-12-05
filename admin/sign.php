

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Sign In - ENPEROR</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css">
  <style>
    * {
      box-sizing: border-box;
    }

    body, html {
      margin: 0;
      padding: 0;
      height: 100%;
      font-family: 'Segoe UI', sans-serif;
      overflow: hidden;
    }

    .container-login {
      display: flex;
      height: 100vh;
    }

    .left-side {
      flex: 1;
      background-color: #0d0d0d;
      display: flex;
      align-items: center;
      justify-content: center;
      overflow: hidden;
      padding: 20px; /* Optional: memberi jarak di dalam sisi kiri */
    }

    .left-side img {
      width: 100%;
      height: 100%;
      object-fit: contain; /* Memastikan gambar tidak terpotong */
      animation: fadeIn 2s ease-in-out;
    }

    .right-side {
      flex: 1;
      background-color: #ffffff;
      display: flex;
      align-items: center;
      justify-content: center;
      flex-direction: column;
      animation: slideIn 1.5s ease;
    }

    .form-logo {
      display: flex;
      align-items: center;
      font-size: 1.8rem;
      font-weight: bold;
      margin-bottom: 25px;
      color: #000;
    }

    .form-logo i {
      margin-right: 10px;
      font-size: 1.6rem;
    }

    form {
      width: 100%;
      max-width: 350px;
      animation: fadeInUp 1.5s ease;
    }

    .form-control {
      background-color: #e0e0e0;
      border: none;
      border-radius: 6px;
      padding: 12px 15px;
      font-size: 0.95rem;
      margin-bottom: 15px;
      width: 100%;
    }

    .btn-login {
      background-color: #3f51b5;
      color: white;
      border: none;
      padding: 12px;
      font-size: 1rem;
      width: 100%;
      border-radius: 6px;
      font-weight: bold;
    }

    .btn-login:hover {
      background-color: #2f3aa5;
    }

    .signup-text {
      margin-top: 12px;
      font-size: 0.8rem;
      text-align: center;
    }

    .signup-text a {
      text-decoration: none;
      font-weight: 500;
      color: #3f51b5;
      margin-left: 5px;
    }

    @keyframes slideIn {
      from {
        transform: translateX(100px);
        opacity: 0;
      }
      to {
        transform: translateX(0);
        opacity: 1;
      }
    }

    @keyframes fadeIn {
      from {
        opacity: 0;
        transform: scale(1.05);
      }
      to {
        opacity: 1;
        transform: scale(1);
      }
    }

    @keyframes fadeInUp {
      from {
        opacity: 0;
        transform: translateY(30px);
      }
      to {
        opacity: 1;
        transform: translateY(0);
      }
    }
  </style>
</head>
<body>

<div class="container-login">
  <!-- Kiri -->
  <div class="left-side">
    <img src="LOGO.jpg" alt="ENPEROR Logo">
  </div>

  <!-- Kanan -->
  <div class="right-side">
    <div class="form-logo">
      <i class="bi bi-controller"></i>
      ENPEROR
    </div>

    <form method="POST" action="signup.php">
  <input type="text" name="name" class="form-control" placeholder="NAME" required>
  <input type="password" name="password" class="form-control" placeholder="PASSWORD" required>
  <input type="email" name="email" class="form-control" placeholder="EMAIL" required>
  <input type="text" name="phone" class="form-control" placeholder="NO.HP" required>
  <button type="submit" class="btn btn-login">SUBMIT</button>
</form>


    <div class="signup-text">
      Have account?
      <a href="login.php">Login</a>
    </div>
  </div>
</div>

</body>
</html>
