<?php
require 'auth_admin.php';
include '../includes/header.php';
include '../includes/nav.php';
?>

<h1>Dashboard Administrateur</h1>

<p>Bienvenue dans l'espace administrateur.</p>

<ul>
    <li><a href="vehicules.php">Gérer les véhicules</a></li>
    <li><a href="reservations.php">Voir les réservations</a></li>
    <li><a href="documents.php">Voir les documents clients</a></li>
    <li><a href="/fastloc/logout.php">Se déconnecter</a></li>
</ul>

<?php include '../includes/footer.php'; ?>