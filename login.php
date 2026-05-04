<?php
$host = "localhost";
$user = "root";
$pass = "";
$dbname = "magasin";

$idcom = new mysqli($host, $user, $pass, $dbname);

$error_msg = "";

if (isset($_POST['connexion'])) {
    $nom = $idcom->real_escape_string($_POST['nom']);
    $mail = $idcom->real_escape_string($_POST['mail']);

    $sql = "SELECT * FROM user WHERE nom = '$nom' AND mail = '$mail'";
    $result = $idcom->query($sql);

    if ($result->num_rows > 0) {
        // CORRECTION ICI : Redirection vers accueil.php
        header("Location: accueil.php");
        exit();
    } else {
        $error_msg = "Désolé, mais veuillez vous inscrire d'abord.";
    }
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Connexion</title>
    <style>
        body { font-family: Arial; background: #f4f4f4; display: flex; justify-content: center; align-items: center; height: 100vh; }
        .login-box { background: white; padding: 30px; border-radius: 8px; box-shadow: 0 0 10px rgba(0,0,0,0.1); width: 350px; text-align: center; }
        input { width: 100%; padding: 12px; margin: 10px 0; border: 1px solid #ccc; border-radius: 4px; box-sizing: border-box; }
        button { width: 100%; padding: 12px; background: #007bff; color: white; border: none; border-radius: 4px; cursor: pointer; font-weight: bold; }
        .error { color: red; margin-bottom: 15px; font-weight: bold; }
        .btn-ins { display: inline-block; margin-top: 15px; padding: 10px; background: #6c757d; color: white; text-decoration: none; border-radius: 4px; width: 94%; }
    </style>
</head>
<body>
    <div class="login-box">
        <h2>Identifiez-vous</h2>
        
        <?php if($error_msg != ""): ?>
            <div class="error"><?php echo $error_msg; ?></div>
            <a href="inscription.php" class="btn-ins">Créer un compte maintenant</a>
            <hr>
        <?php endif; ?>

        <form method="POST" action="login.php">
            <input type="text" name="nom" placeholder="Votre NOM" required>
            <input type="email" name="mail" placeholder="Votre Email" required>
            <button type="submit" name="connexion">Se connecter</button>
        </form>
    </div>
</body>
</html>