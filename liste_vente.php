<?php
// Connexion à la base de données
$idcom = new mysqli("localhost", "root", "", "magasin");

if ($idcom->connect_error) {
    die("Erreur de connexion : " . $idcom->connect_error);
}

// Requête SQL ajustée selon ta structure phpMyAdmin
// J'utilise 'commande' (singulier) et j'ai corrigé les noms des colonnes
$sql = "SELECT c.id_comm, c.date, a.design, l.quantite, a.prix, (l.quantite * a.prix) as total_vente, 
               cl.nom, cl.prenom, cl.ville, cl.mail
        FROM commande c
        INNER JOIN ligne l ON c.id_comm = l.id_comm
        INNER JOIN article a ON l.id_article = a.id_article
        INNER JOIN client cl ON c.id_client = cl.id_client
        ORDER BY c.date DESC";

$res = $idcom->query($sql);
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Historique des Ventes</title>
    <style>
        body { font-family: 'Segoe UI', sans-serif; background: #f0f2f5; padding: 20px; }
        .container { background: white; padding: 30px; border-radius: 15px; box-shadow: 0 5px 15px rgba(0,0,0,0.1); width: 98%; margin: auto; }
        h2 { text-align: center; color: #2d3436; margin-bottom: 30px; }
        
        table { width: 100%; border-collapse: collapse; margin-bottom: 20px; font-size: 13px; }
        th { background: #0984e3; color: white; padding: 12px; text-align: left; border: 1px solid #0773c5; }
        td { padding: 10px; border: 1px solid #eee; }
        tr:hover { background: #f1f2f6; }

        .client-info { color: #d63031; font-weight: bold; text-transform: uppercase; }
        .client-detail { font-size: 11px; color: #636e72; display: block; font-style: italic; }

        .actions { text-align: center; margin-top: 30px; }
        .btn { padding: 12px 25px; border-radius: 8px; text-decoration: none; font-weight: bold; color: white; margin: 0 10px; display: inline-block; transition: 0.3s; }
        .btn-red { background: #e17055; }
        .btn-green { background: #2ecc71; }
        .btn:hover { opacity: 0.8; transform: translateY(-2px); }
    </style>
</head>
<body>

<div class="container">
    <h2>Historique des Ventes</h2>

    <table>
        <thead>
            <tr>
                <th>N° Commande</th>
                <th>Date</th>
                <th>Informations Client</th>
                <th>Article</th>
                <th>Qté</th>
                <th>Prix Unit.</th>
                <th>Total</th>
            </tr>
        </thead>
        <tbody>
            <?php if($res && $res->num_rows > 0): ?>
                <?php while($row = $res->fetch_assoc()): ?>
                <tr>
                    <td><strong>#<?php echo $row['id_comm']; ?></strong></td>
                    <td><?php echo date('d/m/Y', strtotime($row['date'])); ?></td>
                    <td>
                        <span class="client-info"><?php echo $row['nom'] . " " . $row['prenom']; ?></span>
                        <span class="client-detail"><?php echo $row['ville'] . " | " . $row['mail']; ?></span>
                    </td>
                    <td><?php echo $row['design']; ?></td>
                    <td><?php echo $row['quantite']; ?></td>
                    <td><?php echo number_format($row['prix'], 0, '.', ' '); ?> FCFA</td>
                    <td><strong><?php echo number_format($row['total_vente'], 0, '.', ' '); ?> FCFA</strong></td>
                </tr>
                <?php endwhile; ?>
            <?php else: ?>
                <tr>
                    <td colspan="7" style="text-align:center; padding: 40px; color: #636e72;">
                        Aucune vente enregistrée pour le moment.
                    </td>
                </tr>
            <?php endif; ?>
        </tbody>
    </table>

    <div class="actions">
        <a href="accueil.php" class="btn btn-red">Retour Accueil</a>
        <!-- LIEN REPARÉ : formulaire_vente.php -->
        <a href="formulaire_vente.php" class="btn btn-green">Nouvelle Vente</a>
    </div>
</div>

</body>
</html>