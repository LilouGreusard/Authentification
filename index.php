<?php
session_start();
require_once 'config.php';

if(isset($_POST['login'])) {
    $username = htmlspecialchars((trim($_POST['username'])));
    $password = $_POST['password'];

    $stmt = $pdo->prepare("SELECT * FROM users where username = ?");
    $stmt->execute([$username]);
    $user = $stmt->fetch();

    if($user && password_verify($password, $user['password'])){
        $_SESSION['user'] = $user['username'];
        header("Location: dashboard.php");
        exit;
    } else {
        $_SESSION['error'] = "les id ne sont pas correct";
        }
}
?>

<html lang="fr">
    <head>
        <title>Connexion</title>
        <link rel="stylesheet" href="style.css">

    </head>
    <body>
        <div>
            <form action="" method="post">
                <input type="text" name="username" placeholder="Nom d'utilisateur">
                <input type="password" name="password" placeholder="Mot de passe">
                <button type="submit" name="login">Se Connecter</button>
            </form>
            <p>Pas encore de compte <a href="register.php">Inscription</a></p>
        </div>
    </body>
</html>