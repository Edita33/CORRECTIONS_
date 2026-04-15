<?php
// j'utilise PDO dans cette classe
require_once "class_customers.php";
//--------------------------------------------

//1.Créer l'objet avec new
$mycustomer = new Customers(null,'','','');
$mycustomer->ViewAllCustomers();


?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Customers</title>
    <style>
        body {
            font-family: Arial, Helvetica, sans-serif;
            color: rgb(0, 0, 47);
         }

         header {
            width: 85%;
         }

         .btn {
            border: none;
            width: 200px;
            cursor: pointer;
         }
         
         .btnMenu {
            background-color: black;
            color: white;
         }

        .btnMenu:hover {
            background-color: gray;
            color: white;
         }
        

        .contains {
            width: 95%;
            border: solid 0.8px rgba(128, 128, 128, 0.437);

            display: flex;
            flex-wrap: wrap;

        }

        .contains-customers {
            width: 330px;
            border: solid 0.8px rgba(0, 0, 0, 0.32);
            border-radius: 12px;

            margin: 10px;
            padding: 4px;
            cursor: pointer;

            display: flex;
            flex-direction: column;
        }

        .contains-customers:hover {
            background-color: rgba(0, 255, 255, 0.286);
        }

        .customers-name, .customers-firstname {
            font-weight: 400;
            font-size: 16px;
        }

        .customer-picture-contains {
            width: 330px;
        }

        .customer-picture {
            width: 100%;
        }

        .div-ligne {
            display: flex;
            flex-direction: row;
            width: 100%;
            justify-content: space-around;
        }

        .UnButton {
            border: solid 0.7px grey;
            font-weight: bold;
            display: flex;
            justify-content: space-around;
            width: 120px;

        }

        .delete {
            background-color: red;
            color: white;
        }

        .update {
            background-color: green;
            color: white;
        }

        .select {
            background-color: blueviolet;
            color: white;
        }



    </style>
</head>
<body>

<?php include_once "menu_app.php";?>

<div class="contains">

    <?php foreach($mycustomer->MonTableauClients as $ListCustomer) : ?>

        <div class="contains-customers">
            <div class="customer-picture-contains">
                <img src="photos_clients/default.jpg" alt="<?=$ListCustomer['nom'];?>" class="cutomers-picture">
            </div>

            <div class="div-ligne">
                <span class="customers-name"><?= htmlspecialchars($ListCustomer['nom']) ;?></span>
                <span class="customers-firstname"><?= htmlspecialchars($ListCustomer['prenom']) ;?></span>
            </div>

            <span class="customers-adress"><?= htmlspecialchars($ListCustomer['adresse']) ;?></span>
            <span class="customers-phone"><?= htmlspecialchars($ListCustomer['telephone']) ;?></span>
            <span class="customers-email"><?= htmlspecialchars($ListCustomer['email']) ;?></span>
 
            <div class="div-ligne">
                <span class="UnButton select" onclick="FicheClient(<?=$ListCustomer['id'];?>, <?=$ListCustomer['telephone'];?>)">Consulter</span>
               <span class="UnButton delete" onclick="ActionBtn('delete',<?=$ListCustomer['id'];?>)">Supprimer</span>
                <span class="UnButton update" onclick="ActionBtn('update',<?=$ListCustomer['id'];?>)">Modifier</span>
            </div>
 
        </div>

    <?php endforeach;?>

</div>


<script src="nav.js"></script>

</body>
</html>