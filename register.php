<?php
session_start();
require_once 'config.php';

if(isset($_POST['register'])){
    $username = htmlspecialchars(trim($_POST['username']));
    $email = trim($_POST['email']);
    $password = htmlspecialchars($_POST['password']);
    $confirm = htmlspecialchars($_POST['confirm']);
}

// Vérifier que les MDP sont identiques

// if (strlen($password) > 14
// || !preg_match('/[A-Z]/', $password)
// || !preg_match('/[a-a]/', $password)
// || !preg_match('/[0-9]/', $password)
// || !preg_match('/[\W]/', $password){
// $_SESSION['error'] = "Le mot de passe doit être supérieur et"
// }

    if($password !== $confirm){
        $_SESSION['error'] = "Les mots de passe ne sont pas identique";
    } else {

        // Vérifier si l'utilisateur esr déjà existant dans la database
        $check = $pdo->prepare("SELECT * FROM users WHERE username = ? OR email = ?");
        $check->execute([$username, $email]);

        if($check->rowCount() > 0) {
            $_SESSION['error'] = "Nom d'utilisateur ou email déjà associé à un compte.";
        } else {
            $hashed = password_hash($password, PASSWORD_DEFAULT);

            // Insert dans la base de donnée

            $stmt = $pdo->prepare("INSERT INTO users (username, email, password) VALUES (?,?,?)");
            $stmt->execute([$username, $email, $hashed]);

            $_SESSION['error'] = "Bravo, vous pouvez vous connecté";
            header("Location: index.php");
        }

    }
?>

<html lang="fr">
    <head>
        <title>Inscription</title>
        <link rel="stylesheet" href="style.css">

    </head>
    <body>
        <div>
            <form action="register.php" method="post">
                <input type="text" name="username" placeholder="Nom d'utilisateur">
                <input type="email" name="email" placeholder="mail@mail.mail">
                <input type="password" name="password" placeholder="Mot de passe">
                <input type="password" name="confirm" placeholder="Confirmer votre mot de passe">
                <button type="submit" name="register">S'inscrire</button>
            </form>
            <p>Déjà un compte <a href="index.php">Se Connecter</a></p>
        </div>
    </body>
</html>