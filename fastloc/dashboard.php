<?php require 'includes/auth.php'; ?>
<?php include 'includes/header.php'; ?>
<?php include 'includes/nav.php'; ?>

<h1>Tableau de bord</h1>

<p>Bienvenue <?php echo htmlspecialchars($_SESSION['user_prenom'] . " " . $_SESSION['user_nom']); ?>.</p>

<h2>Mon espace client</h2>

<ul>
    <li><a href="profil.php">Voir mon profil</a></li>
    <li><a href="vehicules.php">Voir les véhicules</a></li>
    <li><a href="upload_documents.php">Déposer mes documents</a></li>
    <li><a href="mes_reservations.php">Mes réservations</a></li>
    <li><a href="logout.php">Se déconnecter</a></li>
</ul>

<?php include 'includes/footer.php'; ?>