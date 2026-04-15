<?php
// panier.php
session_start();

// Si vous avez besoin d'accéder à la base pour les prix ou libellés réels
include 'config/connex.php'; // ou 'db.php'
?>

<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>🛒 Mon Panier - Go MyLearning</title>
  <style>
    /* Reprendre le CSS de boutique.php */
    * { margin: 0; padding: 0; box-sizing: border-box; }
    body {
      font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
      background: #f0f2f5;
      color: #333;
      line-height: 1.6;
    }
    .container {
      max-width: 1200px;
      margin: 40px auto;
      padding: 0 20px;
    }
    header {
      background: linear-gradient(135deg, #1e3c72, #2a5298);
      color: white;
      text-align: center;
      padding: 20px 0;
    }
    .panier-header {
      display: flex;
      justify-content: space-between;
      align-items: center;
      margin-bottom: 20px;
    }
    .btn {
      padding: 10px 20px;
      background: #27ae60;
      color: white;
      text-decoration: none;
      border-radius: 6px;
      font-weight: bold;
      border: none;
      cursor: pointer;
    }
    .btn:hover { background: #219a52; }
    .btn-supprimer {
      background: #e74c3c;
    }
    .btn-supprimer:hover { background: #c0392b; }
    table {
      width: 100%;
      border-collapse: collapse;
      background: white;
      border-radius: 10px;
      overflow: hidden;
      box-shadow: 0 4px 10px rgba(0,0,0,0.1);
    }
    th, td {
      padding: 15px;
      text-align: left;
      border-bottom: 1px solid #eee;
    }
    th {
      background: #f8f9fa;
      font-weight: bold;
      color: #2c3e50;
    }
    .produit-image {
      width: 80px;
      height: 80px;
      object-fit: cover;
      border-radius: 6px;
    }
    .action-buttons {
      display: flex;
      gap: 10px;
    }
    .resume-panier {
      margin-top: 30px;
      text-align: right;
      font-size: 1.2em;
      background: white;
      padding: 20px;
      border-radius: 10px;
      box-shadow: 0 4px 10px rgba(0,0,0,0.1);
    }
    .total {
      font-weight: bold;
      color: #2c3e50;
      font-size: 1.4em;
    }
    footer {
      text-align: center;
      margin-top: 50px;
      color: #7f8c8d;
      padding: 20px;
      background: #2c3e50;
      color: white;
    }
  </style>
</head>
<body>

  <header>
    <h1>🛒 Mon Panier</h1>
    <p>Récapitulatif de vos achats</p>
  </header>

  <div class="container">
    <div class="panier-header">
      <a href="index.php" class="btn">← Continuer les achats</a>
      <button onclick="viderPanier()" class="btn btn-supprimer">🗑️ Vider le panier</button>
    </div>

    <!-- Tableau du panier -->
    <table id="tableau-panier">
      <thead>
        <tr>
          <th>Produit</th>
          <th>Prix unitaire</th>
          <th>Quantité</th>
          <th>Total</th>
          <th>Action</th>
        </tr>
      </thead>
      <tbody id="tbody-panier">
        <!-- Les lignes seront ajoutées ici par JS -->
        <tr id="ligne-vide" style="display:none;">
          <td colspan="5" style="text-align:center; padding:40px; color:#7f8c8d;">
            🛒 Votre panier est vide.
          </td>
        </tr>
      </tbody>
    </table>

    <!-- Résumé -->
    <div class="resume-panier">
      <p>Sous-total : <span id="sous-total">0,00 €</span></p>
      <p>Livraison : <span>Gratuite</span></p>
      <p class="total">Total : <span id="total-panier">0,00 €</span></p>
      <button class="btn" style="margin-top:20px; background:#e67e22;" onclick="passerCommande()">💳 Passer la commande</button>
    </div>
  </div>

  <footer>
    <p>© 2025 Boutique - Go MyLearning Academy</p>
  </footer>

  <script>
    // Charger le panier depuis localStorage
    let panier = JSON.parse(localStorage.getItem('Key_monPanier')) || [];
    let qte_defaut = 1;

    function afficherPanier() {
      const tbody = document.getElementById('tbody-panier');
      const ligneVide = document.getElementById('ligne-vide');
      tbody.innerHTML = '';

      if (panier.length === 0) {
        ligneVide.style.display = 'table-row';
        document.getElementById('sous-total').textContent = '0,00 €';
        document.getElementById('total-panier').textContent = '0,00 €';
        return;
      }

      ligneVide.style.display = 'none';
      let total = 0;

      panier.forEach((item, index) => {
        qte_defaut = item.quantite;
        if (qte_defaut == 0) {qte_defaut = 1;}
        if (qte_defaut == null) {qte_defaut = 1;}

        const montant = item.prix * qte_defaut;
        total += montant;

        const tr = document.createElement('tr');
        tr.innerHTML = `
          <td>
            <img src="produits/${item.photo}" alt="${item.libelle}" class="produit-image">
            ${item.libelle}
          </td>
          <td>${item.prix.toFixed(2)} €</td>
          <td>
            <input type="number" value="${item.quantite}" min="1" value="1" style="width:60px; padding:5px;"
                   onchange="modifierQuantite(${index}, this.value)">
          </td>
          <td>${montant.toFixed(2)} €</td>
          <td class="action-buttons">
            <button class="btn btn-supprimer" onclick="retirerArticle(${index})">Supprimer</button>
          </td>
        `;
        tbody.appendChild(tr);
      });

      document.getElementById('sous-total').textContent = total.toFixed(2) + ' €';
      document.getElementById('total-panier').textContent = total.toFixed(2) + ' €';

      //--- rafriachissement Abusif ?
      //window.location.href = 'panier.php?id=0&page=panier';
      //window.location.reload();
     //---------
 
    }

    function modifierQuantite(index, nouvelleQuantite) {
      if (nouvelleQuantite < 1) nouvelleQuantite = 1;
      panier[index].quantite = parseInt(nouvelleQuantite);
      localStorage.setItem('Key_monPanier', JSON.stringify(panier));
      afficherPanier();
    }

    function retirerArticle(index) {
      panier.splice(index, 1);
      localStorage.setItem('Key_monPanier', JSON.stringify(panier));
      afficherPanier();
    }

    function viderPanier() {
      if (confirm("Voulez-vous vraiment vider votre panier ?")) {
        panier = [];
        localStorage.removeItem('Key_monPanier');
        afficherPanier();
      }
    }

    function passerCommande() {
      if (panier.length === 0) {
        alert("Votre panier est vide !");
        return;
      }
      alert("✅ Commande validée ! Merci pour votre achat.");
      // Ici, vous pouvez envoyer les données à une API PHP
      // fetch('/api/commander.php', { method: 'POST', body: JSON.stringify(panier) })
      viderPanier();
    }

    //Rafraichit le panier
    function RafraichitPage() {
      //--- rafriachissement Abusif ?
      alert("Refrech");
      window.location.href = 'index.php?id=0&page=panier';
      //---------
    }

    // Initialiser
    afficherPanier();
  </script>

</body>
</html>
