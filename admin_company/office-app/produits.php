<?php
//La connexion...
require_once 'config/connex.php';
//--Le modèle
require_once 'model.php';
//---- La requête...
$req = ListeDesProduits($conn);

?>


<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Produits - Backoffice</title>
    <link rel="stylesheet" href="../style.css">
</head>
<body class="iframe-page">
    <div class="container-iframe">
        <h1>🛍️ Gestion des Produits</h1>
        <p>Liste de tous les produits disponibles dans votre catalogue.</p>

        <div class="table-responsive">
            <table class="list-table">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Nom</th>
                        <th>Prix</th>
                        <th>Stock</th>
                        <th>Catégorie</th>
                    </tr>
                </thead>
                <tbody>

                <?php while ($tableau = $req->fetch(PDO::FETCH_ASSOC)) : ?>
                    <tr>
                        <td><?=$tableau['IdProduit'];?></td>
                        <td><?=$tableau['LibelleProduit'];?></td>
                        <td><?=$tableau['PrixUnitaire'];?> €</td>
                        <td><?=$tableau['Description'];?></td>
                        <td><?=$tableau['Categorie'];?></td>
                    </tr>
                <?php endwhile ?>
                    
                </tbody>
            </table>
        </div>

        <footer class="iframe-page">
            <p>&copy; 2024 - Css Manager - Plateforme Éducative pour Étudiants</p>
        </footer>
    </div>
</body>
</html>