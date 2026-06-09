<?php session_start(); ob_start();

require_once('../core_library.php');

try {
    $post = (isset($_POST) && count($_POST)) ? (object) $_POST : null;

    if (!$post) {
        throw new Exception("Aucune donnée reçue.", 400);
    }

    // Validation CAPTCHA
    $sessionCaptchaCodeKey = isset($_SESSION['_libraria_']) ? $_SESSION['_libraria_'] : null;
    $validCaptcha = isset($_SESSION[$sessionCaptchaCodeKey]) ? $_SESSION[$sessionCaptchaCodeKey] : null;
    
    // Format input (uppercase, remove spaces)
    $userCaptcha = strtoupper(str_replace(' ', '', $post->captcha));
    
    if (!$validCaptcha || $userCaptcha !== $validCaptcha) {
        throw new Exception("Code de sécurité incorrect.", 401);
    }

    // Password validation
    if ($post->password !== $post->confirm_password) {
        throw new Exception("Les mots de passe ne correspondent pas.", 402);
    }

    // Determine account type
    $type_utilisateur = 1; // Default to client
    if (isset($post->account_type) && $post->account_type === 'technician') {
        $type_utilisateur = 2; // Technician
    }

    $date_inscription = date("Y-m-d H:i:s");
    $etat_utilisateur = 1; // Active

    // Insert user into database
    $pdo = core_library::generatePDO();
    $stmt = $pdo->prepare(core_library::$SQL['user_insert_data']);
    $stmt->bindParam(':nom', $post->nom);
    $stmt->bindParam(':prenom', $post->prenom);
    $stmt->bindParam(':naissance', $post->naissance);
    $stmt->bindParam(':email', $post->email);
    $stmt->bindParam(':mobile', $post->mobile);
    $stmt->bindParam(':code_postal', $post->codePostal);
    $stmt->bindParam(':login', $post->login);
    $stmt->bindParam(':password', $post->password);
    $stmt->bindParam(':type', $type_utilisateur, PDO::PARAM_INT);
    $stmt->bindParam(':date_inscription', $date_inscription);
    $stmt->bindParam(':etat', $etat_utilisateur, PDO::PARAM_INT);

    $stmt->execute();

    // Redirection to login on success
    header("location: ../../login.html?success=registered");
    exit();

} catch (Exception $exception) {
    header("location: ../../subscribe.html?error=" . urlencode($exception->getMessage()));
    exit();
}
