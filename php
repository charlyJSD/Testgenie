<?php
// Exemple de formulaire PHP simple : Formulaire de connexion

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = htmlspecialchars($_POST['username']);
    $password = htmlspecialchars($_POST['password']);
    // Ici, vous pouvez ajouter la logique de vérification (par exemple, contre une base de données)
    // Pour cet exemple, on simule une vérification simple
    if ($username == "admin" && $password == "password") {
        echo "<p>Connexion réussie ! Bienvenue, $username.</p>";
    } else {
        echo "<p>Nom d'utilisateur ou mot de passe incorrect.</p>";
    }
} else {
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Formulaire de Connexion</title>
    <link rel="stylesheet" href="styles.css">
</head>
<body>
    <header>
        <h1>Connexion</h1>
        <nav>
            <a href="index.html">Retour à l'accueil</a>
        </nav>
    </header>
    <main>
        <form method="post" action="">
            <label for="username">Nom d'utilisateur :</label>
            <input type="text" id="username" name="username" required><br><br>
            
            <label for="password">Mot de passe :</label>
            <input type="password" id="password" name="password" required><br><br>
            
            <input type="submit" value="Se connecter">
        </form>
    </main>
</body>
</html>
<?php
}
?>
