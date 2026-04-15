<?php
session_start();


if (!isset($_SESSION['nom']) || !isset($_SESSION['email'])) {//OU nom OU prenom
    header("location:../login.php");//Doubon foncitonnel par rapport à index.php
    exit;
}

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    
<h2>Veuillez vous connecter ?</h2>
<form action="login.php" method="post">
    <div class="z-input">
        <input type="email" name="sEmail" placeholder="email@votreamil.com">
    </div>

    <div class="z-input">
        <input type="password" name="sMotDeOasse" placeholder="Votre mot de passe">
    </div>

    <button type="submit">Se connecter</button>

</form>


</body>
</html>