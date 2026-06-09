<?php
/**
 * core.php - Classe centrale pour factorisation du code
 */ 
class core 
{
    private static $types_autorises = array(
        // 📷 Images
        'image/jpeg',
        'image/png',
        'image/gif',
        'image/webp',
        'image/jfif',

        // 🎥 Vidéos
        'video/mp4',
        'video/x-msvideo',     // .avi
        'video/quicktime',     // .mov
        'video/x-matroska',    // .mkv
        'video/webm',
        'video/3gpp',
        'video/x-flv',
        'video/ogg',           // .ogv

        //Audios
        'audio/mpeg',
        'audio/mp3',
        'audio/wav',
        'audio/x-wav',
        'audio/ogg',
        'audio/webm',
        'audio/flac',
        'audio/aac',
        'audio/x-ms-wma',
    
        // 📄 Documents
        'application/pdf'      // PDF - Reçus BaridiMob, factures, etc.        
    );

    /**
     * Niveaux de navigation
     */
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

    /**
     * Valeur des comptes d'utilisateur
     */
    public static $ACCOUNT_TYPES = [
        'client' => 1,
        'technicien' => 2,
        'admin' => 3
    ];

    public static $ACCOUNT_NAMES = [
        1 => 'client',
        2 => 'technicien',
        3 => 'admin'
    ];

    /**
     * Bibliothèque des requêtes SQL
     */
    public static $SQL = [
        'user_find_login' => "SELECT * FROM utilisateur WHERE login_utilisateur LIKE :lgn",
        'user_consult_data' => "SELECT * FROM utilisateur WHERE id_utilisateur = :id"
    ];
    
    /**
     * Bibliothèque des messages
     */
    public static $MESSAGES = [
        'ERR100_missing_login' => ['code' => 100, 'text' => "Nom d'utilisateur absent !!!"],
        'ERR101_missing_id' =>  ['code' => 101, 'text' => "Clé utilisateur absente !!!"],
        'ERR102_missing_account' =>  ['code' => 102, 'text' => "Compte introuvable !!!"]
    ];

    /**
     * Bibliothèque des noms des sessions
     */
    public static $SESSION_ACCOUNTS = [
        1 => '-=$ClienTAccounT$=-',
        2 => '-=$TecHAccounT$=-',
        3 => '-=$AdmiNAccounT$=-'
    ];

    /**
     * Bibliothèque des esapces de travail
     */
    public static $LOCATIONS = [
        'home' => 'index.html',
        'deconnection' => 'core/utilisateur/logout.php', 
        'workSpaceClient' => 'spaces/client.php',
        'workSpaceTechnicien' => 'spaces/technicien.php',
        'workSpaceAdmin' => 'spaces/admin.php'
    ];

    /**
     * @var mixed $pdo : PHP Data Object pour accéder à la base de données
     */
    private static $pdo = null;

    /**
     * @var array $messages : Tableau destiné à contenir la pile des messages générés
     */
    private static $messages = [];
    
    /**
     * @var string L'adresse IP en local (localhost)
     */
    private static $LOCAL_DB_HOST = 'localhost';

    /**
     * @var string Nom de la base de données en local
     */
    private static $LOCAL_DB_NAME = 'syanatech_db';

    /**
     * @var string Nom d'utilisateur de la base de données en local
     */
    private static $LOCAL_DB_USER = 'root';

    /**
     * @var string Le mot de passe de l'utilisateur de la base de données en local
     */
    private static $LOCAL_DB_PASS = '';

    /**
     * @var string L'adresse IP du hôte en ligne
     */
    private static $ONLINE_DB_HOST = '????????';

    /**
     * @var string Nom de la base de données en ligne
     */
    private static $ONLINE_DB_NAME = '????????';

    /**
     * @var string Nom d'utilisateur de la base de données en lgine
     */
    private static $ONLINE_DB_USER = '????????';

    /**
     * @var string Mot de passe de l'utilisateur de la base de données en ligne
     */
    private static $ONLINE_DB_PASS = '????????';

    public static function getAccountTypeByName($name)
    {
        return self::$ACCOUNT_TYPES[$name];
    }

    public static function getAccountNameByType($type)
    {
        return self::$ACCOUNT_NAMES[$type];
    }

