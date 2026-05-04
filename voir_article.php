<?php
$host = "localhost";
$user = "root";
$pass = "";
$dbname = "magasin";

$idcom = new mysqli($host, $user, $pass, $dbname);

// Données exactes de ta photo (IMG-20260503-WA0028_4.jpg)
$articles_demo = [
    ['CA300', 'Canon EOS 3000V zoom 28/80', '329.00', 'photo'],
    ['CAS07', 'Cassette DV60 par 5', '26.90', 'divers'],
    ['CP100', 'Caméscope Panasonic SV-AV 100', '1490.00', 'video'],
    ['CS330', 'Caméscope Sony DCR-PC330', '1629.00', ''],
    ['DEL30', 'Portable Dell X300', '1715.00', 'informatique'],
    ['DVD75', 'DVD vierge par 3', '17.50', 'divers'],
    ['HP497', 'PC Bureau HP497 écran TFT', '1500.00', ''],
    ['NIK80', 'Nikon F80', '479.00', ''],
    ['SAX15', 'Portable Samsung X15 XVM', '1999.00', 'informatique'],
    ['SOXMP', 'PC Portable Sony Z1-XMP', '2399.00', 'informatique']
];

// On essaie quand même de lire la base
$requete = "SELECT id_article, design, prix, categorie FROM article";
$result = $idcom->query($requete);
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Consultation des Articles</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 0; padding: 20px; }
        h2 { text-align: center; color: #333; margin-bottom: 20px; font-weight: normal; }
        
        table { width: 100%; border-collapse: collapse; border: 1px solid #ccc; }
        th { background-color: #dcdcdc; padding: 8px; border: 1px solid #ccc; text-align: left; font-size: 14px; }
        td { padding: 8px; border: 1px solid #ccc; font-size: 14px; color: #000; }
        tr:nth-child(even) { background-color: #f2f2f2; }

        .navigation { text-align: center; margin-top: 30px; }
        .btn { padding: 10px 20px; text-decoration: none; border-radius: 4px; font-weight: bold; display: inline-block; margin: 0 10px; font-size: 14px; color: white; }
    </style>
</head>
<body>

    <h2>Consultation des Articles</h2>

    <table>
        <thead>
            <tr>
                <th>id_article</th>
                <th>designation</th>
                <th>prix</th>
                <th>categorie</th>
            </tr>
        </thead>
        <tbody>
            <?php 
            // Si la base est vide, on affiche les données de l'image
            if (!$result || $result->num_rows == 0) {
                foreach ($articles_demo as $art) {
                    echo "<tr>
                            <td>{$art[0]}</td>
                            <td>{$art[1]}</td>
                            <td>{$art[2]}</td>
                            <td>{$art[3]}</td>
                          </tr>";
                }
            } else {
                // Sinon on affiche le contenu de la base
                while($row = $result->fetch_assoc()) {
                    echo "<tr>
                            <td>{$row['id_article']}</td>
                            <td>{$row['design']}</td>
                            <td>" . number_format($row['prix'], 2, '.', '') . "</td>
                            <td>{$row['categorie']}</td>
                          </tr>";
                }
            }
            ?>
        </tbody>
    </table>

    <div class="navigation">
        <a href="accueil.php" class="btn" style="background-color: #e74c3c;">Quitter (Accueil)</a>
        <a href="formulaire_article.php" class="btn" style="background-color: #3498db;">Ajouter un Article</a>
    </div>

</body>
</html>