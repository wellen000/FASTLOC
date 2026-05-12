<?php
require 'auth_admin.php';
require '../config/database.php';

$message = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $marque = trim($_POST['marque']);
    $modele = trim($_POST['modele']);
    $annee = (int) $_POST['annee'];
    $carburant = trim($_POST['carburant']);
    $transmission = trim($_POST['transmission']);
    $prix_jour = (float) $_POST['prix_jour'];
    $disponibilite = trim($_POST['disponibilite']);
    $description = trim($_POST['description']);

    if (
        !empty($marque) && !empty($modele) && !empty($annee) &&
        !empty($carburant) && !empty($transmission) &&
        !empty($prix_jour) && !empty($disponibilite)
    ) {
        $sqlInsert = "INSERT INTO vehicules (marque, modele, annee, carburant, transmission, prix_jour, disponibilite, description)
                      VALUES (?, ?, ?, ?, ?, ?, ?, ?)";
        $stmtInsert = $pdo->prepare($sqlInsert);
        $stmtInsert->execute([
            $marque,
            $modele,
            $annee,
            $carburant,
            $transmission,
            $prix_jour,
            $disponibilite,
            $description
        ]);

        $message = "Véhicule ajouté avec succès.";
    }
}

$sql = "SELECT * FROM vehicules ORDER BY date_creation DESC";
$stmt = $pdo->query($sql);
$vehicules = $stmt->fetchAll(PDO::FETCH_ASSOC);

include '../includes/header.php';
include '../includes/nav.php';
?>

<h1>Gestion des véhicules</h1>

<?php if (!empty($message)): ?>
    <p style="color:green;"><strong><?php echo htmlspecialchars($message); ?></strong></p>
<?php endif; ?>

<h2>Ajouter un véhicule</h2>

<form action="vehicules.php" method="POST">
    <label>Marque</label>
    <input type="text" name="marque" required>

    <label>Modèle</label>
    <input type="text" name="modele" required>

    <label>Année</label>
    <input type="number" name="annee" required>

    <label>Carburant</label>
    <input type="text" name="carburant" required>

    <label>Transmission</label>
    <input type="text" name="transmission" required>

    <label>Prix par jour</label>
    <input type="number" step="0.01" name="prix_jour" required>

    <label>Disponibilité</label>
    <select name="disponibilite" required>
        <option value="disponible">Disponible</option>
        <option value="indisponible">Indisponible</option>
    </select>

    <label>Description</label>
    <textarea name="description"></textarea>

    <button type="submit">Ajouter le véhicule</button>
</form>

<h2>Liste de la flotte</h2>

<?php if (count($vehicules) > 0): ?>
    <?php foreach ($vehicules as $vehicule): ?>
        <div style="border:1px solid #ccc; padding:15px; margin-bottom:15px; background:#fff;">
            <h3><?php echo htmlspecialchars($vehicule['marque'] . ' ' . $vehicule['modele']); ?></h3>
            <p><strong>Année :</strong> <?php echo htmlspecialchars($vehicule['annee']); ?></p>
            <p><strong>Carburant :</strong> <?php echo htmlspecialchars($vehicule['carburant']); ?></p>
            <p><strong>Transmission :</strong> <?php echo htmlspecialchars($vehicule['transmission']); ?></p>
            <p><strong>Prix/jour :</strong> <?php echo htmlspecialchars($vehicule['prix_jour']); ?> €</p>
            <p><strong>Disponibilité :</strong> <?php echo htmlspecialchars($vehicule['disponibilite']); ?></p>
            <p><strong>Description :</strong> <?php echo htmlspecialchars($vehicule['description']); ?></p>
        </div>
    <?php endforeach; ?>
<?php else: ?>
    <p>Aucun véhicule enregistré.</p>
<?php endif; ?>

<?php include '../includes/footer.php'; ?>