<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>🔒 Déconnexion - Backoffice</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f4f6f8;
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
            margin: 0;
        }

        .container {
            background: white;
            padding: 40px;
            border-radius: 10px;
            box-shadow: 0 5px 15px rgba(0,0,0,0.1);
            text-align: center;
            max-width: 500px;
            width: 100%;
        }

        h1 {
            color: #e74c3c;
            margin-bottom: 20px;
        }

        p {
            margin-bottom: 25px;
            font-size: 1.1rem;
            color: #555;
        }

        .btn {
            display: inline-block;
            padding: 12px 25px;
            background: #3498db;
            color: white;
            text-decoration: none;
            border-radius: 5px;
            font-weight: 600;
            transition: background 0.3s;
        }

        .btn:hover {
            background: #2980b9;
        }

        .btn-danger {
            background: #e74c3c;
        }

        .btn-danger:hover {
            background: #c0392b;
        }
    </style>
</head>
<body class="iframe-page">
    <div class="container-iframe">
        <h1>🔒 Déconnexion</h1>
        <p>Vous êtes sur le point de vous déconnecter de votre espace backoffice.</p>
        <p>Êtes-vous sûr(e) de vouloir continuer ?</p>

        <a href="logout.php" class="btn btn-danger">✅ Confirmer la Déconnexion</a>
        <a href="javascript:history.back()" class="btn">❌ Annuler</a>
    </div>
</body>
</html>