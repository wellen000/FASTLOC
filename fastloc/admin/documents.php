<?php
require 'auth_admin.php';
require '../config/database.php';
include '../includes/header.php';
include '../includes/nav.php';

$sql = "SELECT documents.*, utilisateurs.nom, utilisateurs.prenom, utilisateurs.email
        FROM documents
        INNER JOIN utilisateurs ON documents.utilisateur_id = utilisateurs.id
        ORDER BY documents.date_upload DESC";

$stmt = $pdo->query($sql);
$documents = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<h1>Documents des clients</h1>

<?php if (count($documents) > 0): ?>
    <?php foreach ($documents as $document): ?>
        <div style="border:1px solid #ccc; padding:15px; margin-bottom:15px; background:#fff;">
            <h2><?php echo htmlspecialchars(ucfirst($document['type_document'])); ?></h2>
            <p><strong>Client :</strong> <?php echo htmlspecialchars($document['prenom'] . ' ' . $document['nom']); ?></p>
            <p><strong>Email :</strong> <?php echo htmlspecialchars($document['email']); ?></p>
            <p><strong>Statut :</strong> <?php echo htmlspecialchars($document['statut']); ?></p>
            <p><strong>Fichier :</strong> <a href="/fastloc/<?php echo htmlspecialchars($document['fichier']); ?>" target="_blank">Voir le document</a></p>
        </div>
    <?php endforeach; ?>
<?php else: ?>
    <p>Aucun document trouvé.</p>
<?php endif; ?>

<?php include '../includes/footer.php'; ?>