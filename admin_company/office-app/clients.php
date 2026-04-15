<?php
//La connexion...
require_once 'config/connex.php';
//--Le modèle
require_once 'model.php';
//---- La requête...
$req_client = ListeDesClients($conn);

?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Clients - Backoffice</title>
    <link rel="stylesheet" href="../style.css">
</head>
<body class="iframe-page">
    <div class="container-iframe">
        <h1>👥 Gestion des Clients</h1>
        <p>Liste de tous les clients enregistrés.</p>

        <!-- Ici je n'ai pas fait de CSS -->
        <a href="clients-mosaiques.php?view=mosaic">Vue Mozaïques</a> | 
         <a href="clients-etiquettes.php?view=label">Vue Etiquettes</a> | 
        <a href="clients-add.php">Ajouter un nouveau client</a> | 
         <a href="clients-add-express.php">Ajouter client express</a> | 

         <!-- Je ne traite également pas les différentes vue (mosaique, etiquette) pour qu'elle soit maintenue dans l'application.-->
      <!-- mmmmmmmmmmm -->



        <div class="table-responsive">
            <table class="list-table">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Nom</th>
                        <th>Email</th>
                        <th>Téléphone</th>
                        <th>Adresse</th>
                    </tr>
                </thead>
                <tbody>

    <?php while ($Tableau_ListeDesClients = $req_client->fetch(PDO::FETCH_ASSOC)) : ?>
                <tr>
                    <td><?=$Tableau_ListeDesClients['id'];?></td>
                    <td><?=$Tableau_ListeDesClients['nom'];?> <?=$Tableau_ListeDesClients['prenom'];?></td>
                    <td><?=$Tableau_ListeDesClients['email'];?></td>
                    <td><?=$Tableau_ListeDesClients['telephone'];?></td>
                    <td><?=$Tableau_ListeDesClients['adresse'];?>, 75000 Paris</td>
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