    public static function getSessionAccount($type_account)
    {
        return self::$SESSION_ACCOUNTS[$type_account];
    }


    public static function upload_file($vecteur) 
    {
        $resultat = '';

        try 
        {
            // $nom_fichier = basename($vecteur['name']);
            $tmp_name = $vecteur['tmp_name'];
            $type = $vecteur['type'];
            $extension = pathinfo($vecteur['name'], PATHINFO_EXTENSION);
        
            self::verify_authorised_extension($type);

            // Création d'un nom de fichier unique pour éviter les écrasements
            $nouveau_nom = self::generate_new_filename('fichier', $extension);

            // Chemin complet du fichier de destination
            $chemin_destination = 'uploads/'. $nouveau_nom;

            // Téléversement du fichier
            $resultat = (move_uploaded_file($tmp_name, $chemin_destination)) ? $nouveau_nom : '';
        } 
        catch (Exception $exception) 
        {
            header("location: ../404.html");
        }
    
        return $resultat;
    }

    private static function verify_authorised_extension($ext)
    {
        if (!in_array($ext, self::$types_autorises)) 
        {
            throw new Exception("ERREUR : Type fichier interdit !!!");
        }
    }

    private static function generate_new_filename($info, $extension)
    {
        return self::generate_reference($info, 0, 12).'.'. $extension;
    }

    public static function generate_reference($base, $start, $long)
    {
        return strtoupper(substr(md5(sha1(date("Y-m-d H:i:s.u").$base)), $start, $long));
    }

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
            $dbname = ($_SERVER['SERVER_NAME'] === self::$LOCAL_DB_HOST) ? self::$LOCAL_DB_NAME : self::$ONLINE_DB_NAME;
            $dbuser = ($_SERVER['SERVER_NAME'] === self::$LOCAL_DB_HOST) ? self::$LOCAL_DB_USER : self::$ONLINE_DB_USER ;
            $dbpass = ($_SERVER['SERVER_NAME'] === self::$LOCAL_DB_HOST) ? self::$LOCAL_DB_PASS : self::$ONLINE_DB_PASS ;
            $dbhost = ($_SERVER['SERVER_NAME'] === self::$LOCAL_DB_HOST) ? self::$LOCAL_DB_HOST : self::$ONLINE_DB_HOST ;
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
        $session_name = self::getSessionAccount($type_account);
        $account = self::getSessionValue($session_name);       
        
        if (!isset($account) || $account->type_utilisateur != $type_account) {
            header("location: " . $level . self::$LOCATIONS['deconnection']);
            exit;
        }

        $pdo = self::generatePDO();
        $stmt = $pdo->prepare("SELECT etat_utilisateur FROM utilisateur WHERE id_utilisateur = :id");
        $stmt->execute([':id' => $account->id_utilisateur]);
        $etat = $stmt->fetchColumn();

