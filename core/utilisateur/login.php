<?php session_start(); ob_start(); 

require_once('../core_library.php'); 

try
{
    $account = null;
    $post = (isset($_POST) && count($_POST)) ? 
                (object) $_POST : 
                core_library::throwException(core_library::$MESSAGES['ERR100_missing_login']);
    // Validation CAPTCHA
    $sessionCaptchaCodeKey = isset($_SESSION['_libraria_']) ? $_SESSION['_libraria_'] : null;
    $validCaptcha = isset($_SESSION[$sessionCaptchaCodeKey]) ? $_SESSION[$sessionCaptchaCodeKey] : null;
    $userCaptcha = isset($post->captcha) ? strtoupper(str_replace(' ', '', $post->captcha)) : '';
    
    if (!$validCaptcha || $userCaptcha !== $validCaptcha) {
        throw new Exception("Code de sécurité incorrect.");
    }
    
    $pdo = core_library::generatePDO();
    $stmt = $pdo->prepare(core_library::$SQL['user_find_login']);
    $stmt->bindParam(':lgn', $post->login);
    $stmt->execute();

    if(isset($stmt) && $stmt !== false && $stmt->rowCount() > 0)
    {
        while($user = $stmt->fetchObject())
        {
            if($user->login_utilisateur == $post->login && $user->password_utilisateur == $post->password)
            {
                if ($user->etat_utilisateur != 1) {
                    throw new Exception("Votre compte a été banni ou désactivé.");
                }
                
                $account = $user;
                switch($account->type_utilisateur)
                {
                    case 1: core_library::saveToSession(core_library::$SESSIONS[1], $user); break;
                    case 2: core_library::saveToSession(core_library::$SESSIONS[2], $user); break;
                    case 3: core_library::saveToSession(core_library::$SESSIONS[3], $user); break;
                }
                
                core_library::redirectAccessPage(core_library::$LEVELS['level02'], $user->type_utilisateur);
                exit();
            }
        }
    }

    if(!isset($account)) 
    {
        throw new Exception("Identifiant ou mot de passe incorrect.");
    }
} 
catch (Exception $exception)
{
    header("location: ../../login.html?error=" . urlencode($exception->getMessage()));
    exit();
}