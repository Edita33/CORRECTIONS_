<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>EcommScript - Boutique En Ligne</title>
  <style>
    /* - CSS GLOBAL - */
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

    /* - HEADER - */
    header {
      background: linear-gradient(135deg, #000000 0%, #1a1a1a 100%); /* Dégradé noir */
      color: white;
      padding: 20px 0;
      text-align: center;
    }
    .logo {
      width: 10%;
    }
    nav {
      display: flex;
      justify-content: center;
      gap: 30px;
      margin-top: 15px;
      font-weight: bold;
    }
    nav a {
      color: white;
      text-decoration: none;
    }
    nav a:hover {
      text-decoration: underline;
    }

    /* - CONTENU PRINCIPAL - */
    .main-content {
      flex: 1;
      padding: 40px 20px;
      max-width: 1200px;
      margin: 0 auto;
      display: flex;
      flex-wrap: wrap;
      gap: 30px;
    }

    .product-grid {
      flex: 2;
      display: grid;
      grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
      gap: 20px;
    }
    .product-card {
      background: white;
      border-radius: 10px;
      overflow: hidden;
      box-shadow: 0 4px 10px rgba(0,0,0,0.1);
      text-align: center;
      padding: 15px;
    }
    .product-image {
      width: 100%;
      height: 180px;
      object-fit: cover;
    }
    .product-name {
      font-size: 1.1em;
      margin: 10px 0;
    }
    .product-price {
      font-weight: bold;
      color: #2c3e50;
    }
    .btn-add-to-cart {
      margin-top: 10px;
      padding: 10px 15px;
      background: #27ae60;
      color: white;
      border: none;
      border-radius: 6px;
      cursor: pointer;
      width: 100%;
    }
    .btn-add-to-cart:hover {
      background: #219a52;
    }

    .cart-summary {
      flex: 1;
      background: #f8f9fa;
      padding: 20px;
      border-radius: 10px;
      box-shadow: 0 4px 10px rgba(0,0,0,0.1);
    }
    #div-info-action {
      color: #27ae60;
      font-weight: bold;
      margin-bottom: 10px;
      text-align: center;
    }
    .cart-info {
      font-size: 1.2em;
      text-align: center;
      margin-bottom: 20px;
    }
    .btn-cart-action {
      display: block;
      width: 100%;
      padding: 12px;
      background: #e74c3c;
      color: white;
      border: none;
      border-radius: 6px;
      cursor: pointer;
      font-size: 1em;
    }
    .btn-cart-action:hover {
      background: #c0392b;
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

    /* - FOOTER - */
    footer {
      background: #212529; /* Noir foncé */
      color: #adb5bd;
      text-align: center;
      padding: 20px;
      width: 100%;
      margin-top: auto;
      font-size: 0.9rem;
    }
    .flat-icone {
      width: 64px;
    }

    /* - RESPONSIVE - */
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
        order: -1;
        margin-bottom: 20px;
      }
      .main-content {
        flex-direction: column;
      }
    }
  </style>
