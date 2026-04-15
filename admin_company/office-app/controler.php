<?php
//------
$page = "";
$id = 0;
if (isset($_GET['id']) && isset($_GET['page'])) {
    $page = $_GET['page'];
    $id = $_GET['id'];
}

//------ LE CONTROLEUR / ROUTAGE = REDIRECTION
//La connexion...
require_once 'config/connex.php';
//--Le modèle
require_once 'model.php';

//------- Analyse de la redirection des pages depuis un seul controleur...
switch ($page) {

    case "fiche-client" :
     //--- La vue
    //$req = ChercherClient($conn, $id);
    require_once 'fiche-client.php';//Fiche du client
    break;
       
    case "accueil" :
     //--- La vue
    //$req = ListeDesProduits($conn);
    require_once 'accueil.php';//page d'accueil
    break;

   case "produits" :
     //--- La vue
    $req = ListeDesProduits($conn);
    require_once 'produits.php';//Liste des produits
    break;

    case "stock" :
     //--- La vue
    //$req = ListeDesProduits($conn);
    require_once 'stock.php';//page stock
    break;


    case "clients" :
     //--- La vue
    //$req = ListeDesProduits($conn);
    require_once 'clients.php';//page clients
    break;

    case "commandes" :
     //--- La vue
    //$req = ListeDesProduits($conn);
    require_once 'commandes.php';//page commandes
    break;

    case "parametres" :
     //--- La vue
    //$req = ListeDesProduits($conn);
    require_once 'parametres.php';//page parametres
    break;

    default :
    //--- La vue
    //$req = ListeDesClients($conn);
    require_once 'index.php';//Afficher le back-office
    break;

}


?>