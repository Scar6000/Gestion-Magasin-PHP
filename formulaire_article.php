<?php
// On fait le pont avec la base de données
include 'connexion.php';

$message = "";

// Action du bouton [Ajouter]
if (isset($_POST['ajouter'])) {
    // On récupère les données du formulaire
    $id = $_POST['id_article'];
    $des = $_POST['designation'];
    $prix = $_POST['prix'];
    $cat = $_POST['categorie'];

    // Requête SQL pour envoyer vers la base de données
    $sql = "INSERT INTO article (id_article, design, prix, categorie) 
            VALUES ('$id', '$des', '$prix', '$cat')";

    if (mysqli_query($con, $sql)) {
        $message = "<div class='success'>L'article <b>$id</b> a été ajouté avec succès !</div>";
    } else {
        $message = "<div class='error'>Erreur lors de l'envoi : " . mysqli_error($con) . "</div>";
    }
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Gestion des Articles</title>
    <style>
        body { font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; background-color: #f0f2f5; display: flex; justify-content: center; padding: 40px; }
        .form-card { background: white; padding: 30px; border-radius: 12px; box-shadow: 0 4px 20px rgba(0,0,0,0.1); width: 450px; }
        h2 { color: #1a73e8; margin-bottom: 20px; text-align: center; }
        label { display: block; margin-bottom: 5px; font-weight: bold; color: #555; }
        input { width: 100%; padding: 12px; margin-bottom: 15px; border: 1px solid #ddd; border-radius: 6px; box-sizing: border-box; font-size: 14px; }
        .btn-ajouter { background-color: #1a73e8; color: white; border: none; padding: 15px; width: 100%; border-radius: 6px; cursor: pointer; font-size: 16px; font-weight: bold; transition: background 0.3s; }
        .btn-ajouter:hover { background-color: #1557b0; }
        .success { background-color: #d4edda; color: #155724; padding: 15px; border-radius: 6px; margin-bottom: 20px; }
        .error { background-color: #f8d7da; color: #721c24; padding: 15px; border-radius: 6px; margin-bottom: 20px; }
    </style>
</head>
<body>

<div class="form-card">
    <h2>Nouveau Article</h2>
    
    <?php echo $message; ?>

    <form method="POST" action="">
        <label>Référence Article (ex: CA300) :</label>
        <input type="text" name="id_article" required>

        <label>Désignation :</label>
        <input type="text" name="designation" required>

        <label>Prix de vente :</label>
        <input type="number" step="0.01" name="prix" required>

        <label>Catégorie :</label>
        <input type="text" name="categorie">

        <button type="submit" name="ajouter" class="btn-ajouter">AJOUTER</button>
    </form>
</div>

</body>
</html>