<?php
//-------- LE MODELE
//-------------------------------------------------
//--- Le modèle contient en générale les traitements lourds, les calculs, les requêtes....


//-------- Fonction ?
//Liste les clients.../ etudiants / Consultants / produits...
function ListeDesClients($conn) {
    $sql = "SELECT * FROM clients ORDER BY id DESC, nom ASC";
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





//*********** LES PRODUITS *************************** */
//Liste les clients.../ etudiants / Consultants / produits...
function ListeDesProduits($conn) {
    $sql = "SELECT * FROM produits";
    $req = $conn->prepare($sql);
    $req->execute();
    return $req;
}
//---------------------------------------

//***************************************************** */


//*********** LES COMMANDES *************************** */
//Liste les commandes...
function ListeDesCommandes($conn) {
    $sql = "SELECT * FROM commandes";
    $req = $conn->prepare($sql);
    $req->execute();
    return $req;
}

function ListeDesCinqDernieresCommandes($conn) {
    //$sql = "SELECT * FROM commandes ORDER BY DateCommande ASC LIMIT 5";
    $sql = "
    SELECT id, prenom, nom, IdCommande, DateCommande, ReferenceCommande, Statut, Total
    FROM clients
    INNER JOIN commandes ON clients.id = commandes.fk_IdClient ORDER BY DateCommande ASC
    ";
    $req = $conn->prepare($sql);
    $req->execute();
    return $req;
}
//---------------------------------------

//Somme des commandes...
function SommeDesCommandes($conn) {
    $sql = "SELECT sum(Total) as TotalCommande FROM commandes";
    $req = $conn->prepare($sql);
    $req->execute();
    return $req;
}
//---------------------------------------

//***************************************************** */


//---------- MESSAGERIE ----------------

//Liste des modèles de message...
function ListeDesMessageClients($conn,$cible) {
    $sql = "SELECT * FROM sys_modele_message WHERE cible = ?";
    $req = $conn->prepare($sql);
    $req->bindParam(1,$cible,PDO::PARAM_STR);//Sécurisé + Attente ABSOLUE d'un INT
    $req->execute();
    return $req;
}
//---------------------------------------
//---------------------------------------
//Liste des modèles de message...
function ChercheUnModeleDeMessage($conn,$id) {
    $sql = "SELECT * FROM sys_modele_message WHERE IdModel = ?";
    $req = $conn->prepare($sql);
    $req->bindParam(1,$id,PDO::PARAM_INT);//Sécurisé + Attente ABSOLUE d'un INT
    $req->execute();
    return $req;
}
//---------------------------------------

?>