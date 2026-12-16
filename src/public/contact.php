<?php
session_start();
// Inclusion de l'utilitaire de chargement des traductions
require_once __DIR__ . '/../utils/autoloader.php';
require_once __DIR__ . '/../i18n/load-translation.php';

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

// Constantes
const MAIL_CONFIGURATION_FILE = __DIR__ . '/../config/mail.ini';
const COOKIE_NAME = 'lang';
const COOKIE_LIFETIME = 60 * 60 * 24 * 30; // 30 jours
const DEFAULT_LANG = 'fr';

// Déterminer la langue préférée
$lang = $_COOKIE[COOKIE_NAME] ?? DEFAULT_LANG;

$traductions = loadTranslation($lang);

// Changer la langue préférée
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['language'])) {
    $lang = $_POST['language'];

    setcookie(COOKIE_NAME, $lang, time() + COOKIE_LIFETIME);

    // Retour sur la même page
    header('Location: ' . $_SERVER['REQUEST_URI']);
    exit;
}

// Initialise les variables
$error = null;
$success = $_SESSION['contact_success'] ?? null;

// Supprime le message de confirmation de la session
unset($_SESSION['contact_success']);

// Traite le formulaire de contact
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = $_POST['name'];
    $email = filter_var($_POST['email'], FILTER_VALIDATE_EMAIL);
    $subject = $_POST['subject'];
    $message = $_POST['message'];

    // Validation des données
    if (empty($name) || empty($email) || empty($subject) || empty($message)) {
        $error = $traductions['contact_error_required'];
    } else {
        $config = parse_ini_file(MAIL_CONFIGURATION_FILE, true);

        if (!$config) {
            throw new Exception("Erreur lors de la lecture du fichier de configuration : " .
                MAIL_CONFIGURATION_FILE);
        }

        $host = $config['host'];
        $port = filter_var($config['port'], FILTER_VALIDATE_INT);
        $authentication = filter_var($config['authentication'], FILTER_VALIDATE_BOOLEAN);
        $username = $config['username'];
        $password = $config['password'];
        $to_email = $config['to_email'];
        $to_name = $config['to_name'];
        $from_email = $config['from_email'];
        $from_name = $config['from_name'];

        $mail = new PHPMailer(true);

        try {
            $mail->isSMTP();
            $mail->Host = $host;
            $mail->Port = $port;
            $mail->SMTPAuth = $authentication;
            if ($authentication) {
                $mail->SMTPSecure = PHPMailer::ENCRYPTION_SMTPS;
                $mail->Username = $username;
                $mail->Password = $password;
            }
            $mail->CharSet = "UTF-8";
            $mail->Encoding = "base64";

            // Expéditeur et destinataire
            $mail->setFrom($from_email, $from_name);
            $mail->addReplyTo($email, $name);
            $mail->addAddress($to_email, $to_name);

            // Création du corps du mail
            $body = "Vous avez reçu un nouveau message de {$name} <{$email}>.

            Sujet : {$subject}
            Message :
            {$message}";

            // Contenu du mail
            $mail->isHTML(true);
            $mail->Subject = "Nouveau message de contact : {$subject}";
            // La fonction `nl2br` permet de transformer les sauts de ligne en balises HTML `<br>` dans le corps de l'e-mail
            // Documentation : https://www.php.net/manual/fr/function.nl2br.php
            $mail->Body    = nl2br(htmlspecialchars($body));
            $mail->AltBody = htmlspecialchars($body);

            $mail->send();

            // Enregistre le message de confirmation dans la session
            $_SESSION['contact_success'] = $traductions['contact_success'];

            // Redirige vers la page de contact
            header('Location: contact.php', true, 303);
            exit;
        } catch (Exception $e) {
            $error = $traductions['contact_error_send'] . " {$mail->ErrorInfo}";
        }
    }
}
?>
<!DOCTYPE html>
<html lang="<?= htmlspecialchars($lang) ?>">

<head>
    <meta charset="UTF-8">
    <title><?= htmlspecialchars($traductions['contact_title']) ?></title>
</head>

<body>
    <!-- Navigation -->
    <nav>
        <a href="index.php">
            <?= htmlspecialchars($traductions['common_nav_home']) ?>
        </a>

        <a href="jeux.php">
            <?= htmlspecialchars($traductions['common_nav_encyclopedia']) ?>
        </a>

        <a href="quiz.php">
            <?= htmlspecialchars($traductions['common_nav_quiz']) ?>
        </a>

        <a href="contact.php">
            <?= htmlspecialchars($traductions['contact_title']) ?>
        </a>

        <?php if (isset($_SESSION['user_id'])): ?>

            <a href="profil.php">
                <?= htmlspecialchars($traductions['common_menu_profile']) ?>
            </a>

            <?php if (($_SESSION['role'] ?? 'user') === 'admin'): ?>
                <a href="admin.php">
                    <?= htmlspecialchars($traductions['admin_title']) ?>
                </a>
            <?php endif; ?>

        <?php else: ?>

            <a href="connection.php">
                <?= htmlspecialchars($traductions['common_login']) ?>
            </a>

            <a href="user.php">
                <?= htmlspecialchars($traductions['login_signup_link']) ?>
            </a>

        <?php endif; ?>
    </nav>

    <form method="post">
        <label for="language"><?= htmlspecialchars($traductions['choose_language']) ?></label>
        <select name="language" id="language">
            <option value="fr" <?= $lang === 'fr' ? ' selected' : '' ?>><?= htmlspecialchars($traductions['languages']['fr']) ?></option>
            <option value="en" <?= $lang === 'en' ? ' selected' : '' ?>><?= htmlspecialchars($traductions['languages']['en']) ?></option>
        </select>
        <button type="submit"><?= htmlspecialchars($traductions['change_language']) ?></button>
    </form>

    <h1><?= htmlspecialchars($traductions['contact_title']) ?></h1>

    <?php if ($error) { ?>
        <p><?= htmlspecialchars($error) ?></p>
    <?php } else if ($success) { ?>
        <p><?= htmlspecialchars($success) ?></p>
    <?php } ?>

    <form method="post">
        <label for="name"><?= htmlspecialchars($traductions['contact_label_name']) ?></label>
        <input type="text" id="name" name="name" required autofocus>

        <label for="email"><?= htmlspecialchars($traductions['contact_label_email']) ?></label>
        <input type="email" id="email" name="email" required>

        <label for="subject"><?= htmlspecialchars($traductions['contact_label_subject']) ?></label>
        <input type="text" id="subject" name="subject" required>

        <label for="message"><?= htmlspecialchars($traductions['contact_label_message']) ?></label>
        <textarea id="message" name="message" rows="4" required></textarea>

        <button type="submit"><?= htmlspecialchars($traductions['contact_button']) ?></button>
    </form>
</body>

</html>
