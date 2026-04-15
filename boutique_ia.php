<?php
// Simuler des données produits (ou depuis BDD)
$produits = [
    ['IdProduit' => 1, 'LibelleProduit' => 'T-Shirt Cool', 'PrixUnitaire' => 19.99, 'Photo' => 'tee-shirt.jpg'],
    ['IdProduit' => 2, 'LibelleProduit' => 'Casquette Stylish', 'PrixUnitaire' => 14.99, 'Photo' => 'casquette.jpg'],
    ['IdProduit' => 3, 'LibelleProduit' => 'Chaussures de Sport', 'PrixUnitaire' => 59.99, 'Photo' => 'chaussure.jpg'],
];

// Charger le panier depuis la session ou localStorage (JS gère ça)
?>
<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8" />
  <title>Boutique - Go MyLearning</title>
  <style>
    body { font-family: 'Segoe UI', sans-serif; background: #f0f2f5; padding: 20px; }
    .product-grid {
      display: grid;
      grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
      gap: 20px;
      max-width: 1200px;
      margin: 0 auto;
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
    #monpanier {
      max-width: 400px;
      margin: 40px auto;
      background: white;
      padding: 20px;
      border-radius: 10px;
      box-shadow: 0 4px 10px rgba(0,0,0,0.1);
    }
    #monpanier ul {
      list-style: none;
      padding: 0;
    }
    #monpanier li {
      padding: 8px 0;
      border-bottom: 1px solid #eee;
    }
  </style>
</head>
<body>

  <h1 style="text-align:center;">🛍️ Notre Boutique</h1>

  <!-- Grille des produits -->
  <div class="product-grid" id="container">
    <?php foreach ($produits as $p): ?>
      <div class="product-card">
        <img src="produits/<?= $p['Photo'] ?>" alt="<?= $p['LibelleProduit'] ?>" class="product-image"
             onerror="this.src='https://via.placeholder.com/300x200?text=Image+Indisponible';">
        <div class="product-name"><?= htmlspecialchars($p['LibelleProduit']) ?></div>
        <div class="product-price"><?= number_format($p['PrixUnitaire'], 2) ?> €</div>
        <button class="btn-add-to-cart"
                data-id="<?= $p['IdProduit'] ?>"
                data-libelle="<?= htmlspecialchars($p['LibelleProduit']) ?>"
                data-prix="<?= $p['PrixUnitaire'] ?>">
          Ajouter au panier
        </button>
      </div>
    <?php endforeach; ?>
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

  <script>
    // Charger le panier depuis localStorage
    let monPanier = JSON.parse(localStorage.getItem('Key_monPanier')) || [];

    // Afficher le panier
    function afficherPanier() {
      const liste = document.getElementById('liste-panier');
      const vide = document.getElementById('panier-vide');
      liste.innerHTML = '';

      if (monPanier.length === 0) {
        vide.style.display = 'block';
        return;
      }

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
        const id = this.dataset.id;
        const libelle = this.dataset.libelle;
        const prix = parseFloat(this.dataset.prix);

        // Vérifier si déjà dans le panier
        const existant = monPanier.find(p => p.id == id);
        if (existant) {
          alert("Ce produit est déjà dans le panier !");
          return;
        }

        monPanier.push({ id, libelle, prix });
        localStorage.setItem('Key_monPanier', JSON.stringify(monPanier));
        afficherPanier();
        alert(`✅ "${libelle}" ajouté au panier !`);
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