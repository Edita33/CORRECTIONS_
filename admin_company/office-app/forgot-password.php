
<h2>Maintenance en cours merci de contacter le support technique.</h2>

<p>
    <b>Si objectif pédagogique : </b>Ne pas oublier d'installer <b>COMPOSER</b> et <b>PHPMailer</b> ou <b>resend (resend.com)</b><br>
    Créez votre application gmail si vous utilisez une messagerie GMAIL...ou consulter les informations du cours sur le SMTP et le serveur de MAIL...
</p>

<hr>

<?php
//La connexion...
require_once 'config/connex.php';
//--Le modèle
require_once 'model.php';//Pour chercherClient()

//..j'ai donc mélangé programmation procédurale et programmation OBJET !
//
if (isset($_GET['id']) && !empty($_GET['id'])) {
    $id = $_GET['id'];
} else {
    header('location:index.php?error=1&page=default');
    exit;
}


//------------- GESTION MESSAGE
$message = "";
if (isset($_GET['idmessage']) && !empty($_GET['idmessage'])) {
    $idmessage = $_GET['idmessage'];
}

if ($idmessage > 0) {
    $req_message = ChercheUnModeleDeMessage($conn,$idmessage);
    $tableau_message = $req_message->fetch(PDO::FETCH_ASSOC);
    $message = $tableau_message['Message'];
}
//---------------------
//ATTENTION si $message = "" il faaut renvoyer l'admin vers une page ou trouver une solution process logique...


//==========================================================================
//==========================================================================
//==========================================================================
//==========================================================================



//Ne pas oublier d'installer COMPOSER
require_once '../../vendor/autoload.php';

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

// Simuler la récupération de l'utilisateur
$email = 'contact@moi.fr'; // À remplacer par $_POST['email']
$token = bin2hex(random_bytes(32));//Créer une clé unique...
$reset_link = "https://votre-site/reset.php?token=$token";

//----- Include de verif token
//include_once "add_token.php";
//------------------------------


// Générer le corps de l'e-mail
/*$message = "
Bonjour,<br><br>
Vous avez demand&eacut; une r&eacut;initialisation de mot de passe.<br>
Cliquez sur le lien ci-dessous :<br>
<a href='$reset_link'>$reset_link</a><br><br>
Si ce n'est pas vous, ignorez cet e-mail.
";*/

// Configuration PHPMailer
$mail = new PHPMailer(true);
try {
    // Serveur SMTP (exemple avec Gmail) EXPEDITEUR
    $mail->isSMTP();
    $mail->Host = 'smtp.gmail.com';
    $mail->SMTPAuth = true;
    $mail->Username = 'minf.steph@gmail.com';       // Votre e-mail
    $mail->Password = 'votremotdepasse'; // Mot de passe d'application Gmail
    $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
    $mail->Port = 587;

    // Destinataire
    $mail->setFrom('minf.steph@gmail.com', 'Votre Site');
    $mail->addAddress($email);

    // Contenu
    $mail->isHTML(true);
    $mail->Subject = 'Réinitialisation de mot de passe';
    $mail->Body = $message;

    $mail->send();
    echo "✅ Email envoyé !";
} catch (Exception $e) {
    echo "❌ Erreur : " . $mail->ErrorInfo;
}
?>