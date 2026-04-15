<?php
// panier_js_export.php

// --- 1. Vérifier que la requête est bien une méthode POST ---
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405); // Méthode non autorisée
    echo json_encode(['success' => false, 'message' => 'Méthode non autorisée.']);
    exit;
}

// --- 2. Récupérer le contenu brut de la requête ---
$input = file_get_contents('php://input');

// --- 3. Décoder le JSON reçu ---
$panier = json_decode($input, true);

// --- 4. Vérifier si le décodage a réussi ---
if (json_last_error() !== JSON_ERROR_NONE) {
    http_response_code(400); // Mauvaise requête
    echo json_encode(['success' => false, 'message' => 'Données JSON invalides.']);
    exit;
}

// --- 5. Traiter les données (ex: les enregistrer dans un fichier) ---
$nom_fichier = 'panier_export_' . date('Y-m-d_H-i-s') . '.json';
$chemin_fichier = __DIR__ . '/exports/' . $nom_fichier;

// S'assurer que le dossier 'exports' existe, NB 0755 signifie que je donne des droits pour écrire sur le dossier exports...
if (!is_dir(__DIR__ . '/exports')) {
    mkdir(__DIR__ . '/exports', 0755, true);
}

// Écrire les données dans le fichier
if (file_put_contents($chemin_fichier, json_encode($panier, JSON_PRETTY_PRINT))) {
    // Succès : renvoie l'information à JS
    echo json_encode([
        'success' => true,
        'message' => 'Panier exporté avec succès.',
        'fichier' => $nom_fichier
    ]);
    //----------------------
    //On peut imaginer aussi autre chose comme un header location, mais là encore cela dépend du contexte...
} else {
    // Erreur
    http_response_code(500); // Erreur interne du serveur
    echo json_encode([
        'success' => false,
        'message' => 'Erreur lors de l\'écriture du fichier.'
    ]);
}

?>