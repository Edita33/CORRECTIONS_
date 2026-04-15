<?php
/*
Avec la commande json_decode de php, on s'assure du parsing JSON pour PhP de panier_js_export.php
Ensuite la commande file_get_contents, permet de charger le fichier JSON avant d'être décodé...
*/

// Import du panier dans PHP
$donnees = json_decode(file_get_contents('panier_js_export.php'), true);
$_SESSION['panier'] = $donnees; // Stocker en session PHP (facultatif)
print $donnees;

/*
Ne pas oublier que Live server n'est pas un véritable serveur web. Donc pour exécuter l'application ecommscript en REEL
il faut utiliser APACHE...
*/

?>