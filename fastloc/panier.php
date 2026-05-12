<?php
require 'config/database.php';
include 'includes/header.php';
include 'includes/nav.php';

if (!isset($_GET['id']) || empty($_GET['id'])) {
    echo "<p>Véhicule introuvable.</p>";
    include 'includes/footer.php';
    exit();
}

$id = $_GET['id'];

$sql = "SELECT * FROM vehicules WHERE id = ?";
$stmt = $pdo->prepare($sql);
$stmt->execute([$id]);
$vehicule = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$vehicule) {
    echo "<p>Véhicule non trouvé.</p>";
    include 'includes/footer.php';
    exit();
}
?>

<h1><?php echo htmlspecialchars($vehicule['marque'] . ' ' . $vehicule['modele']); ?></h1>

<p><strong>Année :</strong> <?php echo htmlspecialchars($vehicule['annee']); ?></p>
<p><strong>Carburant :</strong> <?php echo htmlspecialchars($vehicule['carburant']); ?></p>
<p><strong>Transmission :</strong> <?php echo htmlspecialchars($vehicule['transmission']); ?></p>
<p><strong>Prix par jour :</strong> <?php echo htmlspecialchars($vehicule['prix_jour']); ?> €</p>
<p><strong>Disponibilité :</strong> <?php echo htmlspecialchars($vehicule['disponibilite']); ?></p>
<p><strong>Description :</strong> <?php echo htmlspecialchars($vehicule['description']); ?></p>

<?php if ($vehicule['disponibilite'] === 'disponible'): ?>
    <p>
        <a href="panier.php?id=<?php echo $vehicule['id']; ?>">Ajouter au panier</a>
    </p>
<?php else: ?>
    <p>Ce véhicule n'est pas disponible actuellement.</p>
<?php endif; ?>

<p><a href="vehicules.php">Retour à la liste des véhicules</a></p>

<?php include 'includes/footer.php'; ?>