        if ($etat != 1) {
            header("location: " . $level . self::$LOCATIONS['deconnection']);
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
            case -1: header("location: " . $level . self::$LOCATIONS['deconnection']); break;   
            case 0: header("location: " . $level . self::$LOCATIONS['home']); break;   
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
    public static function setSessionValue($session_name, $session_value) 
    {
        $_SESSION[$session_name] = $session_value;
    }

    /**
     * Méthode pour enregistrer une valeur dans une variabel session
     * @param string $session_name : Nom de la variable session
     * @return mixed
     */
    public static function getSessionValue($session_name) 
    {
        return (isset($_SESSION[$session_name])) ? $_SESSION[$session_name] : null;
    }
    
    /**
     * Ajoute un message à afficher à l'utilisateur
     * @param string $message Le message
     * @param string $type Type : success, error, warning, info
     */
    public static function addMessage($message, $type = 'info') 
    {
        self::$messages[] = ['text' => $message, 'type' => $type];
    }
    
    /**
     * Récupère tous les messages et les vide
     * @return array
     */
    public static function getMessages() 
    {
        $messages = self::$messages;
        self::$messages = [];
        return $messages;
    }
    
    /**
     * Méthode pour affichage des messages en HTML
     * @return string
     */
    public static function displayMessages() 
    {
        $html = '';
        
        foreach (self::getMessages() as $msg) 
        {
            $alertClass = match($msg['type']) 
            {
                'success' => 'alert-success',
                'error'   => 'alert-danger',
                'warning' => 'alert-warning',
                default   => 'alert-info'
            };
            $html .= '<div class="alert ' . $alertClass . ' alert-dismissible fade show" role="alert">';
            $html .= htmlspecialchars($msg['text']);
            $html .= '<button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>';
            $html .= '</div>';
        }

        return $html;
    }
    
    /**
     * Méthode pour exécution d'une requête SQL avec paramètres
     * @param string $sql : La requête SQL
     * @param array $params : Les paramètres de la requête
     */
    public static function executeQuery($sql, $params = []) 
    {
        $pdo = self::generatePDO();
        $stmt = $pdo->prepare($sql);
        $stmt->execute($params);
        return $stmt;
    }
    
    /**
     * Récupère toutes les lignes d'une requête
     * @param string $sql : La requête SQL
     * @param array $params : Les paramètres de la requête SQL
     * @return array
     */
    public static function fetchAll($sql, $params = []) 
    {
        return self::executeQuery($sql, $params)->fetchAll();
    }
    
    /**
     * Récupère une seule ligne
     * @param string $sql : La requête SQL
     * @param array $params : Les paramètres de la requête
     * @return object 
     */
    public static function fetchOne($sql, $params = []) 
    {
        return self::executeQuery($sql, $params)->fetchObject();
    }
    
    /**
     * Récupère la valeur d'une seule colonne
     * @param string $sql : La requête SQL
     * @param array $params : Les paramètres de la requête
     * @return array 
     */
    public static function fetchValue($sql, $params = []) 
    {
        return self::executeQuery($sql, $params)->fetchColumn();
    }
    
    /**
     * Insère une ligne dans une table
     * @param string $table : Le nom de la table
     * @param array $data : Les données à insérer dans la table
     * @return int : Le dernier ID inséré 
     */
    public static function insert($table, $data) 
    {
        $pdo = self::generatePDO();
        $fields = array_keys($data);
        $placeholders = ':' . implode(', :', $fields);
        $sql = "INSERT INTO $table (" . implode(', ', $fields) . ") VALUES ($placeholders)";
        $stmt = $pdo->prepare($sql);

        foreach ($data as $key => $value) 
        {
            // $stmt->bindValue(':' . $key, $value);
            $stmt->bindValue(':' . $key, $value, is_null($value) ? PDO::PARAM_NULL : PDO::PARAM_STR);
        }

        $stmt->execute();
        
        return $pdo->lastInsertId();
    }
    
    /**
     * Met à jour une ligne
     * @param string $table : Le nom de la table
     * @param array $data : Les données à insérer dans la table
     * @param string $where : Les conditions de la commande
     * @param array $whereParams : Les paramètres des condition de la commande
     * @return bool 
     */
    public static function update($table, $data, $where, $whereParams = []) 
    {
        $pdo = self::generatePDO();
        $sets = [];

        foreach (array_keys($data) as $field) 
        {
            $sets[] = "$field = :$field";
        }
        
        $sql = "UPDATE $table SET " . implode(', ', $sets) . " WHERE $where";
        $stmt = $pdo->prepare($sql);
        
        foreach ($data as $key => $value) 
        {
            $stmt->bindValue(':' . $key, $value);
        }
        
        foreach ($whereParams as $key => $value) 
        {
            $stmt->bindValue($key, $value);
        }
        
        return $stmt->execute();
    }
    
    /**
     * Supprime des lignes
     * @param string $table : Le nom de la table
     * @param string $where : Les conditions de la commande
     * @param array $params : Les paramètres des condition de la commande
     * @return int : Le le nombre de lignes affectées 
     */
    public static function delete($table, $where, $params = []) 
    {
        $sql = "DELETE FROM $table WHERE $where";
        return self::executeQuery($sql, $params)->rowCount();
    }
    
    /**
     * Échappe et sécurise une sortie HTML
     * @param string $string : Le flux HTML à sécuriser
     * @return string
     */
    public static function escape($string) 
    {
        return htmlspecialchars($string, ENT_QUOTES, 'UTF-8');
    }
}
?>