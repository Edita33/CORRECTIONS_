<?php
//La connexion...
require_once 'config/connex.php';
//--Le modèle
require_once 'model.php';//Pour chercherClient()

//..j'ai donc mélangé programmation procédurale et programmation OBJET !
//
if (isset($_GET['id']) && !empty($_GET['id'])) {
    $id = $_GET['id'];
} else {
    header('location:index.php?error=1&page=default');
    exit;
}


//------------- GESTION MESSAGE
$message = "";
if (isset($_GET['idmessage']) && !empty($_GET['idmessage'])) {
    $idmessage = $_GET['idmessage'];
}

if ($idmessage > 0) {
    $req_message = ChercheUnModeleDeMessage($conn,$idmessage);
    $tableau_message = $req_message->fetch(PDO::FETCH_ASSOC);
    $message = $tableau_message['Message'];
}
//---------------------

//---- La requête client...
$req_client = ChercherClient($conn,$id);
$client = $req_client->fetch(PDO::FETCH_ASSOC);
//-----------------


// --- VÉRIFIER QUE LA REQUÊTE EST BIEN EN POST ---
/*if ($_SERVER['REQUEST_METHOD'] == 'POST') {//Pour l'UPDATE de client
//Une classe
//-> UNE CLASSE   pour UpdateCustomers($nom,$prenom,$email,$id)
require_once 'class_customers.php';//ATTENTION model.php aurait pût contenir tout ceci...
$client_form = new Customers(null,'','','');
$client_form->UpdateCustomers($_POST['sNom'],$_POST['sPrenom'],$_POST['sEmail'],$id);
}*/




?>

<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>Fiche Client : Espace admin pour envoyer un messageà un client ?</title>
  <!-- Bootstrap 5 -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
  <style>
    body {
      background-color: #f8f9fa;
      padding: 40px 20px;
    }
    .card {
      max-width: 600px;
      margin: 0 auto;
      border-radius: 12px;
      box-shadow: 0 0.5rem 1rem rgba(0, 0, 0, 0.1);
      border: none;
    }
    .card-header {
      background: linear-gradient(135deg, #001a42ff, #0b5ed7);
      color: white;
      text-align: center;
      padding: 20px;
      font-weight: 500;
      font-size: 1.25rem;
      border-radius: 12px 12px 0 0 !important;
    }
    .form-label {
      font-weight: 600;
      color: #495057;
      margin-top: 12px;
    }
    .btn-primary {
      background: linear-gradient(135deg, #001a42ff, #0a58ca);
      border: none;
      padding: 10px 24px;
      font-size: 1.05rem;
      font-weight: 500;
      transition: all 0.3s ease;
    }
    .btn-primary:hover {
      background: linear-gradient(135deg, #001a42ff, #084298);
      transform: translateY(-2px);
      box-shadow: 0 4px 8px rgba(13, 110, 253, 0.3);
    }
    .form-control:focus {
      border-color: #86b7fe;
      box-shadow: 0 0 0 0.25rem rgba(13, 110, 253, 0.25);
    }
    footer {
      text-align: center;
      margin-top: 30px;
      color: #6c757d;
      font-size: 0.9rem;
    }
  </style>
</head>
<body>

<!--
Ce formulaire ADMIN, sert à ajouter des données dans la table client.
ironniquement, il connecte directement l'administrateur sur le compte du client si ce client existe déjà !

Dans la pratique ce cas existerait-il ? OUI et NON, c'est "UX" pas digeste, mais intéressant.

Si ce formulaire était un formulaire USER (pour s'inscrire par exemple), ce serait 'UX' 

-->

<?php include_once "menu_app.php";?>


  <div class="card">
    <div class="card-header">
      Envoyer un message à <?=$client['nom']." ".$client['prenom'];?>
    </div>
    <div class="card-body">
      <form action="forgot-password.php?idmessage=<?=$idmessage;?>&id=<?=$id;?>" method="post">

        <div class="mb-3">
          <label for="sNom" class="form-label">Nom</label>
          <input name="sNom" type="text" class="form-control" id="sNom" placeholder="Ex: Dupont" value="<?=$client['nom'];?>" required>
        </div>

        <div class="mb-3">
          <label for="sPrenom" class="form-label">Prénom</label>
          <input name="sPrenom" type="text" class="form-control" id="sPrenom" placeholder="Ex: Marie" value="<?=$client['prenom'];?>" required>
        </div>

         <div class="mb-3">
          <label for="sEmail" class="form-label">Email</label>
         <input name="sEmail" type="email" class="form-control" id="sEmail" placeholder="votremail@votremail.com" value="<?=$client['email'];?>" required>
        </div>

        <div class="mb-3">
          <label for="sMessage" class="form-label">Message</label>
          <textarea name="sMessage" class="form-control" id="sMessage" rows="8" placeholder="Message"> <?=$message;?></textarea>
        </div>

        <div class="mb-4">
          <label for="sTelephone" class="form-label">Téléphone</label>
          <input name="sTelephone" type="tel" class="form-control" id="sTelephone" placeholder="Ex: 06 12 34 56 78" value="<?=$client['telephone'];?>">
        </div>

        <div class="d-grid">
          <button type="submit" class="btn btn-primary">Envoyer le message</button>
        </div>

      </form>
    </div>
  </div>

  <footer>
    © 2025 – Go MyLearning
  </footer>

<script src="nav.js"></script>

</body>
</html>