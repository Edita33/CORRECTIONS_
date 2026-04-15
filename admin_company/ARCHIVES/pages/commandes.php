<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Commandes - Backoffice</title>
    <link rel="stylesheet" href="../style.css">
</head>
<body class="iframe-page">
    <div class="container-iframe">
        <h1>📦 Gestion des Commandes</h1>
        <p>Liste de toutes les commandes passées par les clients.</p>

        <div class="table-responsive">
            <table class="list-table">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Client</th>
                        <th>Date</th>
                        <th>Produits</th>
                        <th>Total</th>
                        <th>Statut</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td>#CMD-001</td>
                        <td>Alice Dupont</td>
                        <td>05/11/2024</td>
                        <td>T-Shirt x1, Casquette x2</td>
                        <td>49.97 €</td>
                        <td><span style="color: #27ae60;">Payée</span></td>
                    </tr>
                    <tr>
                        <td>#CMD-002</td>
                        <td>Bob Martin</td>
                        <td>04/11/2024</td>
                        <td>Chaussures x1</td>
                        <td>59.99 €</td>
                        <td><span style="color: #f39c12;">En attente</span></td>
                    </tr>
                    <tr>
                        <td>#CMD-003</td>
                        <td>Claire Bernard</td>
                        <td>03/11/2024</td>
                        <td>Bretelles x3</td>
                        <td>119.97 €</td>
                        <td><span style="color: #e74c3c;">Annulée</span></td>
                    </tr>
                    <tr>
                        <td>#CMD-004</td>
                        <td>David Petit</td>
                        <td>02/11/2024</td>
                        <td>Sac à dos x1</td>
                        <td>39.99 €</td>
                        <td><span style="color: #27ae60;">Payée</span></td>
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