</head>
<body>

  <!-- HEADER -->
  <header>
    <img src="images/logo.png" alt="Logo EcommScript" class="logo">
    <nav>
      <a href="?page=default">Accueil</a>
      <a href="#">Produits</a>
      <a href="#">Contact</a>
    </nav>
  </header>

  <!-- CONTENU PRINCIPAL -->
  <div class="main-content">

    <!-- Résumé du panier -->
    <div class="cart-summary">
      <span id="div-info-action"></span>
      <div class="cart-info"><span id="compte-article">0</span> article(s)</div>
      <button id="viderpanier" class="btn-cart-action" onclick="viderPanier()">🗑️ Vider le panier</button>
    </div>

    <!-- Grille des produits -->
    <div class="product-grid" id="container">
      <?php
      // Connexion à la base
      try {
          $pdo = new PDO("mysql:host=localhost;dbname=exo_rama;charset=utf8mb4", "root", "");
          $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

          $stmt = $pdo->query("SELECT IdProduit, LibelleProduit, Photo, PrixUnitaire FROM produits ORDER BY IdProduit");
          while ($data = $stmt->fetch(PDO::FETCH_ASSOC)) {
              echo '
              <div class="product-card">
                <img src="produits/' . ($data['Photo'] ?? 'produit.png') . '" alt="' . htmlspecialchars($data['LibelleProduit']) . '" class="product-image">
                <div class="product-name">' . htmlspecialchars($data['LibelleProduit']) . '</div>
                <div class="product-price">' . number_format($data['PrixUnitaire'], 2) . ' €</div>
                <button class="btn-add-to-cart"
                        data-id="' . $data['IdProduit'] . '"
                        data-libelle="' . htmlspecialchars($data['LibelleProduit']) . '"
                        data-prix="' . $data['PrixUnitaire'] . '"
                        data-photo="' . $data['Photo'] . '">
                  Ajouter au panier
                </button>
              </div>';
          }
      } catch (PDOException $e) {
          echo "<p style='color:red;'>Erreur BDD : " . $e->getMessage() . "</p>";
      }
      ?>
    </div>

    <!-- Panier -->
    <div id="monpanier">
      <h2><img src="images/chariot.png" class="flat-icone"> Votre Panier</h2>
      <p id="panier-vide">Votre panier est vide.</p>
      <!-- Les articles seront ajoutés ici par JS -->
    </div>

  </div>

  <!-- FOOTER -->
  <footer>
    <p>Exercice EcommScript V1.0 - Entrainement Javascript DOM</p>
  </footer>

  <script>
    // Initialiser le panier
    let Panier = JSON.parse(localStorage.getItem('Key_monPanier')) || [];

    // Fonction pour mettre à jour l'affichage
    function ListPanier() {
      const container = document.getElementById('monpanier');
      const liste = container.querySelector('#liste-panier') || document.createElement('ul');
      if (!container.querySelector('#liste-panier')) {
        liste.id = 'liste-panier';
        container.appendChild(liste);
      }

      liste.innerHTML = '';
      const vide = document.getElementById('panier-vide');
      vide.style.display = Panier.length === 0 ? 'block' : 'none';

      Panier.forEach((item, index) => {
        const li = document.createElement('li');
        li.className = 'panier-items';
        li.innerHTML = `
          ${item.libelle} - ${item.prix.toFixed(2)} € 
          <button onclick="supprimer(${index})" style="float:right;background:#e74c3c;color:white;border:none;padding:5px 8px;border-radius:4px;">×</button>
        `;
        liste.appendChild(li);
      });

      // Mettre à jour le compteur
      document.getElementById('compte-article').textContent = Panier.length;
    }

    // Ajouter un produit
    document.querySelectorAll('.btn-add-to-cart').forEach(btn => {
      btn.addEventListener('click', function () {
        const produit = {
          id: this.dataset.id,
          libelle: this.dataset.libelle,
          prix: parseFloat(this.dataset.prix),
          photo: this.dataset.photo
        };

        const existant = Panier.find(p => p.id == produit.id);
        if (existant) {
          alert(`✅ "${produit.libelle}" est déjà dans le panier !`);
          return;
        }

        Panier.push(produit);
        localStorage.setItem('Key_monPanier', JSON.stringify(Panier));
        ListPanier();
        document.getElementById('div-info-action').textContent = `"${produit.libelle}" ajouté !`;
        setTimeout(() => { document.getElementById('div-info-action').textContent = ""; }, 1500);
      });
    });

    // Supprimer un produit
    window.supprimer = function(index) {
      const item = Panier[index];
      Panier.splice(index, 1);
      localStorage.setItem('Key_monPanier', JSON.stringify(Panier));
      ListPanier();
      document.getElementById('div-info-action').textContent = `"${item.libelle}" supprimé.`;
      setTimeout(() => { document.getElementById('div-info-action').textContent = ""; }, 1500);
    };

    // Vider le panier
    window.viderPanier = function() {
      if (confirm("Voulez-vous vraiment vider le panier ?")) {
        Panier = [];
        localStorage.removeItem('Key_monPanier');
        ListPanier();
        document.getElementById('div-info-action').textContent = "Le panier a été vidé...";
        setTimeout(() => { document.getElementById('div-info-action').textContent = ""; }, 1500);
      }
    };

    // Initialiser l'affichage
    ListPanier();
  </script>

</body>
</html>