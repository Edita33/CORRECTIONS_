<?php
//------------- COMPOSANT D'ACCES A LA BDD <-------- REFERENTIEL
//La connexion...
require_once 'config/connex.php';
//------------------------------------------------------------

//Description de l'objet / Classe / différents tables
class Customers {
    public $IdClient;
    public $Nom;
    public $Prenom;
    public $Email;
    public $Conn_Client;//Importer transvaser la connexion config dans la classe
    public $MonTableauClients = [];

    //--------- Constructor
    public function __construct($id,$unnom,$unprenom,$unemail) {
        global $conn;
        $this->Conn_Client = $conn;
        $this->IdClient = $id;
        $this->Nom = $unnom;
        $this->Prenom = $unprenom;
        $this->Email = $unemail;
       // $this->MonTableauClients =$untableau;
    }
    //--------------------


    //---------- Méthodes
    public function ViewAllCustomers() {
        $stmt = $this->Conn_Client->prepare("SELECT * FROM clients ORDER BY nom ASC");//Requête préparée sans paramètre
        if($stmt->execute()) {
            //$res_customer = $stmt->get_result();//Sortir le résultat de execute...dans $res_client
            while($tableau = $stmt->fetch(PDO::FETCH_ASSOC)) {
                $this->MonTableauClients[] = $tableau;//J'ai mis le résultat du parcours dans un tableau...
            }
        }
        //$stmt->close();//Fermer le stmt
    }

    //------ Requete avec un paramètre...
    public function FindCustomers($idclient,$telephone) {
        $stmt = $this->Conn_Client->prepare("SELECT * FROM clients WHERE id = ? OR telephone = ?");//Requête préparée avec paramètre
        //Link the SQl Param... with bind_param...
        $stmt->bindParam(1,$idclient, PDO::PARAM_INT);
        $stmt->bindParam(2,$telephone, PDO::PARAM_STR);
       if($stmt->execute()) {
            //$res_customer = $stmt->get_result();//Sortir le résultat de execute...dans $res_client
            while($tableau = $stmt->fetch(PDO::FETCH_ASSOC)) {
                $this->MonTableauClients[] = $tableau;//J'ai mis le résultat du parcours dans un tableau...
            }
        }
        //$stmt->close();//Fermer le stmt
    }

    //------ Requete avec un paramètre...
    public function DeleteCustomers($param) {
        $stmt = $this->Conn_Client->prepare("DELETE FROM clients WHERE id = ?");//Requête préparée avec paramètre
        //Link the SQl Param... with bind_param...
        $stmt->bindParam(1,$param, PDO::PARAM_INT);
        if($stmt->execute()) {
            echo "✔ Delete customer OK !";
        } else {
            echo "❌ Delete error !";
        }
        //$stmt->close();//Fermer le stmt
    }


        //------ Requete avec un paramètre...
    public function InsertCustomers($nom,$prenom,$email) {
        $stmt = $this->Conn_Client->prepare("INSERT INTO clients (nom, prenom, email) VALUES (?, ?, ?)");//Requête préparée avec paramètre
        //Link the SQl Param... with bind_param...
        $stmt->bindParam(1,$nom,PDO::PARAM_STR);
        $stmt->bindParam(2,$prenom, PDO::PARAM_STR);
       $stmt->bindParam(3,$email,PDO::PARAM_STR);
       if($stmt->execute()) {
            echo "✔ Insert customer OK !";
        } else {
            echo "❌ Insert error !";
        }
        //$stmt->close();//Fermer le stmt
    }
 
 
         //------ Requete avec un paramètre...
    public function UpdateCustomers($nom,$prenom,$email,$id) {
        $stmt = $this->Conn_Client->prepare("UPDATE clients SET nom = ?, prenom = ?, email = ? WHERE id = ?");//Requête préparée avec paramètre
        //Link the SQl Param... with bind_param...
        $stmt->bindParam(1,$nom,PDO::PARAM_STR);
        $stmt->bindParam(2,$prenom, PDO::PARAM_STR);
       $stmt->bindParam(3,$email,PDO::PARAM_STR);
       $stmt->bindParam(4,$id,PDO::PARAM_STR);
       if($stmt->execute()) {
            echo "✔ Update customer OK !";
        } else {
            echo "❌ Update error !";
        }
       // $stmt->close();//Fermer le stmt
    }

    //---------------------

    

}

?>