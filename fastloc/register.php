<?php include 'includes/header.php'; ?>
<?php include 'includes/nav.php'; ?>

<h2>Inscription</h2>

<form action="register_action.php" method="POST">

<label>Nom</label>
<input type="text" name="nom" required>

<label>Prénom</label>
<input type="text" name="prenom" required>

<label>Email</label>
<input type="email" name="email" required>

<label>Téléphone</label>
<input type="text" name="telephone">

<label>Mot de passe</label>
<input type="password" name="password" required>

<button type="submit">Créer mon compte</button>

</form>

<?php include 'includes/footer.php'; ?>