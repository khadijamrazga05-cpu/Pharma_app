<?php
session_start();
require 'db.php';

$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $username = $_POST['username'] ?? '';
  $password = $_POST['password'] ?? '';

  $stmt = $pdo->prepare('SELECT id, password FROM users WHERE username = ? LIMIT 1');
  $stmt->execute([$username]);
  $user = $stmt->fetch();

  if ($user && password_verify($password, $user['password'])) {
    session_regenerate_id(true);
    $_SESSION['user_id'] = $user['id'];
    $_SESSION['username'] = $username;
    header('Location: index.php');
    exit;
  } else {
    $error = 'Identifiants invalides.';
  }
}
?>
<!DOCTYPE html>
<html lang="fr">

<head>
  <meta charset="utf-8">
  <title>Connexion</title>
  <style>
    /* 🌈 Arrière-plan */
    body.login {
      font-family: 'Poppins', sans-serif;
      margin: 0;
      padding: 0;
      height: 100vh;
      background-image:
        linear-gradient(rgba(255, 255, 255, 0.7), rgba(200, 230, 230, 0.7)),
        url("assets/images/image-bk.png");
      display: flex;
      justify-content: center;
      align-items: center;
    }

    /* 🧱 Boîte du formulaire */
    .login-box {
      background: white;
      padding: 40px 45px;
      border-radius: 15px;
      box-shadow: 0 5px 20px rgba(0, 0, 0, 0.1);
      width: 350px;
      text-align: center;
      animation: fadeIn 0.8s ease-out;
    }

    h1 {
      margin-bottom: 25px;
      color: rgba(0, 122, 204, 0.9);
      font-size: 26px;
      letter-spacing: 1px;
    }

    label {
      display: block;
      text-align: left;
      color: black;
      font-weight: 500;
      margin-bottom: 10px;
    }

    input[type="text"],
    input[type="password"] {
      width: 100%;
      padding: 10px 12px;
      margin-bottom: 20px;
      border: 1px solid gray #ccc;
      border-radius: 8px;
      font-size: 15px;
      outline: none;
      transition: 0.3s;
      border-width: 1px;
    }

    input:focus {
      border-color: #007bff;
      box-shadow: 0 0 5px rgba(0, 123, 255, 0.4);
    }

    button {
      border-width: 1px;
      width: 100%;
      padding: 10px;
      border: none;
      border-radius: 8px;
      background: rgba(0, 122, 204, 0.9);
      color: white;
      font-size: 15px;
      cursor: pointer;
      transition: 0.3s;
      outline: none;
    }

    button:hover {
      background: rgba(0, 122, 204, 0.9);
      transform: scale(1.03);
    }

    /* 🧠 Message d’erreur */
    .error {
      color: #e63946;
      background: #ffe8e8;
      padding: 8px;
      border-radius: 6px;
      margin-bottom: 15px;
      font-size: 14px;
    }

    /* ✨ Animation d’apparition */
    @keyframes fadeIn {
      from {
        opacity: 0;
        transform: translateY(-10px);
      }

      to {
        opacity: 1;
        transform: translateY(0);
      }
    }
  </style>
</head>

<body class="login">
  <div class="login-box">
    <h1>Connexion</h1>
    <?php if ($error): ?>
      <div class="error"><?= htmlspecialchars($error) ?></div>
    <?php endif; ?>
    <form method="post" action="login.php">
      <label>Utilisateur</label>
      <input type="text" name="username" required>

      <label>Mot de passe</label>
      <input type="password" name="password" required>

      <button type="submit">Se connecter</button>
    </form>
  </div>
</body>

</html>