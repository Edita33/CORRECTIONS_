<?php
session_start();


if (!isset($_SESSION['nom']) || !isset($_SESSION['email'])) {//OU nom OU prenom
    header("location:/login.php");//Doubon foncitonnel par rapport à index.php
    exit;
}

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Espace "Mon Compte" du client <?=htmlspecialchars($_SESSION['nom']) ?? '';?> <?=htmlspecialchars($_SESSION['prenom']) ?? '';?></title>
</head>
<body>
    
<?php if ($_SESSION['estconnecter'] == true) {;?>
    <a class="deconnexion" href="logout.php">Déconnexion</a><!-- Je n'ai pas mis de lien pour la déconnexion-->
<?php };?>



<h3>Compte <?=htmlspecialchars($_SESSION['nom']) ?? '';?> <?=htmlspecialchars($_SESSION['prenom']) ?? '';?></h3>

<hr>


</body>
</html>