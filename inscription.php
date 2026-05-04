<?php
$host = "localhost";
$user = "root";
$pass = "";
$dbname = "magasin";

$idcom = new mysqli($host, $user, $pass, $dbname);

if ($idcom->connect_error) {
    die("Erreur de connexion : " . $idcom->connect_error);
}

if (isset($_POST['inscrire'])) {
    $nom = $idcom->real_escape_string($_POST['nom']);
    $prenom = $idcom->real_escape_string($_POST['prenom']);
    $mail = $idcom->real_escape_string($_POST['mail']);

    // Insertion simplifiée : Nom, Prénom et Mail uniquement
    $requete = "INSERT INTO user (nom, prenom, mail) VALUES ('$nom', '$prenom', '$mail')";

    if ($idcom->query($requete)) {
        header("Location: accueil.php");
        exit();
    } else {
        echo "<p style='color:red;'>Erreur : " . $idcom->error . "</p>";
    }
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Inscription - Simple</title>
    <style>
        body { font-family: Arial; background: #f4f4f4; display: flex; justify-content: center; align-items: center; height: 100vh; }
        .form-box { background: white; padding: 25px; border-radius: 12px; box-shadow: 0 4px 15px rgba(0,0,0,0.1); width: 320px; }
        h2 { text-align: center; color: #333; }
        input { width: 100%; padding: 12px; margin: 10px 0; border: 1px solid #ddd; border-radius: 6px; box-sizing: border-box; }
        button { width: 100%; padding: 12px; background: #28a745; color: white; border: none; border-radius: 6px; cursor: pointer; font-weight: bold; }
    </style>
</head>
<body>
    <div class="form-box">
        <h2>Créer un compte</h2>
        <form method="POST" action="inscription.php">
            <input type="text" name="nom" placeholder="Votre Nom" required>
            <input type="text" name="prenom" placeholder="Votre Prénom" required>
            <input type="email" name="mail" placeholder="Votre Email" required>
            <button type="submit" name="inscrire">S'inscrire</button>
        </form>
        <p style="text-align:center;"><a href="login.php" style="color:#666; text-decoration:none; font-size:14px;">Déjà inscrit ? Connexion</a></p>
    </div>
</body>
</html>