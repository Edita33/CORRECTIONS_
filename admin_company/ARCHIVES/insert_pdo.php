<?php
//
require_once 'config/connex.php';//$conn de PDO
/* 
INSERT 
Intégrité de données / Cohérence des données = SECURTIE DES DONNEES / SECURITE DES APPLICATIONS 

VERICATTION DES DOUBLONS ? Risque de doublon ?

Intégrité de données / Cohérence des données = On une influence sur la sécurité de l'application
et crée des failles de sécurité si on ne vérifie pas les INSERT

Exemple d'application LOGIN = INTERFACE STRATEGIQUE
INSERT de email ? On ne vérifie pas que ça existe déjà = Cohérence des données effacées ?
Pourquoi !
SELECT * FROM users WHERE email = toto@gmail.com AND motdepasse = 1234
$NbTrouver = $stmt->numrows
$NbTrouver = 2
si == 1 alors BIENVENUE SINON identifiant ou mot de passe incorrect ?

POUR RESOUDRE LE PROBLEME IL FAUT VERIFIER L'INFORMATION (UNIQUE) AVANT D'INSERER L'INFORMATION

PARAM_INT, PARAM_STR, PARAM_BOOL
*/

//1er SELECT ?

if (!empty($_POST['sNom']) && !empty($_POST['sPrenom']) && !empty($_POST['sEmail'])) {
   $nom = $_POST['sNom'];//'DUPONDTROISD';
   $prenom = $_POST['sPrenom'];//'Laurence';
   $adresse = $_POST['sAdresse'];//'22 rue du PONT';
   $email = $_POST['sEmail'];//'duplau@gmail.com';
   $telephone = $_POST['sTelephone'];//'07884085926';
} else {
    header("location:index.php?error=insert");
    exit;
}

// Les ? font parties du système de sécurité de la requête préparée afin d'éviter les iSQL... = Injection SQL / XSS
$sql = "SELECT * FROM clients WHERE nom = ? AND email = ?";
$stmt = $conn->prepare($sql);//
$stmt->bindValue(1,$nom,PDO::PARAM_STR);
$stmt->bindValue(2,$email,PDO::PARAM_STR);
if ($stmt->execute()) {//Si l'exécution s'est bien déroulée !
   $NbTrouver = $stmt->rowCount();
    $tableau = $stmt->fetch(PDO::FETCH_ASSOC);//Va sortir l'information dans le tableau. PS : Pas de parcouri car vérification de doublon ?
    //Vérifier s'il y a un doublon, triplon ...
    if ($NbTrouver > 1) {
        //Problème de doublon ?
        //Traitement de l'incohérence ?
        TraiterDoublon();//Fonction qure l'on pourrait créer pour traiter l'incohérence
    }
    //----Ou directement la logique === 0
    if ($NbTrouver == 0) {
        //La personne n'existe pas = ON PEUT AJOUTER L'INFORMATION
        IsertionNouveauClient($conn, $nom, $prenom,$email,$telephone, $adresse);
    }

    //----Ou directement la logique === 1
    if ($NbTrouver == 1) {
        //La personne existe  = ON l'envoie sur l'interface connexion LOGIN
        session_start();
        $_SESSION['estconnecter'] = true;
        $_SESSION['nom'] = $tableau['nom'];
        $_SESSION['prenom'] = $tableau['prenom'];
        $_SESSION['email'] = $tableau['email'];
        $_SESSION['adresse'] = $tableau['adresse'];
        $_SESSION['id'] = $tableau['id'];
        VersMonCompte($conn);///Redirection vers le compte du client à défaut : la page de connexion login.php
    }



}



