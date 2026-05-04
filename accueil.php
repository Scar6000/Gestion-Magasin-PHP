<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Accueil - Ma Plateforme</title>
    <style>
        /* Design Moderne et Épuré */
        body {
            font-family: 'Poppins', 'Segoe UI', sans-serif;
            margin: 0;
            padding: 0;
            background: linear-gradient(135deg, #f5f7fa 0%, #c3cfe2 100%);
            min-height: 100vh;
            color: #2d3436;
        }

        /* En-tête stylisé */
        header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 15px 60px;
            background-color: rgba(255, 255, 255, 0.95);
            box-shadow: 0 4px 12px rgba(0,0,0,0.1);
        }

        .logo-container {
            width: 120px;
        }

        .logo-container img {
            max-height: 80px;
            width: auto;
            display: block;
        }

        h1 {
            font-family: 'Trebuchet MS', sans-serif;
            font-size: 28px;
            color: #0984e3;
            margin: 0;
            text-transform: uppercase;
            letter-spacing: 1px;
        }

        /* Menu de navigation */
        nav {
            max-width: 600px;
            margin: 80px auto;
            background: white;
            padding: 40px;
            border-radius: 20px;
            box-shadow: 0 15px 35px rgba(0,0,0,0.1);
        }

        nav ul {
            list-style: none;
            padding: 0;
            margin: 0;
        }

        nav li {
            margin-bottom: 18px;
        }

        /* Design des liens comme des boutons */
        nav a {
            display: flex;
            align-items: center;
            justify-content: center;
            text-decoration: none;
            font-size: 18px;
            color: #ffffff;
            background: #0984e3;
            padding: 15px 25px;
            border-radius: 12px;
            font-weight: 600;
            transition: all 0.3s ease;
            box-shadow: 0 4px 6px rgba(9, 132, 227, 0.2);
        }

        nav a:hover {
            background: #00cec9; /* Changement de couleur au survol pour plus de pep's */
            transform: translateY(-3px);
            box-shadow: 0 6px 12px rgba(0, 206, 201, 0.3);
        }

        /* Le symbole simple et joli (Chevron) */
        .symbol {
            margin-right: 15px;
            font-size: 22px;
            font-weight: bold;
            line-height: 0;
        }
    </style>
</head>
<body>

    <header>
        <!-- Logo ENEAM à gauche -->
        <div class="logo-container">
            <img src="img/logo_eneam.jpg" alt="Logo ENEAM">
        </div>

        <!-- Titre au centre -->
        <h1>Bienvenue sur ma plateforme</h1>

        <!-- Logo UAC à droite -->
        <div class="logo-container" style="display: flex; justify-content: flex-end;">
            <img src="img/logo_uac.png" alt="Logo UAC">
        </div>
    </header>

    <nav>
        <ul>
            <li><a href="voir_article.php"><span class="symbol">›</span> Consulter les Articles</a></li>
            <li><a href="liste_vente.php"><span class="symbol">›</span> Historique des Ventes</a></li>
            <li><a href="formulaire_vente.php"><span class="symbol">›</span> Effectuer une Vente</a></li>
            <li><a href="liste_client.php"><span class="symbol">›</span> Répertoire Clients</a></li>
        </ul>
    </nav>

</body>
</html>