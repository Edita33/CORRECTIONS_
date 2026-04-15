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

        .compte-article {
            font-size: 1.2rem;
            font-weight: 600;
            color: #ffffffff;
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
            <div class="logo-text">Projet "EcommScript" 1.1 + Back-Office</div>
        </div>
        <nav><!-- ATTENTION il n'est pas courant de créer des menus avec des href -->
            <a href="#">Accueil</a>
            <a href="#">Produits</a>
            <a href="#">Contact</a>
             <a href="exercice.html">Exercice</a>
             <a href="index.php?id=0&page=panier">(<span id="compte-article">0</span>) Panier</a>
       </nav>
    </header>

    <!-- CONTENU PRINCIPAL -->
    <div class="main-content">
        <div class="cart-summary">
          <span id="div-info-action"></span>
           
            <button id="viderpanier" class="btn-cart-action" onclick="viderPanier()">🗑️ Vider le panier</button>
        </div>

  <!-- Grille des produits -->
  <div class="product-grid" id="container">
    <?php while ($data = $req->fetch(PDO::FETCH_ASSOC)): ?>
      <div class="product-card">
        <img src="produits/<?= $data['Photo'] ?>" alt="<?= $data['LibelleProduit'] ?>" class="product-image"
             onerror="this.src='https://via.placeholder.com/300x200?text=Image+Indisponible';">
        <div class="product-name"><?= htmlspecialchars($data['LibelleProduit']) ?></div>
        <div class="product-price"><?= number_format($data['PrixUnitaire'], 2) ?> €</div>
        <button class="btn-add-to-cart"
                data-id="<?= $data['IdProduit'] ?>"
                data-libelle="<?= htmlspecialchars($data['LibelleProduit']) ?>"
                data-prix="<?= $data['PrixUnitaire'] ?>"
                data-photo="<?= $data['Photo'] ?>">
          Ajouter au panier
        </button>
      </div>
    <?php endwhile; ?>
  </div>

  <!-- Panier -->
  <div id="monpanier">
    <h2>🛒 Votre Panier</h2>
    <ul id="liste-panier"></ul>
    <p id="panier-vide">Votre panier est vide.</p>
    <button onclick="viderPanier()" style="background:#e74c3c; color:white; border:none; padding:10px; border-radius:5px;">
      🗑️ Vider le panier
    </button>
  </div>


     </div>

    <!-- FOOTER -->
    <footer>
        <p>Exercice EcommScript V1.1 - Entrainement Javascript DOM + PhP PDO Procedural ou Objet</p>
    </footer>

    
  <script>
    // Charger le panier depuis localStorage
    let monPanier = JSON.parse(localStorage.getItem('Key_monPanier')) || [];

    // Afficher le panier
    function afficherPanier() {
      const liste = document.getElementById('liste-panier');
      const vide = document.getElementById('panier-vide');
      const NbArticle = document.getElementById('compte-article');

      liste.innerHTML = '';
      NbArticle.textContent = monPanier.length;

      if (monPanier.length === 0) {
        vide.style.display = 'block';
        return;
      }

        //Design à corriger ou à mettre dans une autre page dédié à l'affichage du panier...
      vide.style.display = 'none';
      monPanier.forEach((item, index) => {
        const li = document.createElement('li');
        li.innerHTML = `
          ${item.libelle} - ${item.prix.toFixed(2)} € 
          <button onclick="supprimerDuPanier(${index})" style="float:right; background:#e74c3c; color:white; border:none; padding:5px 8px; border-radius:4px;">
            ×
          </button>
        `;
        liste.appendChild(li);
      });
    }

    // Ajouter un produit au panier
    document.querySelectorAll('.btn-add-to-cart').forEach(btn => {
      btn.addEventListener('click', function () {
        const produit = {
          id: this.dataset.id,
          libelle: this.dataset.libelle,
          prix: parseFloat(this.dataset.prix),
          photo: this.dataset.photo
        };

        // Vérifier si déjà dans le panier
        const existant = monPanier.find(p => p.id == produit.id);
        if (existant) {
          alert(`✅ "${produit.libelle}" est déjà dans le panier !`);
          return;
        }

        monPanier.push(produit);
        localStorage.setItem('Key_monPanier', JSON.stringify(monPanier));
        afficherPanier();
        alert(`✅ "${produit.libelle}" ajouté au panier !`);
      });
    });

    // Supprimer un produit
    window.supprimerDuPanier = function(index) {
      monPanier.splice(index, 1);
      localStorage.setItem('Key_monPanier', JSON.stringify(monPanier));
      afficherPanier();
    };

    // Vider tout le panier
    window.viderPanier = function() {
      if (confirm("Voulez-vous vraiment vider le panier ?")) {
        monPanier = [];
        localStorage.removeItem('Key_monPanier');
        afficherPanier();
      }
    };

    // Initialiser l'affichage
    afficherPanier();
  </script>

</body>
</html>