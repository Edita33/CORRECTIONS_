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
require_once 'connex.php';
//--Le modèle
require_once 'model.php';

//------- Analyse de la redirection des pages depuis un seul controleur...
switch ($page) {

    case "fiche-client" :
     //--- La vue
    $req = ChercherClient($conn, $id);
    require_once 'fiche-client.php';//Fiche du client
    break;
       

    default :
    //--- La vue
    //$req = ListeDesClients($conn);
    require_once 'backoffice.php';//Afficher le back-office
    break;

}


?>