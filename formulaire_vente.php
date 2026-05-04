<?php
// Connexion à la base de données
$idcom = new mysqli("localhost", "root", "", "magasin");

if ($idcom->connect_error) {
    die("Erreur de connexion : " . $idcom->connect_error);
}

// TRAITEMENT DU FORMULAIRE
if (isset($_POST['enregistrer'])) {
    // 1. Nettoyage et récupération des données
    $nom = $idcom->real_escape_string($_POST['nom']);
    $prenom = $idcom->real_escape_string($_POST['prenom']);
    $age = intval($_POST['age']);
    $adresse = $idcom->real_escape_string($_POST['adresse']);
    $ville = $idcom->real_escape_string($_POST['ville']);
    $mail = $idcom->real_escape_string($_POST['mail']);
    
    $id_art = $idcom->real_escape_string($_POST['id_article']);
    $qte = intval($_POST['quantite']);

    // DEBUT DE LA TRANSACTION (Pour la sécurité des données)
    $idcom->begin_transaction();

    try {
        // ETAPE 1 : Insertion dans la table 'client'
        $sql1 = "INSERT INTO client (nom, prenom, age, adresse, ville, mail) 
                 VALUES ('$nom', '$prenom', $age, '$adresse', '$ville', '$mail')";
        $idcom->query($sql1);
        $id_client_cree = $idcom->insert_id;

        // ETAPE 2 : Insertion dans la table 'commande'
        $date_v = date('Y-m-d');
        $sql2 = "INSERT INTO commande (id_client, date) 
                 VALUES ($id_client_cree, '$date_v')";
        $idcom->query($sql2);
        $id_comm_cree = $idcom->insert_id;

        // ETAPE 3 : Insertion dans la table 'ligne'
        // On récupère le prix actuel de l'article
        $res_p = $idcom->query("SELECT prix FROM article WHERE id_article = '$id_art'");
        $art_data = $res_p->fetch_assoc();
        $p_unit = $art_data['prix'];

        $sql3 = "INSERT INTO ligne (id_comm, id_article, quantite, prix_unit) 
                 VALUES ($id_comm_cree, '$id_art', $qte, $p_unit)";
        $idcom->query($sql3);

        // Si tout est OK, on valide
        $idcom->commit();
        echo "<script>alert('Vente réussie ! Client, Commande et Ligne créés.'); window.location.href='liste_vente.php';</script>";

    } catch (Exception $e) {
        // En cas d'erreur, on annule tout
        $idcom->rollback();
        echo "<script>alert('Erreur lors de l\'enregistrement : " . $e->getMessage() . "');</script>";
    }
}

// Récupération des articles pour le menu déroulant
$articles = $idcom->query("SELECT id_article, design, prix FROM article");
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Système de Vente - Magasin</title>
    <style>
        :root { --primary: #0984e3; --secondary: #2ecc71; --dark: #2d3436; }
        body { font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; background: #f0f2f5; margin: 0; padding: 20px; }
        .container { max-width: 700px; margin: auto; background: white; padding: 30px; border-radius: 15px; box-shadow: 0 10px 25px rgba(0,0,0,0.1); }
        
        .header { text-align: center; border-bottom: 2px solid #f1f2f6; margin-bottom: 25px; padding-bottom: 10px; }
        .header h2 { color: var(--dark); margin: 0; }
        
        h3 { color: var(--primary); font-size: 1.1rem; margin-top: 25px; border-left: 4px solid var(--primary); padding-left: 10px; }
        
        .grid { display: grid; grid-template-columns: 1fr 1fr; gap: 15px; }
        .full { grid-column: span 2; }
        
        label { display: block; font-size: 0.85rem; font-weight: 600; color: #636e72; margin-bottom: 5px; }
        input, select { width: 100%; padding: 12px; border: 1px solid #dfe6e9; border-radius: 8px; font-size: 0.95rem; box-sizing: border-box; background: #fafafa; }
        input:focus, select:focus { outline: none; border-color: var(--primary); background: #fff; }

        .summary { background: #f8f9fa; padding: 15px; border-radius: 10px; margin-top: 20px; text-align: right; }
        .total-text { font-size: 1.2rem; font-weight: bold; color: var(--dark); }

        .btn-submit { background: var(--secondary); color: white; border: none; padding: 15px; width: 100%; border-radius: 8px; font-size: 1rem; font-weight: bold; cursor: pointer; margin-top: 25px; transition: 0.3s; }
        .btn-submit:hover { background: #27ae60; transform: translateY(-2px); }
        .btn-back { display: block; text-align: center; margin-top: 15px; color: #b2bec3; text-decoration: none; font-size: 0.9rem; }
    </style>
</head>
<body>

<div class="container">
    <div class="header">
        <h2>Nouvelle Vente</h2>
    </div>

    <form method="POST" id="venteForm">
        <h3>1. Identification du Client</h3>
        <div class="grid">
            <div>
                <label>Nom</label>
                <input type="text" name="nom" placeholder="Ex: DOSSOY" required>
            </div>
            <div>
                <label>Prénom</label>
                <input type="text" name="prenom" placeholder="Ex: Jean" required>
            </div>
            <div>
                <label>Âge</label>
                <input type="number" name="age" placeholder="Ex: 25">
            </div>
            <div>
                <label>Ville</label>
                <input type="text" name="ville" placeholder="Ex: Parakou" required>
            </div>
            <div class="full">
                <label>Adresse complète</label>
                <input type="text" name="adresse" placeholder="Quartier, Rue...">
            </div>
            <div class="full">
                <label>Adresse Email</label>
                <input type="email" name="mail" placeholder="client@email.com" required>
            </div>
        </div>

        <h3>2. Détails de l'Article</h3>
        <div class="grid">
            <div class="full">
                <label>Sélectionner le produit</label>
                <select name="id_article" id="id_article" required onchange="updateTotal()">
                    <option value="" data-prix="0">-- Choisir un produit dans le stock --</option>
                    <?php while($row = $articles->fetch_assoc()): ?>
                        <option value="<?php echo $row['id_article']; ?>" data-prix="<?php echo $row['prix']; ?>">
                            <?php echo $row['design'] . " | " . number_format($row['prix'], 0, '.', ' ') . " FCFA"; ?>
                        </option>
                    <?php endwhile; ?>
                </select>
            </div>
            <div class="full">
                <label>Quantité souhaitée</label>
                <input type="number" name="quantite" id="quantite" value="1" min="1" required oninput="updateTotal()">
            </div>
        </div>

        <div class="summary">
            <span class="total-text">Total à payer : <span id="display-total">0</span> FCFA</span>
        </div>

        <button type="submit" name="enregistrer" class="btn-submit">CONFIRMER ET ENREGISTRER</button>
        <a href="accueil.php" class="btn-back">Annuler et retourner à l'accueil</a>
    </form>
</div>

<script>
function updateTotal() {
    const select = document.getElementById('id_article');
    const prix = select.options[select.selectedIndex].getAttribute('data-prix');
    const qte = document.getElementById('quantite').value;
    const display = document.getElementById('display-total');
    
    const total = parseFloat(prix) * parseInt(qte);
    display.innerText = total.toLocaleString('fr-FR');
}
</script>

</body>
</html>