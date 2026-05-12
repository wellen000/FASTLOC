<?php
require 'includes/auth.php';
require 'config/database.php';

$message = "";
$error = "";

if (!isset($_GET['id']) || empty($_GET['id'])) {
    include 'includes/header.php';
    include 'includes/nav.php';
    echo "<p>Véhicule introuvable.</p>";
    include 'includes/footer.php';
    exit();
}

$vehicule_id = (int) $_GET['id'];

$sqlVehicule = "SELECT * FROM vehicules WHERE id = ?";
$stmtVehicule = $pdo->prepare($sqlVehicule);
$stmtVehicule->execute([$vehicule_id]);
$vehicule = $stmtVehicule->fetch(PDO::FETCH_ASSOC);

if (!$vehicule) {
    include 'includes/header.php';
    include 'includes/nav.php';
    echo "<p>Véhicule non trouvé.</p>";
    include 'includes/footer.php';
    exit();
}

$sqlUser = "SELECT * FROM utilisateurs WHERE id = ?";
$stmtUser = $pdo->prepare($sqlUser);
$stmtUser->execute([$_SESSION['user_id']]);
$user = $stmtUser->fetch(PDO::FETCH_ASSOC);

if ($_SERVER["REQUEST_METHOD"] === "POST" && $vehicule['disponibilite'] === 'disponible') {
    $nom = trim($_POST['nom']);
    $prenom = trim($_POST['prenom']);
    $email = trim($_POST['email']);
    $telephone = trim($_POST['telephone']);
    $date_debut = $_POST['date_debut'];
    $date_fin = $_POST['date_fin'];

    if (
        empty($nom) || empty($prenom) || empty($email) || empty($telephone) ||
        empty($date_debut) || empty($date_fin)
    ) {
        $error = "Veuillez remplir tous les champs.";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = "Veuillez entrer un email valide.";
    } elseif ($date_fin < $date_debut) {
        $error = "La date de fin doit être après la date de début.";
    } elseif (!isset($_FILES['permis']) || $_FILES['permis']['error'] !== 0) {
        $error = "Veuillez ajouter votre permis.";
    } elseif (!isset($_FILES['justificatif']) || $_FILES['justificatif']['error'] !== 0) {
        $error = "Veuillez ajouter votre justificatif de domicile.";
    } else {
        $allowedExtensions = ['jpg', 'jpeg', 'png', 'pdf', 'webp'];

        $permisName = $_FILES['permis']['name'];
        $permisTmp = $_FILES['permis']['tmp_name'];
        $permisExt = strtolower(pathinfo($permisName, PATHINFO_EXTENSION));

        $justifName = $_FILES['justificatif']['name'];
        $justifTmp = $_FILES['justificatif']['tmp_name'];
        $justifExt = strtolower(pathinfo($justifName, PATHINFO_EXTENSION));

        if (!in_array($permisExt, $allowedExtensions)) {
            $error = "Format de fichier du permis non autorisé.";
        } elseif (!in_array($justifExt, $allowedExtensions)) {
            $error = "Format de fichier du justificatif non autorisé.";
        } else {
            $debut = new DateTime($date_debut);
            $fin = new DateTime($date_fin);
            $interval = $debut->diff($fin);
            $nb_jours = $interval->days + 1;
            $montant_total = $nb_jours * $vehicule['prix_jour'];

            $permisNewName = "permis_" . $_SESSION['user_id'] . "_" . time() . "." . $permisExt;
            $justifNewName = "justificatif_" . $_SESSION['user_id'] . "_" . time() . "." . $justifExt;

            $permisPath = "uploads/permis/" . $permisNewName;
            $justifPath = "uploads/justificatifs/" . $justifNewName;

            if (move_uploaded_file($permisTmp, $permisPath) && move_uploaded_file($justifTmp, $justifPath)) {
                $sqlUpdateUser = "UPDATE utilisateurs SET nom = ?, prenom = ?, email = ?, telephone = ? WHERE id = ?";
                $stmtUpdateUser = $pdo->prepare($sqlUpdateUser);
                $stmtUpdateUser->execute([$nom, $prenom, $email, $telephone, $_SESSION['user_id']]);

                $_SESSION['user_nom'] = $nom;
                $_SESSION['user_prenom'] = $prenom;

                $sqlDoc = "INSERT INTO documents (utilisateur_id, type_document, fichier, statut) VALUES (?, ?, ?, 'en_attente')";
                $stmtDoc = $pdo->prepare($sqlDoc);

                $stmtDoc->execute([$_SESSION['user_id'], 'permis', $permisPath]);
                $stmtDoc->execute([$_SESSION['user_id'], 'justificatif', $justifPath]);

                $sqlReservation = "INSERT INTO reservations (utilisateur_id, vehicule_id, date_debut, date_fin, nb_jours, montant_total, statut)
                                   VALUES (?, ?, ?, ?, ?, ?, 'en_attente')";
                $stmtReservation = $pdo->prepare($sqlReservation);
                $stmtReservation->execute([
                    $_SESSION['user_id'],
                    $vehicule['id'],
                    $date_debut,
                    $date_fin,
                    $nb_jours,
                    $montant_total
                ]);

                $message = "Réservation enregistrée avec succès. Vos documents ont bien été envoyés.";
            } else {
                $error = "Erreur lors de l'envoi des fichiers.";
            }
        }
    }
}

