<?php
session_start();
$_SESSION['estconnecter'] = false;
$_SESSION['nom'] = null;
$_SESSION['email'] = null;

//---------------------
session_destroy();//Peut déstabilliser l'application si mal employé...
//---------------------

header("location:../index.php?logout=off");//ou page boutique  boutique.php
exit;
?>
