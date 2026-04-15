<?php
//La connexion...
require_once 'config/connex.php';

// --- VÉRIFIER QUE LA REQUÊTE EST BIEN EN POST ---
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405); // Method Not Allowed
    header('Content-Type: application/json');
    echo json_encode(['success' => false, 'message' => 'Méthode non autorisée.']);
    exit;
}

// --- RÉCUPÉRER LES DONNÉES DU FORMULAIRE ---
/* ATTENTION LE CODE N'EST PAS OPTIMISE
...il va donc imposer des limites au fonctionnement réel du formulaire creal / clients-add-express.php
...par exemple sVille_1, sVille_2..., sVille_3 ! sera efficace jusquà 3 étiquettes !
...donc pour mieux faire, pourquoi ne pas inventer un "incrémenteur" ? exemple sVille_+$i 
...je n'ai pas eu le temps de finaliser ce code
*/
// Exemple : Récupérer nom, prénom, email, etc.
$nom = $_POST['sName_1'] ?? $_POST['sName_2'] ?? $_POST['sName_3'] ?? null; // Récupérer selon l'ID du formulaire
$prenom = $_POST['sPrenom_1'] ?? $_POST['sPrenom_2'] ?? $_POST['sPrenom_3'] ?? null;
$adresse = $_POST['sAdresse_1'] ?? $_POST['sAdresse_2'] ?? $_POST['sAdresse_3'] ?? null;
$code_postal = $_POST['sCodePostal_1'] ?? $_POST['sCodePostal_2'] ?? $_POST['sCodePostal_3'] ?? null;
$ville = $_POST['sVille_1'] ?? $_POST['sVille_2'] ?? $_POST['sVille_3'] ?? null;
$email = $_POST['sEmail_1'] ?? $_POST['sEmail_2'] ?? $_POST['sEmail_3'] ?? null;

// --- VALIDATION BASIQUE ---
if (empty($nom) || empty($prenom) || empty($email)) {
    header('Content-Type: application/json');
    echo json_encode(['success' => false, 'message' => 'Le nom, prénom et email sont obligatoires.']);
    exit;
}
//****************OUPS OUPS OUPS */
//Du coup je n'ai pas testé l'INSERT !
//...de toute façon il manque code postal et ville dans la table client de exo_rama ? non ?
//... si tu veux tester le multi insert, tu devrais créer aussi une boucle pour compter le nombre d'élement à inserer
//.... par exemple si sVille_3 alors 3 élément donc une boucle sur INSERT 3 fois de $Ville = s_Ville+$i
//---------------------------------



// --- INSÉRER DANS LA BASE DE DONNÉES ---
// $sql = "INSERT INTO clients (nom, prenom, email, adresse, code_postal, ville) VALUES (?, ?, ?, ?, ?, ?)";
// $stmt = $conn->prepare($sql);
// $stmt->bind_param("ssssss", $nom, $prenom, $email, $adresse, $code_postal, $ville);

// if ($stmt->execute()) {
//     $nouvel_id = $stmt->insert_id;
//     header('Content-Type: application/json');
//     echo json_encode(['success' => true, 'message' => "✅ Client '$prenom $nom' ajouté avec succès (ID: $nouvel_id)."]);
// } else {
//     header('Content-Type: application/json');
//     echo json_encode(['success' => false, 'message' => 'Erreur lors de l\'insertion : ' . $stmt->error]);
// }

// --- SIMULATION DE SUCCÈS ---
// Pour tester sans base de données
header('Content-Type: application/json');
echo json_encode(['success' => true, 'message' => "✅ Données reçues : Nom=$nom, Prénom=$prenom, Email=$email."]);

// $stmt->close();
?>