  <?php
require 'includes/auth.php';
require 'config/database.php';

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

if (!isset($_SESSION['panier'])) {
    include 'includes/header.php';
    include 'includes/nav.php';
    echo "<p>Votre panier est vide.</p>";
    include 'includes/footer.php';
    exit();
}

$panier = $_SESSION['panier'];
$message = "";
$error = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $nom_carte = trim($_POST['nom_carte']);
    $numero_carte = trim($_POST['numero_carte']);
    $expiration = trim($_POST['expiration']);
    $cvv = trim($_POST['cvv']);

    if (empty($nom_carte) || empty($numero_carte) || empty($expiration) || empty($cvv)) {
        $error = "Veuillez remplir les informations de paiement.";
    } else {
        $sqlDoc = "INSERT INTO documents (utilisateur_id, type_document, fichier, statut) VALUES (?, ?, ?, 'en_attente')";
        $stmtDoc = $pdo->prepare($sqlDoc);
        $stmtDoc->execute([$_SESSION['user_id'], 'permis', $panier['permis_path']]);
        $stmtDoc->execute([$_SESSION['user_id'], 'justificatif', $panier['justif_path']]);

        $sqlReservation = "INSERT INTO reservations (utilisateur_id, vehicule_id, date_debut, date_fin, nb_jours, montant_total, statut)
                           VALUES (?, ?, ?, ?, ?, ?, 'confirmee')";
        $stmtReservation = $pdo->prepare($sqlReservation);
        $stmtReservation->execute([
            $_SESSION['user_id'],
            $panier['vehicule_id'],
            $panier['date_debut'],
            $panier['date_fin'],
            $panier['nb_jours'],
            $panier['montant_total']
        ]);

        $reservation_id = $pdo->lastInsertId();

        $sqlPaiement = "INSERT INTO paiements (utilisateur_id, reservation_id, nom_carte, numero_carte, expiration, cvv, montant, statut)
                        VALUES (?, ?, ?, ?, ?, ?, ?, 'accepte')";
        $stmtPaiement = $pdo->prepare($sqlPaiement);
        $stmtPaiement->execute([
            $_SESSION['user_id'],
            $reservation_id,
            $nom_carte,
            $numero_carte,
            $expiration,
            $cvv,
            $panier['montant_total']
        ]);

        $message = "Paiement accepté et réservation confirmée.";
        unset($_SESSION['panier']);
    }
}

include 'includes/header.php';
include 'includes/nav.php';
?>

<h1>Paiement</h1>

<?php if (!empty($message)): ?>
    <p style="color:green;"><strong><?php echo htmlspecialchars($message); ?></strong></p>
    <p><a href="mes_reservations.php">Voir mes réservations</a></p>
<?php else: ?>

    <h2>Résumé du panier</h2>
    <p><strong>Véhicule :</strong> <?php echo htmlspecialchars($panier['vehicule_nom']); ?></p>
    <p><strong>Date de début :</strong> <?php echo htmlspecialchars($panier['date_debut']); ?></p>
    <p><strong>Date de fin :</strong> <?php echo htmlspecialchars($panier['date_fin']); ?></p>
    <p><strong>Nombre de jours :</strong> <?php echo htmlspecialchars($panier['nb_jours']); ?></p>
    <p><strong>Montant total :</strong> <?php echo htmlspecialchars($panier['montant_total']); ?> €</p>

    <?php if (!empty($error)): ?>
        <p style="color:red;"><strong><?php echo htmlspecialchars($error); ?></strong></p>
    <?php endif; ?>

    <form action="paiement.php" method="POST">
        <label>Nom du porteur</label>
        <input type="text" name="nom_carte" required>

        <label>Numéro de carte</label>
        <input type="text" name="numero_carte" maxlength="19" required>

        <label>Date d'expiration</label>
        <input type="text" name="expiration" placeholder="MM/AA" required>

        <label>CVV</label>
        <input type="text" name="cvv" maxlength="4" required>

        <button type="submit">Payer maintenant</button>
    </form>

<?php endif; ?>

<?php include 'includes/footer.php'; ?>