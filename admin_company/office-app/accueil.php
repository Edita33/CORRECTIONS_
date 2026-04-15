<?php
//La connexion...
require_once 'config/connex.php';
//--Le modèle
require_once 'model.php';
//---- La requête...
$req_client = ListeDesClients($conn);
$req_produits = ListeDesProduits($conn);
$req_commandes = ListeDesCommandes($conn);
$req_total_commandes = SommeDesCommandes($conn);
//--------------- Liste des 5 dernières commandes. PS : Pour plus d'efficacité je créerais par exemple une colonne "NouvelleCommande" de type booléen
$req_dernieres_commandes = ListeDesCinqDernieresCommandes($conn);
//-------------------------
//-----Nbre de produit
$NbreProduit = $req_produits->rowCount();
//-----Nbre de client
$NbreClient = $req_client->rowCount();
//-----Nbre de commande
$NbreCommande = $req_commandes->rowCount();
//----- Total des montants de commandes (CA BRUT ?)
$Tableau_TotalCommande = $req_total_commandes->fetch(PDO::FETCH_ASSOC);
$TotalCommande = $Tableau_TotalCommande['TotalCommande'];

?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Accueil - Backoffice</title>
    <link rel="stylesheet" href="../style.css">
</head>
<body class="iframe-page">
    <div class="container-iframe">
        <h1>🏠 Tableau de Bord</h1>
        <p>Bienvenue dans votre backoffice. Utilisez le menu de gauche pour naviguer.</p>

        <div class="stats-grid">
            <div class="stat-card">
                <h3>Produits</h3>
                <p><?=$NbreProduit;?></p>
            </div>
            <div class="stat-card">
                <h3>Clients</h3>
                <p><?=$NbreClient;?></p>
            </div>
            <div class="stat-card">
                <h3>Commandes</h3>
                <p><?=$NbreCommande;?></p>
            </div>
            <div class="stat-card">
                <h3>CA (Mensuel)</h3>
                <p><?=$TotalCommande;?> €</p>
            </div>
        </div>

        <h2>📋 Dernières Commandes</h2>
        <div class="table-responsive">
            <table class="list-table">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Client</th>
                        <th>Date</th>
                        <th>Total</th>
                        <th>Statut</th>
                    </tr>
                </thead>
                <tbody>
<?php while ($Tableau_DernieresCommandes = $req_dernieres_commandes->fetch(PDO::FETCH_ASSOC)) : ?>

                    <tr>
                        <td><?=$Tableau_DernieresCommandes['ReferenceCommande'];?></td>
                        <td><?=$Tableau_DernieresCommandes['nom'];?> <?=$Tableau_DernieresCommandes['prenom'];?></td>
                        <td><?=$Tableau_DernieresCommandes['DateCommande'];?></td>
                        <td><?=$Tableau_DernieresCommandes['Total'];?> €</td>

                        <?php
                        $statut = $Tableau_DernieresCommandes['Statut'];
                        $color_style = "";

                        switch ($statut) {
                            case "Payée" : $color_style = "color: #27ae60;";break;
                            case "Payé" : $color_style = "color: #27ae60;";break;

                            case "En attente" : $color_style = "color: #f39c12;";break;
                            case "Annulée" : $color_style = "color: #ff0000ff;";break;

                            default :
                            $color_style = "color: #4a12f3ff;";break;

                       }
                       ?>

                        <td><span style="<?= $color_style;?>"><?=$statut;?></span></td>

                    </tr>

<?php endwhile ;?>

                </tbody>
            </table>
        </div>

        <footer class="iframe-page">
            <p>&copy; 2024 - Css Manager - Plateforme Éducative pour Étudiants</p>
        </footer>
    </div>
</body>
</html>