//Les param ? semblent sécurisées la requête préparées...
function IsertionNouveauClient($conn, $nom, $prenom,$email,$telephone, $adresse) {
    //
   $sql = "INSERT INTO clients (nom, prenom, email, telephone, adresse) VALUES (?, ?, ?, ?, ?)";
   $stmt = $conn->prepare($sql);
   $stmt->bindValue(1,$nom,PDO::PARAM_STR);
   $stmt->bindValue(2,$prenom,PDO::PARAM_STR);
   $stmt->bindValue(3,$email,PDO::PARAM_STR);
   $stmt->bindValue(4,$telephone,PDO::PARAM_STR);
   $stmt->bindValue(5,$adresse,PDO::PARAM_STR);
    //
   if ($stmt->execute()) {
    print "✔ Votre compte a bien été créé...";//Ne s'affichera pas si header location
    //Ou header location
    session_start();
    $_SESSION['estconnecter'] = true;
    $_SESSION['nom'] = $nom;
    $_SESSION['prenom'] = $prenom;
    $_SESSION['email'] = $email;
    $_SESSION['adresse'] = $adresse;
    $_SESSION['id'] = $conn->lastInsertId();//Dernier ID ajouté...
   header("location:moncompte/");
    exit;
   }


}



//Les param ? semblent sécurisées la requête préparées... A NE PAS FAIRE
function IsertionNouveauClient_2($conn) {//PAS SECURISE CAR LES DONNEEES VIENNENT DE L'EXTERIEUR = FORMULAIRE
   $nom = 'DUPONDTROISD';
   $prenom = 'Laurence';
   $adresse = '22 rue du PONT';
   $email = 'duplau@gmail.com';
   $telephone = '07884085926';
   //
   $sql = "INSERT INTO clients (nom, prenom, email, telephone, adresse) VALUES ({$_POST['nom']}, {$_POST['prenom']}, {$_POST['email']}, {$_POST['telephone']}, {$_POST['adresse']})";
   $stmt = $conn->prepare($sql);
   $stmt->bindValue(1,$nom,PDO::PARAM_STR);
   $stmt->bindValue(2,$prenom,PDO::PARAM_STR);
   $stmt->bindValue(3,$email,PDO::PARAM_STR);
   $stmt->bindValue(4,$telephone,PDO::PARAM_STR);
   $stmt->bindValue(5,$adresse,PDO::PARAM_STR);
    //
   if ($stmt->execute()) {
    print "✔ Votre compte a bien été créé...";
    //Ou header location
    header("location:moncompte/");
    exit;
   }

   
}


//Les param ? semblent sécurisées la requête préparées... A FAIRE
function IsertionNouveauClient_3($conn) {//PAS SECURISE CAR LES DONNEEES VIENNENT DE L'INTERIEUR DU SYSTEME
   $nom = 'DUPONDTROISD';
   $prenom = 'Laurence';
   $adresse = '22 rue du PONT';
   $email = 'duplau@gmail.com';
   $telephone = '07884085926';
   //
   $sql = "INSERT INTO clients (nom, prenom, email, telephone, adresse) VALUES ({$nom}, {$prenom}, {$email}, {$telephone}, {$adresse})";
   $stmt = $conn->prepare($sql);
    //
   if ($stmt->execute()) {
    print "✔ Votre compte a bien été créé...";
    //Ou header location
    header("location:moncompte/");
    exit;
   }

   
}

//Les param ? semblent sécurisées la requête préparées... A FAIRE OK 
function IsertionNouveauClient_4($conn) {//PAS SECURISE CAR LES DONNEEES VIENNENT DE L'INTERIEUR DU SYSTEME
   $nom = 'DUPONDTROISD';
   $prenom = 'Laurence';
   $adresse = '22 rue du PONT';
   $email = 'duplau@gmail.com';
   $telephone = '07884085926';
   //
   $sql = "INSERT INTO clients (nom, prenom, email, telephone, adresse) VALUES (?, ?, ?, ?, ?)";
   $stmt = $conn->prepare($sql);
    //
   if ($stmt->execute($nom, $prenom, $email, $telephone, $adresse)) {
    print "✔ Votre compte a bien été créé...";
    //Ou header location
    header("location:moncompte/");
    exit;
   }

   
}


function VersMonCompte($conn) {
    header("location:moncompte/");
}


function TraiterDoublon() {
    print "❌ Erreur de systèmme : Votre dossier existe déjà, veuillez contacter le support technique...";
}

?>
