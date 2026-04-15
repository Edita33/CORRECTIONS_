<?php
//La connexion...
require_once 'config/connex.php';
//--Le modèle
require_once 'model.php';
//
if (isset($_GET['id']) && !empty($_GET['id'])) {
    $id = $_GET['id'];
} else {
    header('location:index.php?error=1&page=default');
    exit;
}



//---- La requête...
$req_client = ChercherClient($conn,$id);



?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Template</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
<style>
    body {
        margin-left: 2%;
    }

    .col {
        width: 20%;
        background-color: #000066;
        margin: 2px;
        color: white;
        cursor: pointer;
    }

    .col:hover {
        background-color: #000099;
     }

     .link-button {
        color : white;
        text-decoration: none;
     }

     .card-img-top {
        width: 15%;
     }

</style>
</head>
<body>



<?php while($tableau =  $req_client->fetch(PDO::FETCH_ASSOC)) {?>
    <div class="card" style="width: 18rem;"></div>
        <img src="images/client.png" class="card-img-top" alt="...">
        <div class="card-body">
             <h5 class="card-title">Fiche client <?=strtoupper($tableau['nom'])." ".ucfirst($tableau['prenom']);?></h5>
            <p class="card-text">Ce client a été livré</p><!-- Phrase exemple -->
   

            <a class="btn btn-primary stretched-link" href="clients.php?id=<?=$tableau['id'];?>&page=clients">
                <?=strtoupper($tableau['nom'])." ".ucfirst($tableau['prenom']);?><br>
            </a>
 
            <a class="btn btn-primary stretched-link" href="sys_message.php?id=<?=$tableau['id'];?>&page=sysmessage">
                Envoyer un message><br>
            </a>

        </div>
    </div>

<?php }?>



</body>
</html>

