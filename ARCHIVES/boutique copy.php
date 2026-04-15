<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>EcommScript - Boutique En Ligne</title>
    <style>
        /* --- CSS GLOBAL --- */
        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }

        body {
            background-color: #ffffff; /* Fond blanc */
            color: #333;
            line-height: 1.6;
            display: flex;
            flex-direction: column;
            min-height: 100vh; /* Permet au footer de rester en bas */
        }

        /* --- HEADER --- */
        header {
            background: linear-gradient(135deg, #000000 0%, #1a1a1a 100%); /* Dégradé noir */
            color: white;
            padding: 15px 30px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap; /* Pour s'adapter sur mobile */
            width: 100%; /* S'étend sur toute la largeur */
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.3); /* Ombre subtile */
        }

        .logo-container {
            display: flex;
            align-items: center;
            gap: 15px;
        }

        /* Logo SVG personnalisé je ne l'utilise pas*/
        .logo-svg {
            width: 40px;
            height: 40px;
        }

        .logo-text {
            font-size: 1.8rem;
            font-weight: 700;
        }

        nav {
            display: flex;
            gap: 20px;
        }

        nav a {
            color: white;
            text-decoration: none;
            font-weight: 500;
            padding: 8px 15px;
            border-radius: 5px;
            transition: background-color 0.3s ease;
        }

        nav a:hover {
            background-color: rgba(255, 255, 255, 0.1);
        }

        /* --- CONTENU PRINCIPAL --- */
        .main-content {
            flex: 1; /* Prend l'espace restant */
            padding: 30px 20px;
            max-width: 1400px;
            width: 100%;
            margin: 0 auto; /* Centrer le contenu */
        }

        /* --- PANIER (en haut pour l'instant) --- */
        .cart-summary {
            background: #f8f9fa;
            border: 1px solid #e9ecef;
            border-radius: 8px;
            padding: 20px;
            margin-bottom: 30px;
            box-shadow: 0 2px 5px rgba(0,0,0,0.05);
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 15px;
        }

        .cart-info {
            font-size: 1.2rem;
            font-weight: 600;
        }

        .cart-info span {
            color: #28a745;
        }

        .btn-cart-action {
            padding: 10px 20px;
            background-color: #dc3545;
            color: white;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            font-weight: 600;
            transition: background-color 0.3s ease, transform 0.2s;
        }

        .btn-cart-action:hover {
            background-color: #c82333;
            transform: translateY(-2px);
        }

        .btn-cart-action:active {
            transform: translateY(0);
        }

        /* --- GRILLE DES PRODUITS --- */
        .product-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(280px, 1fr));
            gap: 30px;
        }

        /* --- CARTE DE PRODUIT --- */
        .product-card {
            background: white;
            border: 1px solid #e1e5e9;
            border-radius: 10px;
            overflow: hidden;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.08);
            transition: transform 0.3s ease, box-shadow 0.3s ease;
            display: flex;
            flex-direction: column;
            height: 100%;
        }

        .product-card:hover {
            transform: translateY(-8px);
            box-shadow: 0 12px 25px rgba(0, 0, 0, 0.15);
        }

        .product-image {
            width: 100%;
            height: 200px;
            object-fit: cover;
            border-bottom: 1px solid #eee;
        }

        .product-info {
            padding: 20px;
            flex-grow: 1;
            display: flex;
            flex-direction: column;
        }

        .product-name {
            font-size: 1.3rem;
            font-weight: 700;
            margin-bottom: 10px;
            color: #212529;
        }

        .product-price {
            font-size: 1.4rem;
            font-weight: 700;
            color: #28a745;
            margin-bottom: 15px;
        }

        .btn-add-to-cart {
            display: inline-block;
            padding: 12px 20px;
            background: linear-gradient(135deg, #343a40 0%, #212529 100%);
            color: white;
            text-decoration: none;
            text-align: center;
            border-radius: 8px;
            font-weight: 600;
            border: none;
            cursor: pointer;
            transition: opacity 0.3s ease, transform 0.2s ease;
            margin-top: auto;
        }

        .btn-add-to-cart:hover {
            opacity: 0.9;
            transform: scale(1.03);
        }

        .btn-add-to-cart:active {
            transform: scale(0.98);
        }

        /* --- PANIER (SECTION DETAILLEE - OPTIONNELLE) --- */
        #monpanier {
            margin-top: 40px;
            padding: 20px;
            background: #f8f9fa;
            border-radius: 10px;
            border: 1px solid #e9ecef;
        }

        #monpanier h2 {
            margin-bottom: 15px;
            color: #495057;
        }

        .panier-items {
            margin-bottom: 10px;
            padding: 10px;
            background: white;
            border-radius: 5px;
            border: 1px solid #dee2e6;
        }

        /* --- FOOTER --- */
        footer {
            background: #212529; /* Noir foncé */
            color: #adb5bd;
            text-align: center;
            padding: 20px;
            width: 100%; /* S'étend sur toute la largeur */
            margin-top: auto; /* Pousse le footer en bas */
            font-size: 0.9rem;
        }

        .logo {
            width: 10%;
        }

        .flat-icone {
            width: 64px;
        }

        /* --- RESPONSIVE --- */
        @media (max-width: 768px) {
            header {
                flex-direction: column;
                gap: 15px;
                text-align: center;
            }

            nav {
                flex-wrap: wrap;
                justify-content: center;
            }

            .cart-summary {
                flex-direction: column;
                align-items: flex-start;
            }

            .btn-cart-action {
                align-self: flex-end;
            }

            .product-grid {
                grid-template-columns: 1fr; /* Une seule colonne sur mobile */
            }
        }
    </style>
