<?php
//------------- COMPOSANT D'ACCES A LA BDD <-------- REFERENTIEL
//La connexion...
require_once 'config/connex.php';
//------------------------------------------------------------

//--- La DATABASE
$DATABASE_CREATE = "
CREATE DATABASE IF NOT EXISTS exo_rama CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE exo_rama;
";

//Le create
$TABLE_STOCK = "
CREATE TABLE IF NOT EXISTS `stock` (
  `id_stock` int(11) NOT NULL COMMENT 'Primary Key',
  `fk_IdProduit` int(11) DEFAULT NULL,
  `DateStock` date DEFAULT NULL,
  `LibelleProduit` varchar(255) DEFAULT NULL,
  `QteStock` int(11) DEFAULT NULL,
  `PrixUnitaire` decimal(10,2) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
";

//Le primary
$TABLE_STOCK_PRIMARY = "
ALTER TABLE `stock`
  MODIFY `id_stock` int(11) NOT NULL AUTO_INCREMENT COMMENT 'Primary Key';
COMMIT;
";


class Class_stock {
    public $TableauStock = [];
    public $Conn_Stock;
    public $IdProd;
    public $TableSQL_a;//Pour le create
    public $TableSQL_b;//Pour le primary... ou autre ! facultatif car doublon avec $TableSQL_a

    public function __construct($idprod = Null) {
        global $TABLE_STOCK;
        global $conn;
        $this->Conn_Stock = $conn;
        $this->TableSQL_a = $TABLE_STOCK;
        $this->IdProd = $idprod;
        $this->VerifSiStock($idprod);//Auto execution de la classe
       //$this->FindStockProduct($idprod);//Auto execution de la classe
    }

    //---------- Mettre un stock produit, d'un stock qui n'existe pas encore (ça n'existe pas ?)
    public function VerifSiStock($idprod) {
        $stmt = $this->Conn_Stock->prepare("SELECT * FROM stock WHERE fk_IdProduit = ?");
        //----- Verif si la req prepa a réussie
        $this->ErreurStock(1, $stmt);
         //---------------------------
         //----Erreur de stmt
        //include "erreur_stmt.php";//Oui ça marche
        //-----------------
       //---> OK BON -->   $stmt->bindParam(1,$idprod);
        if ($stmt->execute($idprod)) {
            //Verifier s'il y a un produit en stock...
            //$res_verif = $stmt->get_result();
            $NbTrouver = $stmt->rowCount();
            //$stmt->close();
            if ($NbTrouver == 0) {//Le produit n'existe pas en stock
                //Peu probable dans la réalité, j'ajoute une quantité par défaut... (j'ai le sum de remplir manuellement la table stock !)
                //Il faut chercher le produit
                $this->FindProduct($idprod,10);
                 //--------------------------------------------------------------------
            } else {
                echo "✅ L'article est bien présent dans le stock !";
                //----- Il faut vérifier si le stock est suffisant....
                //$stmt->close();
                $this->FindStockProduct($idprod);

                //---------------------------------------------------/
            }
        }

    }
    //--------------------------------------------------------------------------------------


    //---------- Chercher le produit dans le stock !
    public function FindStockProduct($idprod) {
    $LigneStock = "
    <table>
            <th>Date</th>
            <th>Libellé</th>
            <th>Qté</th>
            <th>Prix Unitaire</th>
            <th>Valeur</th>";
    
        $stmt = $this->Conn_Stock->prepare("SELECT * FROM stock WHERE fk_IdProduit = ?");
        //----Erreur de stmt
        $this->ErreurStock(4, $stmt);
       //include "erreur_stmt.php";
        //-----------------
        //--->OK BON --> $stmt->bindParam(1,$idprod);
        if ($stmt->execute($idprod)) {
            //$res_stock = $stmt->get_result();
            while($fiche_stock = $stmt->fetch(PDO::FETCH_ASSOC)) {
                $this ->TableauStock[] = $fiche_stock;//Je stock les données, pour les réutiliser au gré...
                //Facultatif : je me mets un "joli" petit tableau html (à formater en css) si je veux consulter l'état du stock
                $LigneStock .= "
                    <tr>
                        <td>{$fiche_stock['Date']}</td>
                    </tr>

                    <tr>
                        <td>{$fiche_stock['Libellé']}</td>
                    </tr>

                    <tr>
                        <td>{$fiche_stock['Qté']}</td>
                    </tr>

                    <tr>
                        <td>{$fiche_stock['Prix_Unitaire']}</td>
                    </tr>

                    <tr>
                        <td>{$fiche_stock['Valeur']}</td>
                    </tr>
                ";

            }
        }
        $LigneStock .= "</table>";//Je ferme le tableau html-css
       // $stmt->close();
       return $fiche_stock['Qté'] > 0;
 
    }

    //---------------- Liste des articles en stock
   /* public function ListStockProduct($idprod) {
    $LigneStock = "
    <table>
            <th>Date</th>
            <th>Libellé</th>
            <th>Qté</th>
            <th>Prix Unitaire</th>
            <th>Valeur</th>";
    
        $stmt = $this->Conn_Stock->prepare("SELECT * FROM stock WHERE fk_IdProduit = ?");
        //----Erreur de stmt
        $this->ErreurStock(4, $stmt);
       //include "erreur_stmt.php";
        //-----------------
        $stmt->bind_param('i',$idprod);
        if ($stmt->execute()) {
            $res_stock = $stmt->get_result();
            while($fiche_stock = $res_stock->fetch_assoc()) {
                $this ->TableauStock[] = $fiche_stock;//Je stock les données, pour les réutiliser au gré...
                //Facultatif : je me mets un "joli" petit tableau html (à formater en css) si je veux consulter l'état du stock
                $LigneStock .= "
                    <tr>
                        <td>{$fiche_stock['Date']}</td>
                    </tr>

                    <tr>
                        <td>{$fiche_stock['Libellé']}</td>
                    </tr>

                    <tr>
                        <td>{$fiche_stock['Qté']}</td>
                    </tr>

                    <tr>
                        <td>{$fiche_stock['Prix_Unitaire']}</td>
                    </tr>

                    <tr>
                        <td>{$fiche_stock['Valeur']}</td>
                    </tr>
                ";

            }
        }
        $LigneStock .= "</table>";//Je ferme le tableau html-css
        return $this->QteStock > 0;
        $stmt->close();

    }*/
    //--------------------------------------------------------------


    //------------- Créer les tables, NB : Je n'utilise que le create table et pas la création du primary...
    //----- En général je fais cela avec une connexion PDO, donc par curiosité, je teste avec new mysqli !
    public function CreateTable() {
        $stmt = $this->Conn_Stock->prepare($this->TableSQL_a);
        $this->ErreurStock(9, $stmt);
        //----Erreur de stmt
        include "erreur_stmt.php";
        //-----------------
       if($stmt->execute()) {
            echo "✅ La table stock a été créée !";
        } else {
            echo "❌ ERREUR : La table stock n'a pas été créée !";
        }

    }
    //------------------------------------------------




    public function StockEntree($idprod,$libelle,$Qte, $prixunitaire) {
        $Date = date("Y-m-d");
        $stmt = $this->Conn_Stock->prepare("INSERT INTO stock (fk_IdProduit, DateStock, LibelleProduit, QteStock, PrixUnitaire) VALUES(?, ?, ?, ?, ?)");
        //----Erreur de stmt
       $this->ErreurStock(3, $stmt);
       // include "erreur_stmt.php";
        //-----------------
         $stmt->bindParam(1,$idprod,PDO::PARAM_INT);
        $stmt->bindParam(2,$Date,PDO::PARAM_STR);
        $stmt->bindParam(3,$libelle,PDO::PARAM_STR);
        $stmt->bindParam(4,$Qte,PDO::PARAM_INT);
        $stmt->bindParam(5,$prixunitaire,PDO::PARAM_INT);
       if($stmt->execute()) {
            echo "✅ L'entrée en stock a été effectuée !";
            //Est-ce que je redirige vers une autre page ou je lance le processus suivant ?
        } else {
            echo "❌ ERREUR : L'entrée en stock n'a pas été effectuée !";
        }

    }

    //------ On Cherche le produit dans la table produit et non dans stock
    public function FindProduct($idprod,$Qte) {
        $stmt = $this->Conn_Stock->prepare("SELECT * FROM produits WHERE IdProduit = ?");
        $this->ErreurStock(2, $stmt);
       $stmt->bindParam(1,$idprod,PDO::PARAM_INT);
        if ($stmt->execute()) {
            //$res_prod = $stmt->get_result();
            $NbTrouver = $stmt->rowCount();//Pas utilisé
            $tableau = $stmt->fetch(PDO::FETCH_ASSOC);
            //--- Je stock les informations du produit...
            /*$this->IdProd = $tableau['IdProduit'];//hmmmmm
            $this->Libelle = $tableau['LibelleProduit'];
            $this->PrixUnitaire = $tableau['PrixUnitaire'];*/
            //$stmt->close();
            //-------------------------------------
            if ($Qte == 0) {$Qte = 10;}//Par défaut...
            $this->StockEntree($tableau['IdProduit'],$tableau['LibelleProduit'],$Qte, $tableau['PrixUnitaire']);
            //$this->StockEntree(10,$tableau['IdProduit'],$tableau['LibelleProduit'],$tableau['PrixUnitaire']);

       }
  
    }



    //-------------------- Gestion des erreurs...
    /*
    // erreur_stmt.php
    error_log("Erreur dans Class_stock::VerifSiStock : " . $error_message);
    // Afficher une page d'erreur personnalisée
    include 'pages/erreur_generale.php';
    exit; // Toujours arrêter l'exécution après une grosse erreur (erreur critique, erreur fatale)
    */
    //---NB : Possbilité de créer ici des logs également... Stéphane 01/11/2025
    public function ErreurStock($code_erreur, $stmt) {
        switch ($code_erreur) {
            case 1 :
                if(!$stmt) {
                        die("❌ Erreur système lors de la vérification du stock..." . $this->Conn_Stock);
                        //Est-ce que je redirige vers une autre page de l'application ?
                    }
                break;


            case 2 :
                if(!$stmt) {
                        die("❌ Erreur système lors de la recherche du produit pour le stock..." . $this->Conn_Stock);
                        //Est-ce que je redirige vers une autre page de l'application ?
                    }
                break;

            default :
                if(!$stmt) {
                        die("❌ Erreur système non définie dans l'application stock..." . $this->Conn_Stock);
                        //Est-ce que je redirige vers une autre page de l'application ?
                    }
                break;

        }



    }


}



?>


