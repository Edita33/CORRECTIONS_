<?php
//------Domain Systeme name Connector...
//----- driver = Type de vase de données ???? mysql   sqlserver postgre mongodb  SQLlite (chemin) Access (chemin)
//-----host = machine = localhost 127.0.0.1
//-----dbname = Nom de la base de données
//-----port = Le numéro du port
//-----user = Nom de l'utilisateur
//-----password = Mot de passe
$dsn = "mysql:host=localhost;dbname=exo_rama";
$user = "root";
$pwd = "";
$port = 3307;//"port=3307"
//-------
//Je tente la connexion !
//try rentre dans la "catégorie" des EXCEPTIONS = Gestion des erreurs
try {//Essayer... de se connecter...
    $conn = new PDO($dsn,$user,$pwd); 
} catch (PDOException) {
    echo "Erreur de connexion à la base de données !";
}


?>