<?php
// Connexion à la base de données
$idcom = new mysqli("localhost", "root", "", "magasin");

if ($idcom->connect_error) {
    die("Erreur de connexion : " . $idcom->connect_error);
}

// Récupération de tous les clients
$res = $idcom->query("SELECT * FROM client ORDER BY nom ASC");
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Répertoire Clients</title>
    <style>
        body {
            font-family: 'Segoe UI', sans-serif;
            background: #f0f2f5;
            margin: 0;
            padding: 20px;
            display: flex;
            flex-direction: column;
            align-items: center;
        }

        .container {
            background: white;
            padding: 30px;
            border-radius: 15px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.1);
            width: 95%;
            max-width: 1000px;
        }

        h2 {
            color: #2d3436;
            border-left: 5px solid #0984e3;
            padding-left: 15px;
            margin-bottom: 25px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 10px;
        }

        th {
            background-color: #0984e3;
            color: white;
            padding: 15px;
            text-align: left;
            font-size: 14px;
            text-transform: uppercase;
        }

        td {
            padding: 12px 15px;
            border-bottom: 1px solid #eee;
            color: #636e72;
            font-size: 14px;
        }

        tr:hover {
            background-color: #f8f9fa;
        }

        .badge-id {
            background: #dfe6e9;
            padding: 4px 8px;
            border-radius: 5px;
            font-weight: bold;
            color: #2d3436;
        }

        .btn-back {
            display: inline-block;
            margin-bottom: 20px;
            padding: 10px 20px;
            background: #636e72;
            color: white;
            text-decoration: none;
            border-radius: 8px;
            font-size: 14px;
            transition: 0.3s;
        }

        .btn-back:hover {
            background: #2d3436;
        }
    </style>
</head>
<body>

<div class="container">
    <a href="accueil.php" class="btn-back">← Retour à l'accueil</a>
    
    <h2>Répertoire des Clients</h2>

    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Nom & Prénom</th>
                <th>Âge</th>
                <th>Adresse</th>
                <th>Ville</th>
                <th>Email</th>
            </tr>
        </thead>
        <tbody>
            <?php while($client = $res->fetch_assoc()): ?>
            <tr>
                <td><span class="badge-id"><?php echo $client['id_client']; ?></span></td>
                <td><strong><?php echo strtoupper($client['nom']); ?></strong> <?php echo $client['prenom']; ?></td>
                <td><?php echo $client['age']; ?> ans</td>
                <td><?php echo $client['adresse']; ?></td>
                <td><?php echo $client['ville']; ?></td>
                <td><a href="mailto:<?php echo $client['mail']; ?>" style="color: #0984e3; text-decoration: none;"><?php echo $client['mail']; ?></a></td>
            </tr>
            <?php endwhile; ?>
            
            <?php if($res->num_rows == 0): ?>
            <tr>
                <td colspan="6" style="text-align: center; padding: 30px;">Aucun client enregistré pour le moment.</td>
            </tr>
            <?php endif; ?>
        </tbody>
    </table>
</div>

</body>
</html>