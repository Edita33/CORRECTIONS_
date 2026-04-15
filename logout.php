<?php
session_start();
//Inutilz
$_SESSION['nom'] = null;
$_SESSION['email'] = null;
//
session_destroy();
header("location:index.php?bienvenue");//
exit;

?>