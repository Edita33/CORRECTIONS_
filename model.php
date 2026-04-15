<?php
//-------- LE MODELE
//-------------------------------------------------
//--- Le modèle contient en générale les traitements lourds, les calculs, les requêtes....


//-------- Fonction ?
//Liste les clients.../ etudiants / Consultants / produits...
function ListeDesClients($conn) {
    $sql = "SELECT * FROM clients";
    $req = $conn->prepare($sql);
    $req->execute();
    return $req;
}
//---------------------------------------


function ChercherClient($conn,$id) {
    $sql = "SELECT * FROM clients WHERE id = ?";
    $req = $conn->prepare($sql);//Requête préparée donc sécurisée ?
    $req->bindParam(1,$id,PDO::PARAM_INT);//Sécurisé + Attente ABSOLUE d'un INT
    $req->execute();//Execute après le bindParam // bindValue ?
    return $req;
}


//--------- Les produits de la boutique
function LaBoutique($conn) {
       $sql = "SELECT * FROM produits";
    $req = $conn->prepare($sql);//Requête préparée donc sécurisée ?
     $req->execute();//Execute après le bindParam // bindValue ?
    return $req;
}
?>