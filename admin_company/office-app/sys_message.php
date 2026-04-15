<?php
//La connexion...
require_once 'config/connex.php';
//--Le modèle
require_once 'model.php';
//---- La requête...
$req_liste_message = ListeDesMessageClients($conn, "CLIENT");//FOURNISSEUR
//-----------------


if (isset($_GET['id']) && !empty($_GET['id'])) {
    $id = $_GET['id'];
} else {
    header('location:index.php?error=1&page=default');
    exit;
}

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Template</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
<style>
    .col {
        width: 20%;
        background-color: #00CCFF;
        margin: 2px;
        color: black;
        cursor: pointer;
    }

    .col:hover {
        background-color: #33CCFF;
     }

     .link-button {
        color : black;
        text-decoration: none;
     }

</style>
</head>
<body>

<h3>Modèles de message à envoyer</h3>

<div class="container text-center">
  <div class="row row-cols-3">
<?php while($tableau =  $req_liste_message->fetch(PDO::FETCH_ASSOC)) {?>

    
        <div class="col">
            <a class="link-button" href="form-message.php?idmessage=<?=$tableau['IdModel'];?>&id=<?=$id;?>&page=message-client">
                <?=ucfirst($tableau['IntituleMessage']);?><br>
            </a>
        </div>


<?php }?>


</div>


</body>
</html>