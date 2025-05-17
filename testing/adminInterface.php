<?php
session_start();
include 'db-login.php';
$error = "";
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $admin_id = $_POST['admin_id'];
    $admin_password = $_POST['admin_password'];
    $stmt = $conn->prepare("SELECT * FROM admin_login WHERE BINARY admin_id=?");
    $stmt->bind_param("s", $admin_id);
    $stmt->execute();
    $result = $stmt->get_result();
    if ($result->num_rows === 1) {
        $user = $result->fetch_assoc();
        if (password_verify($admin_password, $user['admin_password'])) {
            $_SESSION['admin_id'] = $admin_id;
            header("Location: admin-dash.php");
            exit();
        } else {
            $error = "Invalid password.";
        }
    } else {
        $error = "User not found.";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8" />
<meta name="viewport" content="width=device-width, initial-scale=1" />
<title>Admin Login</title>
<style>
  @import url('https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600&display=swap');

  * {
    box-sizing: border-box;
    margin: 0; padding: 0;
  }

  body {
    font-family: 'Poppins', sans-serif;
    background: linear-gradient(135deg, #8B0000, #330000);
    height: 100vh;
    display: flex;
    justify-content: center;
    align-items: center;
    color: #fff;
  }

  .main-container {
    background: rgba(255 255 255 / 0.05);
    padding: 40px 50px;
    border-radius: 12px;
    width: 100%;
    max-width: 400px;
    box-shadow: 0 8px 25px rgba(0 0 0 / 0.7);
    backdrop-filter: blur(10px);
    border: 1.5px solid #b22222;
  }

  .form-container {
    width: 100%;
  }

  h2#login {
    text-align: center;
    margin-bottom: 30px;
    font-weight: 600;
    font-size: 28px;
    letter-spacing: 1px;
    color: #ff4c4c;
    text-shadow: 0 0 5px #ff0000;
  }

  .input-group {
    margin-bottom: 20px;
    display: flex;
    flex-direction: column;
  }

  .input-group label {
    margin-bottom: 8px;
    font-weight: 500;
    font-size: 14px;
    color: #f08080;
  }

  .input-group input.tb {
    padding: 12px 15px;
    font-size: 16px;
    border: none;
    border-radius: 8px;
    outline: none;
    transition: box-shadow 0.3s ease;
    background-color: rgba(255 255 255 / 0.9);
    color: #222;
  }

  .input-group input.tb:focus {
    box-shadow: 0 0 8px 3px #ff4c4c;
    background-color: #fff;
  }

  #button {
    width: 100%;
    padding: 14px;
    font-size: 18px;
    font-weight: 600;
    background-color: #b22222;
    border: none;
    border-radius: 10px;
    cursor: pointer;
    color: #fff;
    transition: background-color 0.3s ease;
  }

  #button:hover {
    background-color: #800000;
  }

  .error-message {
    margin-top: 15px;
    color: #ff6b6b;
    font-weight: 500;
    text-align: center;
    text-shadow: 0 0 2px #ff0000;
  }
</style>
</head>
<body>
  <div class="main-container">
    <div class="form-container">
      <form method="POST" novalidate>
        <h2 id="login">Login</h2>
        <div class="input-group">
          <label for="admin_id">Admin ID</label>
          <input class="tb" type="text" name="admin_id" id="admin_id" required />
        </div>
        <div class="input-group">
          <label for="admin_password">Password</label>
          <input class="tb" type="password" name="admin_password" id="admin_password" required />
        </div>
        <input id="button" type="submit" value="Login" />
        <?php if($error): ?>
          <p class="error-message"><?= htmlspecialchars($error) ?></p>
        <?php endif; ?>
      </form>
    </div>
  </div>
</body>
</html>
