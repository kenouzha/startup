<?php
/**
 * Classe pour factoriser l'effort intellectuel
 * (Factorisation du code en commun)
 */
class core_library
{
    public static $LEVELS = [
        'level00' => '',
        'level01' => '../',
        'level02' => '../../',
        'level03' => '../../../',
        'level04' => '../../../../',
        'level05' => '../../../../../',
        'level06' => '../../../../../../',
        'level07' => '../../../../../../../',
        'level08' => '../../../../../../../../',
        'level09' => '../../../../../../../../../',
    ];

    public static $ACCOUNTS = [
        'client' => 1,
        'technicien' => 2,
        'admin' => 3
    ];

    public static $SQL = [
        'user_find_login' => "SELECT * FROM utilisateur WHERE login_utilisateur LIKE :lgn",
        'user_consult_data' => "SELECT * FROM utilisateur WHERE id_utilisateur = :id",
        'user_insert_data' => "INSERT INTO utilisateur (nom_utilisateur, prenom_utilisateur, date_naissance_utilisateur, email_utilisateur, mobile_utilisateur, code_postal_utilisateur, login_utilisateur, password_utilisateur, type_utilisateur, date_inscription_utilisateur, etat_utilisateur) VALUES (:nom, :prenom, :naissance, :email, :mobile, :code_postal, :login, :password, :type, :date_inscription, :etat)"
    ];
    
    public static $MESSAGES = [
        'ERR100_missing_login' => ['code' => 100, 'text' => "Nom d'utilisateur absent !!!"],
        'ERR101_missing_id' => ['code' => 101, 'text' => "Clé utilisateur absente !!!"],
        'ERR102_missing_account' => ['code' => 102, 'text' => "Compte introuvable !!!"]
    ];

    public static $SESSIONS = [
        1 => '-=$ClienTAccounT$=-',
        2 => '-=$TecHAccounT$=-',
        3 => '-=$AdmiNAccounT$=-'
    ];

    public static $LOCATIONS = [
        'home' => 'index.html',
        'workSpaceClient' => 'spaces/client.php',
        'workSpaceTechnicien' => 'spaces/technicien.php',
        'workSpaceAdmin' => 'spaces/admin.php'
    ];

    /**
     * Méthode pour générer un PHP DATA OBJECT
     * pour accéder à la base de données
     * @return PDO 
     */
    public static function generatePDO()
    {
        $pdo = null;

        try 
        {
            $dbname = ($_SERVER['SERVER_NAME'] === 'localhost') ? "syanatech_db"  : "??????";
            $dbuser = ($_SERVER['SERVER_NAME'] === 'localhost') ? "root"      : "?????";
            $dbpass = ($_SERVER['SERVER_NAME'] === 'localhost') ? ""          : "?????";
            $dbhost = ($_SERVER['SERVER_NAME'] === 'localhost') ? "localhost" : "127.0.0.1";
            $pdo = new PDO("mysql:host=$dbhost;dbname=$dbname", $dbuser, $dbpass);
            $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);            
        } 
        catch (Exception $exception) 
        {
            header("location: ../404.html");    
        }

        return $pdo;
    }

    /**
     * Méthode pour personaliser le déclancheement des exceptions
     * afin de ne pas dévoiler des données
     * sensibles
     * @param object $error Message d'erreur
     */
    public static function throwException($error)
    {
        throw new Exception($error->text, $error->code);       
    }

    /**
     * Méthode pour vérifier le droit d'accès aux pages
     * @param int $type_account : Type du compte attendu
     */
    public static function checkAccessAuthorization($type_account, $level = '../')
    {
        $account = isset($_SESSION[self::$SESSIONS[$type_account]]) ? $_SESSION[self::$SESSIONS[$type_account]] : null;
        
        if (!isset($account) || ($account->type_utilisateur != $type_account && $type_account != 0)) {
            header("location: " . $level . "core/utilisateur/logout.php");
            exit;
        }

        $pdo = self::generatePDO();
        $stmt = $pdo->prepare("SELECT etat_utilisateur FROM utilisateur WHERE id_utilisateur = :id");
        $stmt->execute([':id' => $account->id_utilisateur]);
        $etat = $stmt->fetchColumn();

        if ($etat != 1) {
            header("location: " . $level . "core/utilisateur/logout.php");
            exit;
        }
        
        return true;
    }

    /**
     * Méthode pour redirection à l'espace de travail du compte connecté
     * @param int $type_connected_account : Type du compte connecté
     * @param string $level : Niveau dans l'arborecence
     */
    public static function redirectAccessPage($level, $type_connected_account)
    {
        switch($type_connected_account)
        {
            case 1: header("location: " . $level . self::$LOCATIONS['workSpaceClient']); break;
            case 2: header("location: " . $level . self::$LOCATIONS['workSpaceTechnicien']); break;
            case 3: header("location: " . $level . self::$LOCATIONS['workSpaceAdmin']); break;
        }        
    }

    /**
     * Méthode pour enregistrer une valeur dans une variabel session
     * @param string $session_name : Nom de la variable session
     * @param object $session_value : Valuer à sauvegarder dans la variable session
     */
    public static function saveToSession($session_name, $session_value) 
    {
        $_SESSION[$session_name] = $session_value;
    }
}