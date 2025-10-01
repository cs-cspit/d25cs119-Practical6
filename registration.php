<?php

$name = $email = $password = "";
$error = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    
    $name = htmlspecialchars(trim($_POST["name"]));
    $email = htmlspecialchars(trim($_POST["email"]));
    $password = htmlspecialchars(trim($_POST["password"]));

    if (!empty($name) && !empty($email) && !empty($password)) {
        $success = true;
    } else {
        $error = "Please fill all fields!";
        $success = false;
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Registration Form</title>
  <style>
    body {
      font-family: Arial, sans-serif;
      background: linear-gradient(135deg, #74ebd5, #ACB6E5);
      margin: 0;
      padding: 0;
      display: flex;
      justify-content: center;
      align-items: center;
      height: 100vh;
    }
    .container {
      background: #fff;
      padding: 25px;
      border-radius: 10px;
      box-shadow: 0 6px 15px rgba(0,0,0,0.2);
      width: 350px;
      text-align: center;
    }
    h2 {
      margin-bottom: 20px;
      color: #333;
    }
    input {
      width: 100%;
      padding: 10px;
      margin: 8px 0;
      border-radius: 6px;
      border: 1px solid #ccc;
      outline: none;
      transition: 0.3s;
    }
    input:focus {
      border-color: #74ebd5;
      box-shadow: 0 0 5px rgba(116, 235, 213, 0.5);
    }
    button {
      width: 100%;
      padding: 10px;
      background: #74ebd5;
      border: none;
      border-radius: 6px;
      color: white;
      font-size: 16px;
      cursor: pointer;
      transition: 0.3s;
    }
    button:hover {
      background: #5fc9b4;
    }
    .success {
      color: green;
      font-weight: bold;
    }
    .error {
      color: red;
      font-weight: bold;
    }
  </style>
</head>
<body>
  <div class="container">
    <?php if ($_SERVER["REQUEST_METHOD"] == "POST" && $success): ?>
        <h2>Registration Successful</h2>
        <p><strong>Name:</strong> <?= $name ?></p>
        <p><strong>Email:</strong> <?= $email ?></p>
        <p><strong>Password:</strong> (hidden for security)</p>
    <?php else: ?>
        <h2>Registration Form</h2>
        <?php if ($error): ?>
          <p class="error"><?= $error ?></p>
        <?php endif; ?>
        <form method="POST" action="">
          <input type="text" name="name" placeholder="Enter Name" value="<?= $name ?>">
          <input type="email" name="email" placeholder="Enter Email" value="<?= $email ?>">
          <input type="password" name="password" placeholder="Enter Password">
          <button type="submit">Register</button>
        </form>
    <?php endif; ?>
  </div>
</body>
</html>
