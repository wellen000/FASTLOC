<?php
require 'config/database.php';
include 'includes/header.php';
include 'includes/nav.php';

$sql = "SELECT * FROM vehicules ORDER BY marque ASC, modele ASC";
$stmt = $pdo->query($sql);
$vehicules = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<h1>Nos véhicules</h1>
<p>Découvrez notre sélection de voitures sportives, premium et de luxe.</p>

<?php if (count($vehicules) > 0): ?>
    <?php foreach ($vehicules as $vehicule): ?>
        <div style="border:1px solid #ccc; padding:15px; margin-bottom:15px; background:#fff;">
            <h2><?php echo htmlspecialchars($vehicule['marque'] . ' ' . $vehicule['modele']); ?></h2>

            <p><strong>Année :</strong> <?php echo htmlspecialchars($vehicule['annee']); ?></p>
            <p><strong>Carburant :</strong> <?php echo htmlspecialchars($vehicule['carburant']); ?></p>
            <p><strong>Transmission :</strong> <?php echo htmlspecialchars($vehicule['transmission']); ?></p>
            <p><strong>Prix par jour :</strong> <?php echo htmlspecialchars($vehicule['prix_jour']); ?> €</p>
            <p><strong>Disponibilité :</strong> <?php echo htmlspecialchars($vehicule['disponibilite']); ?></p>
            <p><strong>Description :</strong> <?php echo htmlspecialchars($vehicule['description']); ?></p>

            <p>
                <a href="vehicule_details.php?id=<?php echo $vehicule['id']; ?>">Voir détails</a>
            </p>
        </div>
    <?php endforeach; ?>
<?php else: ?>
    <p>Aucun véhicule disponible pour le moment.</p>
<?php endif; ?>

<?php include 'includes/footer.php'; ?>