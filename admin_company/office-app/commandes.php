<?php
//La connexion...
require_once 'config/connex.php';
//--Le modèle
require_once 'model.php';
//---- La requête...
//--------------- Liste des 5 dernières commandes. PS : Pour plus d'efficacité je créerais par exemple une colonne "NouvelleCommande" de type booléen
$req_dernieres_commandes = ListeDesCinqDernieresCommandes($conn);
//-------------------------

?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Commandes - Backoffice</title>
    <link rel="stylesheet" href="../style.css">
</head>
<body class="iframe-page">
    <div class="container-iframe">
        <h1>📦 Gestion des Commandes</h1>
        <p>Liste de toutes les commandes passées par les clients.</p>

        <div class="table-responsive">
<!--

La table d'origne (table statique en HTML n'était pas adaptée à la situation de exo_rama
Idéalement il faut poser un lien sur un id client ou sur la ligne de la tableau pour afficher le détail de la commande.
C'est la bonne chose à faire dans le cas de la gestion d'un panier à multiples lignes
En revanche si l'entreprise ne gérait que 1 produit à la fois, donc 1 vendte à la fois (cas de prestaiton de service par exemple), alors l'ancienne table pourrait être adaptée.
A noter que la boutique ne permet l'achat que de 1 produit à la fois, masi propose bel et bien un panier.

-->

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