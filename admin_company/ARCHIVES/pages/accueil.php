<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Accueil - Backoffice</title>
    <link rel="stylesheet" href="../style.css">
</head>
<body class="iframe-page">
    <div class="container-iframe">
        <h1>🏠 Tableau de Bord</h1>
        <p>Bienvenue dans votre backoffice. Utilisez le menu de gauche pour naviguer.</p>

        <div class="stats-grid">
            <div class="stat-card">
                <h3>Produits</h3>
                <p>120</p>
            </div>
            <div class="stat-card">
                <h3>Clients</h3>
                <p>85</p>
            </div>
            <div class="stat-card">
                <h3>Commandes</h3>
                <p>5</p>
            </div>
            <div class="stat-card">
                <h3>CA (Mensuel)</h3>
                <p>25 400 €</p>
            </div>
        </div>

        <h2>📋 Dernières Commandes</h2>
        <div class="table-responsive">
            <table class="list-table">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Client</th>
                        <th>Date</th>
                        <th>Total</th>
                        <th>Statut</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td>#CMD-001</td>
                        <td>Alice Dupont</td>
                        <td>05/11/2024</td>
                        <td>120.50 €</td>
                        <td><span style="color: #27ae60;">Payée</span></td>
                    </tr>
                    <tr>
                        <td>#CMD-002</td>
                        <td>Bob Martin</td>
                        <td>04/11/2024</td>
                        <td>89.99 €</td>
                        <td><span style="color: #f39c12;">En attente</span></td>
                    </tr>
                </tbody>
            </table>
        </div>

        <footer class="iframe-page">
            <p>&copy; 2024 - Css Manager - Plateforme Éducative pour Étudiants</p>
        </footer>
    </div>
</body>
</html>