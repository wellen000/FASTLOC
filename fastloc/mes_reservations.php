<?php
require 'includes/auth.php';
require 'config/database.php';
include 'includes/header.php';
include 'includes/nav.php';

$sql = "SELECT reservations.*, vehicules.marque, vehicules.modele
        FROM reservations
        INNER JOIN vehicules ON reservations.vehicule_id = vehicules.id
        WHERE reservations.utilisateur_id = ?
        ORDER BY reservations.date_creation DESC";

$stmt = $pdo->prepare($sql);
$stmt->execute([$_SESSION['user_id']]);
$reservations = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<h1>Mes réservations</h1>

<?php if (count($reservations) > 0): ?>
    <?php foreach ($reservations as $reservation): ?>
        <div style="border:1px solid #ccc; padding:15px; margin-bottom:15px; background:#fff;">
            <h2><?php echo htmlspecialchars($reservation['marque'] . ' ' . $reservation['modele']); ?></h2>
            <p><strong>Date de début :</strong> <?php echo htmlspecialchars($reservation['date_debut']); ?></p>
            <p><strong>Date de fin :</strong> <?php echo htmlspecialchars($reservation['date_fin']); ?></p>
            <p><strong>Nombre de jours :</strong> <?php echo htmlspecialchars($reservation['nb_jours']); ?></p>
            <p><strong>Montant total :</strong> <?php echo htmlspecialchars($reservation['montant_total']); ?> €</p>
            <p><strong>Statut :</strong> <?php echo htmlspecialchars($reservation['statut']); ?></p>
        </div>
    <?php endforeach; ?>
<?php else: ?>
    <p>Vous n'avez aucune réservation pour le moment.</p>
<?php endif; ?>

<?php include 'includes/footer.php'; ?>