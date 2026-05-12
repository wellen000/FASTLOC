<?php
require 'includes/auth.php';
require 'config/database.php';

$sql = "SELECT nom, prenom, email, telephone, role, date_creation FROM utilisateurs WHERE id = ?";
$stmt = $pdo->prepare($sql);
$stmt->execute([$_SESSION['user_id']]);
$user = $stmt->fetch(PDO::FETCH_ASSOC);
?>

<?php include 'includes/header.php'; ?>
<?php include 'includes/nav.php'; ?>

<h1>Mon profil</h1>

<p><strong>Nom :</strong> <?php echo htmlspecialchars($user['nom']); ?></p>
<p><strong>Prénom :</strong> <?php echo htmlspecialchars($user['prenom']); ?></p>
<p><strong>Email :</strong> <?php echo htmlspecialchars($user['email']); ?></p>
<p><strong>Téléphone :</strong> <?php echo htmlspecialchars($user['telephone']); ?></p>
<p><strong>Rôle :</strong> <?php echo htmlspecialchars($user['role']); ?></p>
<p><strong>Compte créé le :</strong> <?php echo htmlspecialchars($user['date_creation']); ?></p>

<?php include 'includes/footer.php'; ?>