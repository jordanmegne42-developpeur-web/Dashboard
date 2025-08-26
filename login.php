<?php
// Exemple simple de connexion admin
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = $_POST['username'];
    $password = $_POST['password'];

    // Identifiants par défaut
    $admin_user = "admin";
    $admin_pass = "1234";

    if ($username === $admin_user && $password === $admin_pass) {
        session_start();
        $_SESSION['admin'] = $username;
        header("Location: dashboard.php"); // redirection vers la page admin
        exit;
    } else {
        $error = "Identifiants incorrects ❌";
    }
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Connexion Admin</title>
  <style>
    /* Style général */
    body {
      margin: 0;
      padding: 0;
      font-family: "Segoe UI", sans-serif;
      background: linear-gradient(135deg, #3498db, #2c3e50);
      height: 100vh;
      display: flex;
      justify-content: center;
      align-items: center;
    }

    /* Conteneur */
    .login-container {
      background: #fff;
      padding: 40px 30px;
      border-radius: 12px;
      box-shadow: 0 5px 15px rgba(0,0,0,0.2);
      width: 100%;
      max-width: 350px;
      text-align: center;
    }

    /* Titre */
    .login-container h2 {
      margin-bottom: 20px;
      color: #2c3e50;
    }

    /* Message d'erreur */
    .error {
      color: #e74c3c;
      margin-bottom: 15px;
    }

    /* Champs */
    .input-group {
      margin-bottom: 15px;
      position: relative;
    }

    .input-group input {
      width: 100%;
      padding: 12px;
      border: 1px solid #ddd;
      border-radius: 8px;
      font-size: 14px;
      outline: none;
      transition: 0.3s;
    }

    .input-group input:focus {
      border-color: #3498db;
      box-shadow: 0 0 5px rgba(52,152,219,0.5);
    }

    /* Bouton */
    button {
      width: 100%;
      padding: 12px;
      background: #3498db;
      color: #fff;
      border: none;
      border-radius: 8px;
      font-size: 16px;
      cursor: pointer;
      transition: 0.3s ease;
    }

    button:hover {
      background: #2980b9;
    }
  </style>
</head>
<body>
  <div class="login-container">
    <h2>🔑 Connexion Admin</h2>
    <?php if(!empty($error)): ?>
        <p class="error"><?= $error ?></p>
    <?php endif; ?>
    <form method="POST" action="">
      <div class="input-group">
        <input type="text" name="username" placeholder="Nom d'utilisateur" required>
      </div>
      <div class="input-group">
        <input type="password" name="password" placeholder="Mot de passe" required>
      </div>
      <button type="submit">Se connecter</button>
    </form>
  </div>
</body>
</html>
