<?php include 'includes/header.php'; ?>
<?php include 'includes/nav.php'; ?>

<h2>Connexion</h2>

<form action="login_action.php" method="POST">
    <label>Email</label>
    <input type="email" name="email" required>

    <label>Mot de passe</label>
    <input type="password" name="password" required>

    <button type="submit">Se connecter</button>
</form>

<?php include 'includes/footer.php'; ?>