</head>
<body>

    <!-- HEADER -->
    <header>
        <div class="logo-container">
            <!-- Logo récupéré sur freepik et découpé rapidement... -->
            <img class="logo" src="images/logo.png" alt="">
            <div class="logo-text">Micro projet "EcommScript" 1.0</div>
        </div>
        <nav>
            <a href="#">Accueil</a>
            <a href="#">Produits</a>
            <a href="#">Contact</a>
             <a href="exercice.html">Exercice</a>
       </nav>
    </header>

    <!-- CONTENU PRINCIPAL -->
    <div class="main-content">
        <div class="cart-summary">
          <span id="div-info-action"></span>
           <div class="cart-info"><span id="compte-article">0</span></div>
            <button id="viderpanier" class="btn-cart-action" onclick="viderPanier()">🗑️ Vider le panier</button>
        </div>

        <div class="product-grid" id="container">
            <!-- Les produits seront insérés ici avec JavaScript -->
        </div>

        <div id="monpanier">
            <h2><img src="images/chariot.png" class="flat-icone"> Votre Panier</h2>
            <p>Votre panier est vide.</p>
            <!-- Les articles du panier seront affichés ici -->
        </div>
    </div>

    <!-- FOOTER -->
    <footer>
        <p>Exercice EcommScript V1.0 - Entrainement Javascript DOM</p>
    </footer>

    <script>
        // --- DONNEES DE L'APPLICATION ---
        let Panier = []; // Mon panier
        let InfoAction = document.getElementById('div-info-action');

        // --- VERIFICATION DE LA DATA AU CHARGEMENT ---
        //---- CETTE DATA EST FACULTATIVE CAR JE PROPOSE UN CODE EN VUE D'UTILISER JSON PHP
        (function() {
            const MaSauvegarde = localStorage.getItem('Key_monPanier');
            if (MaSauvegarde) {
                try {
                    const PanierRecuperer = JSON.parse(MaSauvegarde);
                    if (Array.isArray(PanierRecuperer)) {
                        Panier = PanierRecuperer;
                    } else {
                        console.warn("Données du panier invalides dans localStorage (pas un tableau).");
                        localStorage.removeItem('Key_monPanier');
                    }
                } catch (e) {
                    console.error("Erreur lors du chargement du panier depuis localStorage:", e);
                    localStorage.removeItem('Key_monPanier');
                }
            }
            // Mettre à jour l'affichage du panier
            ListerProduitPanier();
        })();


        const products = [
            { id: 1, libelle: "T-Shirt Cool", prix: 19.99, photo_prod: "tee-shirt.jpg" },
            { id: 2, libelle: "Casquette Stylish", prix: 14.99, photo_prod: "casquette.jpg" },
            { id: 3, libelle: "Chaussures de Sport", prix: 59.99, photo_prod: "chaussure.jpg" },
            { id: 4, libelle: "Bretelles", prix: 39.99, photo_prod: "bretelles.jpg" },
            { id: 5, libelle: "Pantalon unisexe", prix: 199.99, photo_prod: "pantalon.jpg" },
            { id: 6, libelle: "Tunique médicale", prix: 89.99, photo_prod: "tunique.jpg" }
        ];

        // --- GENERATION DU CONTENU HTML DES PRODUITS ---
        function chargerProduits() {
            let Ligne = "";
            products.forEach(data => {
                // Vérifiez que le chemin vers les images est correct
                const imageUrl = `produits/${data.photo_prod}`;
                Ligne += `<div class="product-card">`;
                Ligne += `<img src="${imageUrl}" alt="${data.libelle}" class="product-image" onerror="this.src='https://placehold.co/300x200?text=Image+Indisponible';">`;
                Ligne += `<div class="product-info">`;
                Ligne += `<div class="product-name">${data.libelle}</div>`;
                Ligne += `<div class="product-price">${data.prix.toFixed(2)} €</div>`;
                Ligne += `<button onclick="addprod(${data.id})" class="btn-add-to-cart" id="prod_${data.id}">Ajouter au panier</button>`;
                Ligne += `</div>`; // .product-info
                Ligne += `</div>`; // .product-card
            });
            document.getElementById('container').innerHTML = Ligne;
        }

        // Charger les produits au chargement de la page
        window.onload = chargerProduits;

        // --- FONCTIONS DE GESTION DU PANIER ---

        function addprod(idprod) {
            // Vérifier si le produit est déjà dans le panier
            const EstDansPanier = Panier.some(item => item.id === idprod);
            if (EstDansPanier) {
                //alert('Ce produit est déjà dans votre panier !');
                InfoAction.innerHTML = "Le produit est déjà dans votre panier";
                UpdateInfo();//Je rafraichit au bout de quelques secondes...
                return;
            }

            // Trouver le produit dans la liste principale
            const produit = products.find(p => p.id === idprod);
            if (produit) {
                // Ajouter le produit au panier
                Panier.push({
                    id: produit.id,
                    libelle: produit.libelle,
                    prix: produit.prix
                });

                //--------------------- DATA SAUVE EN VUE D'UTILISER PHP
                // JavaScript : Envoyer le panier au serveur
                envoyerPanierAuServeur()
                /*fetch('panier_js_export.php', {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json' },
                    body: JSON.stringify(Panier)
                });*/
                //-------------------------------------------------------


                //------------------- ZONE JAVASCRIPT
                // Sauvegarder le tableau Panier dans le localStorage
                localStorage.setItem('Key_monPanier', JSON.stringify(Panier));
                // Mettre à jour l'affichage du panier
                ListerProduitPanier();
                //console.log("Contenu du panier:", Panier);
                //alert(`"${produit.libelle}" a été ajouté au panier.`);
                InfoAction.innerHTML = `"${produit.libelle}" a été ajouté au panier.`;
                UpdateInfo();//Rafraichit les infos...
                //---------------------------------
            } else {
                //alert('Produit non trouvé.');
                InfoAction.innerHTML = `L'article demandé ne semble plus en stock...`;
                UpdateInfo();//Rafraichit les infos...
              
            }
        }

        /**
         * Affiche le contenu du panier dans l'élément #monpanier.
         */
        function ListerProduitPanier() {
            const panierElement = document.getElementById('monpanier');
            const compteElement = document.getElementById('compte-article');

            //compteElement.textContent = Panier.length;
            compteElement.innerHTML = `${Panier.length} article(s)`;

            if (Panier.length === 0) {
                panierElement.innerHTML = '<h2><img src="images/chariot.png" class="flat-icone"> Votre Panier</h2><p>Votre panier est vide.</p>';
                return;
            }

            let html = '<h2><img src="images/chariot.png" class="flat-icone"> Votre Panier</h2>';
            Panier.forEach(item => {
                html += `<div class="panier-items">`;
                html += `<strong>${item.libelle}</strong> - ${item.prix.toFixed(2)} €`;
                html += `</div>`;
            });
            panierElement.innerHTML = html;
        }

        function viderPanier() {
            if (confirm("Voulez-vous vraiment vider le panier ?")) {
                Panier = [];
                localStorage.removeItem('Key_monPanier');
                ListerProduitPanier();
                //alert("Le panier a été vidé.");
                InfoAction.innerHTML = `Le panier a été vidé...`;
                UpdateInfo();//Rafraichit les infos...

            }
        }

        //Rafraichit les infos avec un setimeOut
        function UpdateInfo() {
            setTimeout(() =>{
                InfoAction.textContent ="";
            },1500);
        }


        // --- ENVOYER LE PANIER AU SERVEUR ---
        function envoyerPanierAuServeur() {
            fetch('import_panier.php', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json'
                },
                body: JSON.stringify(Panier)
            })
            .then(response => {
                // Vérifier si la réponse est OK (statut 200-299)
                if (!response.ok) {
                    throw new Error(`Erreur HTTP : ${response.status}`);
                }
                return response.json(); // Convertir la réponse en JSON
            })
            .then(data => {
                // Gérer la réponse du serveur
                if (data.success) {
                    alert(`${data.message}\nFichier : ${data.fichier}`);
                    //PS : peut-être remplacé par autre chose de moins flagrant !
                } else {
                    alert(`Erreur : ${data.message}`);
                    //PS : peut-être remplacé par autre chose de moins flagrant !
                }
            })
            .catch(error => {
                // Gérer les erreurs réseau ou de parsing
                //console.error('Erreur lors de l\'envoi du panier :', error);
                alert(`Erreur lors de l'envoi du panier :\n${error.message}`);
                //PS : peut-être remplacé par autre chose de moins flagrant !
            });
        }


    </script>

</body>
</html>