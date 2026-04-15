<?php
//!!!!!!!!!!!!!!!!!!!!! MON CONTROLEUR !!!!!!!!!!!!!!!!!!!!!!!!!
//------
$page = "";
$id = 0;
if (isset($_GET['id']) && isset($_GET['page'])) {
    $page = $_GET['page'];
    $id = $_GET['id'];
}/* else {
    header('location:index.php&id=1&page=default');//Réécriture URL
}*/

//Composant de ocnnexion à la base de odnnées
require_once 'config/connex.php';
//--------
//------- Je charge le modèle
require_once 'model.php';
//------- Je charge la vue
//------- Analyse de la redirection des pages depuis un seul controleur...
switch ($page) {

    case "fiche-client" :
     //--- La vue
    $req = ChercherClient($conn, $id);
    require_once 'fiche-client.php';//Fiche du client
    break;
       
    case "panier" :
     //--- La vue
    require_once 'panier.php';//Fiche du client
    break;
  
    default :
    //--- La vue
    $req = LaBoutique($conn);
    require_once 'boutique.php';//Liste des clients page par défaut
    break;

}


?>