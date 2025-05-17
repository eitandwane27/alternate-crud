<?php
session_start();
include 'db-login.php';

$error = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $patient_id = trim($_POST['patient__id']);
    $password = $_POST['password'];

    if ($patient_id === "" || $password === "") {
        $error = "Please fill in all fields.";
    } else {
        $stmt = $conn->prepare("SELECT * FROM users WHERE BINARY patient__id = ?");
        $stmt->bind_param("s", $patient_id);
        $stmt->execute();
        $result = $stmt->get_result();

        if ($result->num_rows === 1) {
            $user = $result->fetch_assoc();
            if (password_verify($password, $user['password'])) {
                $_SESSION['patient__id'] = $patient_id;
                $_SESSION['patient_name'] = $user['patient_name'];
                $_SESSION['id'] = $user['id'];
                header("Location: pasok.php");
                exit();
            } else {
                $error = "Invalid password.";
            }
        } else {
            $error = "User not found.";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>Patient Login</title>

  <!-- Google Fonts -->
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600;700&display=swap" rel="stylesheet" />

  <style>
    /* Reset and base */
    *, *::before, *::after {
      margin: 0;
      padding: 0;
      box-sizing: border-box;
      font-family: 'Poppins', sans-serif;
    }
    body {
      background: linear-gradient(135deg, #0d0d0d 0%, #1a1a1a 100%);
      color: #e0e0e0;
      min-height: 100vh;
      display: flex;
      justify-content: center;
      align-items: center;
      padding: 2rem 1rem;
      overflow-y: auto;
    }
    .main-container {
      background: rgba(26, 26, 26, 0.75);
      backdrop-filter: saturate(180%) blur(12px);
      padding: 3rem 2.5rem;
      border-radius: 20px;
      border: 1.5px solid rgba(229, 57, 53, 0.25);
      box-shadow: 0 16px 32px rgba(229, 57, 53, 0.15);
      max-width: 420px;
      width: 100%;
      text-align: center;
    }
    img {
      max-width: 180px;
      margin-bottom: 1.5rem;
      user-select: none;
      pointer-events: none;
    }
    form h2 {
      font-weight: 800;
      font-size: 2.5rem;
      color: #f44336;
      margin-bottom: 1.8rem;
      text-shadow: 0 0 10px rgba(229, 57, 53, 0.4);
    }
    .input-group {
      margin-bottom: 1.6rem;
      text-align: left;
    }
    label {
      display: block;
      font-weight: 600;
      margin-bottom: 0.4rem;
      color: #bbb;
    }
    input[type="text"],
    input[type="password"] {
      width: 100%;
      padding: 0.9rem 1.2rem;
      border-radius: 10px;
      border: 1.5px solid #444;
      background: #0d0d0d;
      color: #eee;
      font-size: 1rem;
      transition: border-color 0.3s ease, box-shadow 0.3s ease;
    }
    input[type="text"]:focus,
    input[type="password"]:focus {
      border-color: #e53935;
      box-shadow: 0 0 8px rgba(229, 57, 53, 0.5);
      outline: none;
    }
    #button {
      background: linear-gradient(135deg, #e53935, #c62828);
      color: white;
      font-weight: 700;
      padding: 0.85rem 0;
      width: 100%;
      border-radius: 32px;
      border: 2px solid transparent; /* reserve space to avoid layout shift */
      font-size: 1.2rem;
      cursor: pointer;
      box-shadow: 0 8px 22px rgba(229, 57, 53, 0.6);
      transition: background 0.3s ease, box-shadow 0.3s ease, border-color 0.3s ease;
      user-select: none;
    }
    #button:hover,
    #button:focus-visible {
      background: transparent;
      color: #e53935;
      border-color: #e53935; /* border appears but no size jump */
      box-shadow: 0 8px 32px rgba(229, 57, 53, 0.9);
      outline-offset: 2px;
    }
    .error-message {
      margin-top: 1.2rem;
      font-weight: 600;
      color: #ff6b6b;
      min-height: 1.3rem;
      user-select: none;
    }
  </style>
</head>
<body>
  <div class="main-container" role="main" aria-label="Patient login form">
    <img src="pics/cfaaa2b2-6d00-4776-8998-9a0f254d532b-removebg-preview.png" alt="Hospital Logo" />
    <form method="POST" novalidate>
      <h2>Login</h2>
      <div class="input-group">
        <label for="patient__id">Patient ID</label>
        <input
          id="patient__id"
          type="text"
          name="patient__id"
          required
          autocomplete="username"
          aria-describedby="patientIdHelp"
        />
      </div>
      <div class="input-group">
        <label for="password">Password</label>
        <input
          id="password"
          type="password"
          name="password"
          required
          autocomplete="current-password"
          aria-describedby="passwordHelp"
        />
      </div>
      <input id="button" type="submit" value="Login" />
      <p class="error-message" role="alert" aria-live="assertive"><?= htmlspecialchars($error) ?></p>
    </form>
  </div>
</body>
</html>
