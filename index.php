<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Welcome - Cloth Brand</title>
  <link rel="stylesheet" href="style.css">
  <style>
    .landing-container {
      text-align: center;
      margin-top: 100px;
    }

    .landing-container h1 {
      color: #1e3a8a;
      font-size: 2.5rem;
      margin-bottom: 30px;
    }

    .role-card {
      display: inline-block;
      margin: 20px;
      padding: 40px 30px;
      background-color: white;
      border-radius: 15px;
      box-shadow: 0 4px 12px rgba(0,0,0,0.1);
      transition: transform 0.2s ease;
    }

    .role-card:hover {
      transform: translateY(-5px);
    }

    .role-card h2 {
      margin-bottom: 20px;
      color: #333;
    }

    .role-card a button {
      background-color: #1e3a8a;
      color: white;
      padding: 10px 20px;
      border: none;
      border-radius: 6px;
      font-size: 16px;
      cursor: pointer;
    }

    .role-card a button:hover {
      background-color: #16326d;
    }
  </style>
</head>
<body>
  <div class="landing-container">
    <h1>Welcome to Cloth Brand</h1>

    <div class="role-card">
      <h2>Login as User</h2>
      <a href="user_login.php"><button>User Login</button></a>
    </div>

    <div class="role-card">
      <h2>Login as Admin</h2>
      <a href="admin.php"><button>Admin Login</button></a>
    </div>
  </div>
</body>
</html>
