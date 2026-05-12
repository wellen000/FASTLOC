<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
?>

<nav>
    <a href="index.php">Accueil</a>
    <a href="register.php">Inscription</a>
    <a href="login.php">Connexion</a>
    <a href="vehicules.php">Véhicules</a>

    <?php if (isset($_SESSION['user_id'])): ?>
        <a href="dashboard.php">Dashboard</a>
        <a href="mes_reservations.php">Mes réservations</a>
        <a href="panier.php">Panier</a>
        <a href="logout.php">Déconnexion</a>
    <?php endif; ?>
</nav>
<hr>