<?php

require 'config/database.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $nom = $_POST['nom'];
    $prenom = $_POST['prenom'];
    $email = $_POST['email'];
    $telephone = $_POST['telephone'];
    $password = $_POST['password'];

    // hash du mot de passe
    $password_hash = password_hash($password, PASSWORD_DEFAULT);

    $sql = "INSERT INTO utilisateurs 
            (nom, prenom, email, telephone, mot_de_passe) 
            VALUES (?, ?, ?, ?, ?)";

    $stmt = $pdo->prepare($sql);

    $stmt->execute([
        $nom,
        $prenom,
        $email,
        $telephone,
        $password_hash
    ]);

    header("Location: login.php");
    exit();

}
?>