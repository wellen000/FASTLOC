<?php
require 'auth_admin.php';
require '../config/database.php';
include '../includes/header.php';
include '../includes/nav.php';

$sql = "SELECT reservations.*, utilisateurs.nom, utilisateurs.prenom, utilisateurs.email, vehicules.marque, vehicules.modele
        FROM reservations
        INNER JOIN utilisateurs ON reservations.utilisateur_id = utilisateurs.id
        INNER JOIN vehicules ON reservations.vehicule_id = vehicules.id
        ORDER BY reservations.date_creation DESC";

$stmt = $pdo->query($sql);
$reservations = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<h1>Réservations clients</h1>

<?php if (count($reservations) > 0): ?>
    <?php foreach ($reservations as $reservation): ?>
        <div style="border:1px solid #ccc; padding:15px; margin-bottom:15px; background:#fff;">
            <h2><?php echo htmlspecialchars($reservation['marque'] . ' ' . $reservation['modele']); ?></h2>
            <p><strong>Client :</strong> <?php echo htmlspecialchars($reservation['prenom'] . ' ' . $reservation['nom']); ?></p>
            <p><strong>Email :</strong> <?php echo htmlspecialchars($reservation['email']); ?></p>
            <p><strong>Date de début :</strong> <?php echo htmlspecialchars($reservation['date_debut']); ?></p>
            <p><strong>Date de fin :</strong> <?php echo htmlspecialchars($reservation['date_fin']); ?></p>
            <p><strong>Nombre de jours :</strong> <?php echo htmlspecialchars($reservation['nb_jours']); ?></p>
            <p><strong>Montant total :</strong> <?php echo htmlspecialchars($reservation['montant_total']); ?> €</p>
            <p><strong>Statut :</strong> <?php echo htmlspecialchars($reservation['statut']); ?></p>
        </div>
    <?php endforeach; ?>
<?php else: ?>
    <p>Aucune réservation trouvée.</p>
<?php endif; ?>

<?php include '../includes/footer.php'; ?>