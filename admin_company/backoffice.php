<?php
session_start();
$_SESSION['mode'] = false;//Non connecté
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Backoffice avec iFrame | Css Manager</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

    <!-- MENU LATERAL -->
    <aside class="sidebar">
        <div class="sidebar-header">
            <h2>🔒 BackOffice</h2>
        </div>

        <!-- Liens du menu -->
        <nav class="menu-nav">
            <a href="office-app/accueil.php?session=<?=$_SESSION['mode'];?>&page=accueil" class="menu-item active" target="content-frame">
                🏠 Accueil
            </a>
            <a href="office-app/produits.php?session=<?=$_SESSION['mode'];?>&page=produits" class="menu-item" target="content-frame">
                🛒 Produits
            </a>
 
             <a href="office-app/controler.php?session=<?=$_SESSION['mode'];?>&page=stock" class="menu-item" target="content-frame">
                🛒 Gestion Stock
            </a>

           <a href="office-app/clients.php?session=<?=$_SESSION['mode'];?>&page=clients" class="menu-item" target="content-frame">
                👥 Clients
            </a>
            <a href="office-app/commandes.php?session=<?=$_SESSION['mode'];?>&page=commandes" class="menu-item" target="content-frame">
                📦 Commandes
            </a>
            <a href="office-app/controler.php?session=<?=$_SESSION['mode'];?>&page=parametres" class="menu-item" target="content-frame">
                ⚙️ Paramètres
            </a>

            <span class="menu-item" target="content-frame btn-no" onclick="clickbutton(1)">
                ⚙️ Site web
            </span>

            <span class="menu-item" target="content-frame btn-no" onclick="clickbutton(2)">
                🚪 Déconnexion
            </a>
        </nav>
    </aside>

    <!-- CONTENU PRINCIPAL DANS IFRAME -->
    <main class="main-content">
        <iframe 
            name="content-frame" 
            id="content-frame" 
            src="office-app/accueil.php?session=<?=$_SESSION['mode'];?>&page=accueil" 
            frameborder="0" 
            scrolling="auto"
            style="width:100%; height:100%;">
            <!-- Contenu alternatif si l'iFrame n'est pas supportée -->
            Votre navigateur ne supporte pas les iframes. Veuillez utiliser un navigateur plus récent.
        </iframe>
    </main>



    <script>
        function clickbutton($click) {

            if ($click==1) {
                window.location.href = "../"; 
            }

           if ($click==2) {
                window.location.href = "../logout.php"; 
            }


        }


    </script>
</body>
</html>