<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

require 'config/database.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $email = $_POST['email'];
    $password = $_POST['password'];

    $sql = "SELECT * FROM utilisateurs WHERE email = ?";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([$email]);

    $utilisateur = $stmt->fetch(PDO::FETCH_ASSOC);

    if ($utilisateur && password_verify($password, $utilisateur['mot_de_passe'])) {
        $_SESSION['user_id'] = $utilisateur['id'];
        $_SESSION['user_nom'] = $utilisateur['nom'];
        $_SESSION['user_prenom'] = $utilisateur['prenom'];
        $_SESSION['user_role'] = $utilisateur['role'];

        if ($utilisateur['role'] === 'admin') {
            header("Location: admin/dashboard.php");
            exit();
        } else {
            header("Location: dashboard.php");
            exit();
        }
    } else {
        echo "Email ou mot de passe incorrect.";
    }
}
?>