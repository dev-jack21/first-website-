<!DOCTYPE html>
<html>
<head>
  <title>Login Form</title>
  <style>
    body {
      font-family: Arial, sans-serif;
      background: #f2f2f2;
    }

    h2 {
      text-align: center;
    }
    form {
      width: 600px;
      height: 300px;
      margin: 100px auto;
      padding: 20px;
      background: #fff;
      border-radius: 8px;
      box-shadow: 0 0 10px #ccc;
    }
    input, button {
      width: 100%;
      padding: 10px;
      margin: 8px 0;
      border-radius: 5px;
      border: 1px solid #ccc;
      box-sizing: border-box;
    }
    button {
      background: #4CAF50;
      color: white;
      border: none;
      font-size: 16px;
      cursor: pointer;
    }
    button:hover {
      background: #45a049;
    }
  </style>
</head>
<body>

  <form action="login2.php" method="post">
    <h2>Login</h2>
    <input type="text" name="username" placeholder="Enter Username" required>
    <input type="password" name="password" placeholder="Enter Password" required>
    <button type="submit">Login</button>
  </form>

</body>
</html>
<?php
// Simple hardcoded credentials for demonstration
$correct_username = "jack";
$correct_password = "12345";

// Get form inputs
$username = $_POST['username'];
$password = $_POST['password'];

// Validation
if ($username === $correct_username && $password === $correct_password) {
    echo "<h2>✅ Login Successful! Welcome, $username</h2>";
} else {
    echo "<h2>❌ Invalid Username or Password</h2>";
}
?>