include 'includes/header.php';
include 'includes/nav.php';
?>

<h1>Réserver un véhicule</h1>

<h2><?php echo htmlspecialchars($vehicule['marque'] . ' ' . $vehicule['modele']); ?></h2>
<p><strong>Prix par jour :</strong> <?php echo htmlspecialchars($vehicule['prix_jour']); ?> €</p>
<p><strong>Disponibilité :</strong> <?php echo htmlspecialchars($vehicule['disponibilite']); ?></p>

<?php if (!empty($error)): ?>
    <p style="color:red;"><strong><?php echo htmlspecialchars($error); ?></strong></p>
<?php endif; ?>

<?php if (!empty($message)): ?>
    <p style="color:green;"><strong><?php echo htmlspecialchars($message); ?></strong></p>
    <p><a href="mes_reservations.php">Voir mes réservations</a></p>
<?php endif; ?>

<?php if ($vehicule['disponibilite'] !== 'disponible'): ?>
    <p>Ce véhicule n'est pas disponible actuellement.</p>
<?php else: ?>
    <form action="reservation.php?id=<?php echo $vehicule['id']; ?>" method="POST" enctype="multipart/form-data">
        <label>Nom</label>
        <input type="text" name="nom" value="<?php echo htmlspecialchars($user['nom'] ?? ''); ?>" required>

        <label>Prénom</label>
        <input type="text" name="prenom" value="<?php echo htmlspecialchars($user['prenom'] ?? ''); ?>" required>

        <label>Email</label>
        <input type="email" name="email" value="<?php echo htmlspecialchars($user['email'] ?? ''); ?>" required>

        <label>Numéro de téléphone</label>
        <input type="text" name="telephone" value="<?php echo htmlspecialchars($user['telephone'] ?? ''); ?>" required>

        <label>Date de début</label>
        <input type="date" name="date_debut" required>

        <label>Date de fin</label>
        <input type="date" name="date_fin" required>

        <label>Permis de conduire</label>
        <input type="file" name="permis" accept=".jpg,.jpeg,.png,.pdf,.webp" required>

        <label>Justificatif de domicile / facture</label>
        <input type="file" name="justificatif" accept=".jpg,.jpeg,.png,.pdf,.webp" required>

        <button type="submit">Confirmer la réservation</button>
    </form>
<?php endif; ?>

<p>
    <a href="vehicule_details.php?id=<?php echo $vehicule['id']; ?>">Retour au véhicule</a>
</p>

<?php include 'includes/footer.php'; ?>