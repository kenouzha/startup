<?php
// admin.php - Espace Administrateur
session_start();
ob_start();

require_once 'core.php';

$type_account = core::getAccountTypeByName('admin');
core::checkAccessAuthorization($type_account);
$admin = core::getSessionValue(core::getSessionAccount($type_account));
$adminId = (isset($admin)) ? $admin->id_utilisateur : core::redirectAccessPage(core::$LEVELS['level01'], 0);

$pdo = core::generatePDO();

// Création du dossier d'upload si inexistant
$uploadDir = 'uploads/abonnements/';
if (!is_dir($uploadDir)) {
    mkdir($uploadDir, 0777, true);
}

// Traitement des actions AJAX
$action = $_GET['action'] ?? $_POST['action'] ?? '';
$techCount = '';

if ($action && $_SERVER['REQUEST_METHOD'] === 'POST') {
    header('Content-Type: application/json');
    $response = ['success' => false, 'message' => ''];
    
    try {
        switch ($action) {
            // ==================== GESTION SPÉCIALITÉS ====================
            case 'toggle_specialite':
                $id = (int)($_POST['id'] ?? 0);
                $currentEtat = (int)($_POST['etat'] ?? 1);
                $newEtat = ($currentEtat == 1) ? 0 : 1;
                core::update('specialite', ['etat_specialite' => $newEtat], 'id_sepecialite = :id', [':id' => $id]);
                $response['success'] = true;
                $response['message'] = 'Spécialité mise à jour';
                break;
                
            case 'save_specialite':
                $id = (int)($_POST['id'] ?? 0);
                $libelle = trim($_POST['libelle'] ?? '');
                if (empty($libelle)) throw new Exception('Le libellé est requis');
                
                if ($id > 0) {
                    core::update('specialite', ['libelle_specialite' => $libelle], 'id_sepecialite = :id', [':id' => $id]);
                } else {
                    $ref = 'SP-' . date('Ymd') . '-' . rand(100, 999);
                    core::insert('specialite', [
                        'reference_spcialite' => $ref,
                        'libelle_specialite' => $libelle,
                        'etat_specialite' => 1
                    ]);
                }
                $response['success'] = true;
                $response['message'] = 'Spécialité enregistrée';
                break;
                
            case 'delete_specialite':
                $id = (int)($_POST['id'] ?? 0);
                $techCount = core::fetchOne("SELECT COUNT(*) AS nbr_tech FROM utilisateur WHERE sepecialite_technicien_utilisateur = :id AND type_utilisateur = 2", [':id' => $id]);
                if ($techCount && $techCount->nbr_tech > 0) {
                    throw new Exception('Impossible de supprimer : ' . $techCount->nbr_tech . ' technicien(s) utilise(nt) cette spécialité');
                }
                core::delete('specialite', 'id_sepecialite = :id', [':id' => $id]);
                $response['success'] = true;
                $response['message'] = 'Spécialité supprimée';
                break;
            
            // ==================== GESTION ABONNEMENTS ====================
            case 'valider_abonnement':
                $abonnementId = (int)($_POST['abonnement_id'] ?? 0);
                
                $abonnement = core::fetchOne("SELECT * FROM abonnement WHERE id_abonnement = :id AND etat_abonnement = 0", [':id' => $abonnementId]);
                if (!$abonnement) {
                    throw new Exception('Abonnement non trouvé ou déjà traité');
                }
                
                // Mettre à jour l'abonnement
                core::update('abonnement', [
                    'etat_abonnement' => 1,
                    'date_debut_abonnement' => $abonnement->date_debut_abonnement
                ], 'id_abonnement = :id', [':id' => $abonnementId]);
                
                $response['success'] = true;
                $response['message'] = 'Abonnement validé avec succès';
                break;
                
            case 'refuser_abonnement':
                $abonnementId = (int)($_POST['abonnement_id'] ?? 0);
                $motif = trim($_POST['motif'] ?? '');
                
                $abonnement = core::fetchOne("SELECT * FROM abonnement WHERE id_abonnement = :id AND etat_abonnement = 0", [':id' => $abonnementId]);
                if (!$abonnement) {
                    throw new Exception('Abonnement non trouvé ou déjà traité');
                }
                
                core::update('abonnement', ['etat_abonnement' => 3], 'id_abonnement = :id', [':id' => $abonnementId]);
                
                $response['success'] = true;
                $response['message'] = 'Abonnement refusé';
                break;
                
            case 'annuler_abonnement':
                $abonnementId = (int)($_POST['abonnement_id'] ?? 0);
                
                $abonnement = core::fetchOne("SELECT * FROM abonnement WHERE id_abonnement = :id AND etat_abonnement = 1", [':id' => $abonnementId]);
                if (!$abonnement) {
                    throw new Exception('Abonnement non trouvé ou non actif');
                }
                
                core::update('abonnement', ['etat_abonnement' => 2], 'id_abonnement = :id', [':id' => $abonnementId]);
                
                $response['success'] = true;
                $response['message'] = 'Abonnement annulé avec succès';
                break;
            
            // ==================== GESTION UTILISATEURS ====================
            case 'toggle_user':
                $id = (int)($_POST['id'] ?? 0);
                $actionType = $_POST['toggle_action'] ?? 'ban';
                
                switch($actionType) {
                    case 'ban':
                        $newEtat = 2;
                        $message = 'Utilisateur banni';
                        break;
                    case 'restore':
                        $newEtat = 1;
                        $message = 'Utilisateur réactivé';
                        break;
                    case 'archive':
                        $newEtat = 0;
                        $message = 'Utilisateur archivé';
                        break;
                    default:
                        throw new Exception('Action inconnue');
                }
                
                core::update('utilisateur', ['etat_utilisateur' => $newEtat], 'id_utilisateur = :id', [':id' => $id]);
                $response['success'] = true;
                $response['message'] = $message;
                break;
                
            case 'delete_user_permanent':
                $id = (int)($_POST['id'] ?? 0);
                $user = core::fetchOne("SELECT etat_utilisateur FROM utilisateur WHERE id_utilisateur = :id", [':id' => $id]);
                if (!$user || $user->etat_utilisateur != 0) {
                    throw new Exception('Seuls les comptes archivés peuvent être supprimés définitivement');
                }
                if ($id == $adminId) {
                    throw new Exception('Vous ne pouvez pas supprimer votre propre compte');
                }
                core::delete('utilisateur', 'id_utilisateur = :id', [':id' => $id]);
                $response['success'] = true;
                $response['message'] = 'Utilisateur supprimé définitivement';
                break;
                
            case 'update_user':
                $id = (int)($_POST['id'] ?? 0);
                $nom = trim($_POST['nom'] ?? '');
                $prenom = trim($_POST['prenom'] ?? '');
                $email = trim($_POST['email'] ?? '');
                $mobile = trim($_POST['mobile'] ?? '');
                $codePostal = trim($_POST['code_postal'] ?? '');
                $specialiteId = !empty($_POST['specialite_id']) ? (int)$_POST['specialite_id'] : null;
                $adresseAtelier = trim($_POST['adresse_atelier'] ?? '');
                $services = trim($_POST['services'] ?? '');
                $nrc = trim($_POST['nrc'] ?? '');
                $na = trim($_POST['na'] ?? '');
                $nif = trim($_POST['nif'] ?? '');
                $rib = trim($_POST['rib'] ?? '');
                $ccp = trim($_POST['ccp'] ?? '');
                $newPassword = trim($_POST['new_password'] ?? '');
                $newType = !empty($_POST['type_utilisateur']) ? (int)$_POST['type_utilisateur'] : null;
                
                if (empty($nom) || empty($prenom) || empty($email)) {
                    throw new Exception('Nom, prénom et email sont requis');
                }
                
                $updateData = [
                    'nom_utilisateur' => $nom,
                    'prenom_utilisateur' => $prenom,
                    'email_utilisateur' => $email,
                    'mobile_utilisateur' => $mobile,
                    'code_postal_utilisateur' => $codePostal
                ];
                
                if ($specialiteId !== null) {
                    $updateData['sepecialite_technicien_utilisateur'] = $specialiteId;
                }
                if ($newType !== null) {
                    $updateData['type_utilisateur'] = $newType;
                }
                
                $updateData['adresse_technicien_utilisateur'] = $adresseAtelier;
                $updateData['services_technicien_utilisateur'] = $services;
                $updateData['nrc_technicien_utilisateur'] = $nrc;
                $updateData['na_technicien_utilisateur'] = $na;
                $updateData['nif_technicien_utilisateur'] = $nif;
                $updateData['rib_technicien_utilisateur'] = $rib;
                $updateData['ccp_technicien_utilisateur'] = $ccp;
                
                if (!empty($newPassword)) {
                    $updateData['password_utilisateur'] = password_hash($newPassword, PASSWORD_DEFAULT);
                }
                
                core::update('utilisateur', $updateData, 'id_utilisateur = :id', [':id' => $id]);
                $response['success'] = true;
                $response['message'] = 'Utilisateur mis à jour';
                break;
                
            case 'validate_technicien':
                $userId = (int)($_POST['user_id'] ?? 0);
                $specialiteId = (int)($_POST['specialite_id'] ?? 0);
                $adresseAtelier = trim($_POST['adresse_atelier'] ?? '');
                $services = trim($_POST['services'] ?? '');
                $nrc = trim($_POST['nrc'] ?? '');
                $na = trim($_POST['na'] ?? '');
                $nif = trim($_POST['nif'] ?? '');
                $rib = trim($_POST['rib'] ?? '');
                $ccp = trim($_POST['ccp'] ?? '');
                
                if ($specialiteId <= 0) throw new Exception('La spécialité est obligatoire');
                if (empty($adresseAtelier)) throw new Exception('L\'adresse de l\'atelier est obligatoire');
                
                core::update('utilisateur', [
                    'type_utilisateur' => 2,
                    'sepecialite_technicien_utilisateur' => $specialiteId,
                    'adresse_technicien_utilisateur' => $adresseAtelier,
                    'services_technicien_utilisateur' => $services,
                    'nrc_technicien_utilisateur' => $nrc,
                    'na_technicien_utilisateur' => $na,
                    'nif_technicien_utilisateur' => $nif,
                    'rib_technicien_utilisateur' => $rib,
                    'ccp_technicien_utilisateur' => $ccp,
                    'etat_utilisateur' => 1
                ], 'id_utilisateur = :id', [':id' => $userId]);
                
                $response['success'] = true;
                $response['message'] = 'Client promu technicien avec succès';
                break;
                
            case 'create_admin':
                $nom = trim($_POST['nom'] ?? '');
                $prenom = trim($_POST['prenom'] ?? '');
                $email = trim($_POST['email'] ?? '');
                $mobile = trim($_POST['mobile'] ?? '');
                $codePostal = trim($_POST['code_postal'] ?? '');
                $password = trim($_POST['password'] ?? '');
                
                if (empty($nom) || empty($prenom) || empty($email) || empty($password)) {
                    throw new Exception('Nom, prénom, email et mot de passe sont requis');
                }
                if (strlen($password) < 6) throw new Exception('Le mot de passe doit contenir au moins 6 caractères');
                
                $existing = core::fetchOne("SELECT id_utilisateur FROM utilisateur WHERE email_utilisateur = :email", [':email' => $email]);
                if ($existing) throw new Exception('Cet email est déjà utilisé');
                
                $ref = 'ADM-' . date('Y') . '-' . str_pad(rand(1, 999), 3, '0', STR_PAD_LEFT);
                $login = strtolower($prenom . '.' . $nom);
                $baseLogin = $login;
                $counter = 1;
                while (core::fetchValue("SELECT COUNT(*) FROM utilisateur WHERE login_utilisateur = :login", [':login' => $login]) > 0) {
                    $login = $baseLogin . $counter;
                    $counter++;
                }
                
                core::insert('utilisateur', [
                    'reference_utilisateur' => $ref,
                    'nom_utilisateur' => $nom,
                    'prenom_utilisateur' => $prenom,
                    'email_utilisateur' => $email,
                    'mobile_utilisateur' => $mobile,
                    'code_postal_utilisateur' => $codePostal,
                    'login_utilisateur' => $login,
                    'password_utilisateur' => password_hash($password, PASSWORD_DEFAULT),
                    'type_utilisateur' => 3,
                    'etat_utilisateur' => 1,
                    'date_inscription_utilisateur' => date('Y-m-d H:i:s')
                ]);
                
                $response['success'] = true;
                $response['message'] = 'Administrateur créé avec succès. Login: ' . $login;
                break;
                
            case 'update_profile':
                $nom = trim($_POST['nom'] ?? '');
                $prenom = trim($_POST['prenom'] ?? '');
                $email = trim($_POST['email'] ?? '');
                $mobile = trim($_POST['mobile'] ?? '');
                $codePostal = trim($_POST['code_postal'] ?? '');
                $newPassword = trim($_POST['new_password'] ?? '');
                
                if (empty($nom) || empty($prenom) || empty($email)) {
                    throw new Exception('Nom, prénom et email sont requis');
                }
                
                $updateData = [
                    'nom_utilisateur' => $nom,
                    'prenom_utilisateur' => $prenom,
                    'email_utilisateur' => $email,
                    'mobile_utilisateur' => $mobile,
                    'code_postal_utilisateur' => $codePostal
                ];
                
                if (!empty($newPassword)) {
                    $updateData['password_utilisateur'] = password_hash($newPassword, PASSWORD_DEFAULT);
                }
                
                core::update('utilisateur', $updateData, 'id_utilisateur = :id', [':id' => $adminId]);
                
                $updatedAdmin = core::fetchOne("SELECT * FROM utilisateur WHERE id_utilisateur = :id", [':id' => $adminId]);
                core::setSessionValue(core::getSessionAccount($type_account), $updatedAdmin);
                
                $response['success'] = true;
                $response['message'] = 'Profil mis à jour avec succès';
                break;
                
            case 'get_admin_profile':
                $adminProfile = core::fetchOne("SELECT * FROM utilisateur WHERE id_utilisateur = :id", [':id' => $adminId]);
                if ($adminProfile) {
                    $response['success'] = true;
                    $response['admin'] = $adminProfile;
                } else {
                    $response['success'] = false;
                    $response['message'] = 'Profil non trouvé';
                }
                break;
                
            case 'get_user_details':
                $userId = (int)($_POST['user_id'] ?? 0);
                $user = core::fetchOne("SELECT * FROM utilisateur WHERE id_utilisateur = :id", [':id' => $userId]);
                $response['success'] = true;
                $response['user'] = $user;
                break;
                
            case 'get_user_by_ref':
                $search = trim($_POST['reference'] ?? '');
                $user = core::fetchOne("SELECT * FROM utilisateur WHERE (reference_utilisateur = :search OR email_utilisateur = :search) AND type_utilisateur = 1", [':search' => $search]);
                if ($user) {
                    $response['success'] = true;
                    $response['user'] = $user;
                } else {
                    $response['success'] = false;
                    $response['message'] = 'Client non trouvé avec ces critères';
                }
                break;
                
            case 'search_users':
                $search = trim($_POST['search'] ?? '');
                $typeFilter = $_POST['type_filter'] ?? '';
                $etatFilter = $_POST['etat_filter'] ?? '';
                
                $sql = "SELECT * FROM utilisateur WHERE (nom_utilisateur LIKE :search 
                    OR prenom_utilisateur LIKE :search 
                    OR reference_utilisateur LIKE :search 
                    OR code_postal_utilisateur LIKE :search 
                    OR adresse_technicien_utilisateur LIKE :search
                    OR email_utilisateur LIKE :search)";
                $params = [':search' => '%' . $search . '%'];
                
                if ($typeFilter !== '') {
                    $sql .= " AND type_utilisateur = :type";
                    $params[':type'] = $typeFilter;
                }
                if ($etatFilter !== '') {
                    $sql .= " AND etat_utilisateur = :etat";
                    $params[':etat'] = $etatFilter;
                }
                
                $sql .= " ORDER BY id_utilisateur DESC";
                $users = core::fetchAll($sql, $params);
                
                $response['success'] = true;
                $response['users'] = $users;
                break;
                
            case 'get_abonnement_details':
                $abonnementId = (int)($_POST['abonnement_id'] ?? 0);
                $abonnement = core::fetchOne("
                    SELECT a.*, u.nom_utilisateur, u.prenom_utilisateur, u.email_utilisateur, u.mobile_utilisateur
                    FROM abonnement a
                    JOIN utilisateur u ON a.technicien_abonnement = u.id_utilisateur
                    WHERE a.id_abonnement = :id
                ", [':id' => $abonnementId]);
                
                if ($abonnement) {
                    $response['success'] = true;
                    $response['abonnement'] = $abonnement;
                } else {
                    $response['success'] = false;
                    $response['message'] = 'Abonnement non trouvé';
                }
                break;
                
            case 'get_historique_abonnements':
                $technicienId = (int)($_POST['technicien_id'] ?? 0);
                $historique = core::fetchAll("
                    SELECT * FROM abonnement 
                    WHERE technicien_abonnement = :id 
                    ORDER BY date_debut_abonnement DESC
                ", [':id' => $technicienId]);
                
                $response['success'] = true;
                $response['historique'] = $historique;
                break;
        }
    } catch (Exception $e) {
        $response['message'] = $e->getMessage();
    }
    
    echo json_encode($response);
    exit;
}

// Récupération des données pour l'affichage initial
$specialites = core::fetchAll("SELECT * FROM specialite ORDER BY id_sepecialite DESC");

// Statistiques
$stats = [
    'clients' => core::fetchValue("SELECT COUNT(*) FROM utilisateur WHERE type_utilisateur = 1 AND etat_utilisateur != 0"),
    'techniciens' => core::fetchValue("SELECT COUNT(*) FROM utilisateur WHERE type_utilisateur = 2 AND etat_utilisateur != 0"),
    'commandes' => core::fetchValue("SELECT COUNT(*) FROM commande"),
    'abonnements' => core::fetchValue("SELECT COUNT(*) FROM abonnement")
];

// Abonnements en attente de validation (etat_abonnement = 0)
$abonnementsAttente = core::fetchAll("
    SELECT a.*, u.nom_utilisateur, u.prenom_utilisateur, u.email_utilisateur, u.mobile_utilisateur
    FROM abonnement a 
    JOIN utilisateur u ON a.technicien_abonnement = u.id_utilisateur 
    WHERE a.etat_abonnement = 0
    ORDER BY a.date_debut_abonnement ASC
");

// Abonnements actifs (etat_abonnement = 1)
$abonnementsActifs = core::fetchAll("
    SELECT a.*, u.nom_utilisateur, u.prenom_utilisateur, u.email_utilisateur, u.mobile_utilisateur,
           DATE_ADD(a.date_debut_abonnement, INTERVAL a.duree_abonnement MONTH) as date_fin
    FROM abonnement a 
    JOIN utilisateur u ON a.technicien_abonnement = u.id_utilisateur 
    WHERE a.etat_abonnement = 1 AND DATE_ADD(a.date_debut_abonnement, INTERVAL a.duree_abonnement MONTH) >= CURDATE()
    ORDER BY a.date_debut_abonnement DESC
");

// Abonnements expirés (etat_abonnement = 1 mais date_fin < aujourd'hui)
$abonnementsExpires = core::fetchAll("
    SELECT a.*, u.nom_utilisateur, u.prenom_utilisateur, u.email_utilisateur, u.mobile_utilisateur,
           DATE_ADD(a.date_debut_abonnement, INTERVAL a.duree_abonnement MONTH) as date_fin
    FROM abonnement a 
    JOIN utilisateur u ON a.technicien_abonnement = u.id_utilisateur 
    WHERE a.etat_abonnement = 1 AND DATE_ADD(a.date_debut_abonnement, INTERVAL a.duree_abonnement MONTH) < CURDATE()
    ORDER BY a.date_debut_abonnement DESC
");

// Abonnements prochainement expirés (J-7)
$abonnementsExpirationProche = core::fetchAll("
    SELECT a.*, u.nom_utilisateur, u.prenom_utilisateur, u.email_utilisateur, u.mobile_utilisateur,
           DATE_ADD(a.date_debut_abonnement, INTERVAL a.duree_abonnement MONTH) as date_fin,
           DATEDIFF(DATE_ADD(a.date_debut_abonnement, INTERVAL a.duree_abonnement MONTH), CURDATE()) as jours_restants
    FROM abonnement a 
    JOIN utilisateur u ON a.technicien_abonnement = u.id_utilisateur 
    WHERE a.etat_abonnement = 1 
      AND DATE_ADD(a.date_debut_abonnement, INTERVAL a.duree_abonnement MONTH) BETWEEN CURDATE() AND DATE_ADD(CURDATE(), INTERVAL 7 DAY)
    ORDER BY jours_restants ASC
");

// Abonnements annulés (etat_abonnement = 2)
$abonnementsAnnules = core::fetchAll("
    SELECT a.*, u.nom_utilisateur, u.prenom_utilisateur, u.email_utilisateur, u.mobile_utilisateur
    FROM abonnement a 
    JOIN utilisateur u ON a.technicien_abonnement = u.id_utilisateur 
    WHERE a.etat_abonnement = 2
    ORDER BY a.date_debut_abonnement DESC
");

// Abonnements refusés (etat_abonnement = 3)
$abonnementsRefuses = core::fetchAll("
    SELECT a.*, u.nom_utilisateur, u.prenom_utilisateur, u.email_utilisateur, u.mobile_utilisateur
    FROM abonnement a 
    JOIN utilisateur u ON a.technicien_abonnement = u.id_utilisateur 
    WHERE a.etat_abonnement = 3
    ORDER BY a.date_debut_abonnement DESC
");

// Tous les abonnements pour l'historique
$tousAbonnements = core::fetchAll("
    SELECT a.*, u.nom_utilisateur, u.prenom_utilisateur, u.email_utilisateur, u.mobile_utilisateur,
           DATE_ADD(a.date_debut_abonnement, INTERVAL a.duree_abonnement MONTH) as date_fin
    FROM abonnement a 
    JOIN utilisateur u ON a.technicien_abonnement = u.id_utilisateur 
    ORDER BY a.date_debut_abonnement DESC
");
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=yes">
    <title>Admin - SyanaTech Services</title>
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>
        body {
            font-family: 'Outfit', sans-serif;
            background-color: #f4f6f9;
            color: #1e293b;
            min-height: 100vh;
            position: relative;
        }

        body::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background-image: radial-gradient(#cbd5e1 1px, transparent 1px);
            background-size: 30px 30px;
            opacity: 0.4;
            pointer-events: none;
            z-index: -1;
        }

        .navbar {
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(10px);
            box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.05);
            padding: 1rem 0;
        }

        .navbar-brand {
            color: #1e293b !important;
            font-weight: 700;
            font-size: 1.5rem;
        }

        .navbar-brand i {
            color: #4f46e5;
        }

        .nav-link {
            color: #475569 !important;
            font-weight: 500;
            transition: all 0.3s ease;
            margin: 0 5px;
            border-radius: 8px;
            padding: 8px 15px !important;
        }

        .nav-link:hover, .nav-link.active {
            color: #4f46e5 !important;
            background-color: #eef2ff;
        }

        .card {
            background: #ffffff;
            border: none;
            border-radius: 20px;
            box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.05), 0 2px 4px -1px rgba(0, 0, 0, 0.03);
            transition: transform 0.3s ease, box-shadow 0.3s ease;
            margin-bottom: 20px;
            overflow: hidden;
        }

        .card:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 15px -3px rgba(0, 0, 0, 0.1);
        }

        .stat-card {
            background: #ffffff;
            border-radius: 20px;
            padding: 25px 20px;
            text-align: center;
            box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.05);
            transition: all 0.3s ease;
            position: relative;
            z-index: 1;
            overflow: hidden;
            border: none;
            height: 100%;
        }

        .stat-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: linear-gradient(135deg, rgba(79, 70, 229, 0.03) 0%, rgba(6, 182, 212, 0.03) 100%);
            z-index: -1;
            opacity: 0;
            transition: opacity 0.4s ease;
        }

        .stat-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 15px -3px rgba(0, 0, 0, 0.1);
        }

        .stat-card:hover::before {
            opacity: 1;
        }

        .stat-number {
            font-size: 2.5rem;
            font-weight: 700;
            background: linear-gradient(135deg, #4f46e5 0%, #06b6d4 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            margin-bottom: 0.5rem;
        }

        .stat-icon-wrapper {
            width: 60px;
            height: 60px;
            margin: 0 auto 1rem;
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 15px;
            background: #eef2ff;
            color: #4f46e5;
            font-size: 1.8rem;
            transition: all 0.3s ease;
        }

        .stat-card:hover .stat-icon-wrapper {
            background: #4f46e5;
            color: #ffffff;
            border-radius: 50%;
        }

        .btn-modern {
            padding: 0.6rem 1.5rem;
            border-radius: 50px;
            font-weight: 600;
            letter-spacing: 0.5px;
            transition: all 0.3s ease;
            font-size: 0.9rem;
            text-transform: uppercase;
        }

        .btn-dark-custom {
            background: linear-gradient(135deg, #4f46e5 0%, #3730a3 100%);
            border: none;
            color: white;
            box-shadow: 0 4px 15px rgba(79, 70, 229, 0.3);
            border-radius: 50px;
            padding: 0.6rem 1.5rem;
            font-weight: 600;
            letter-spacing: 0.5px;
            transition: all 0.3s ease;
        }

        .btn-dark-custom:hover {
            background: linear-gradient(135deg, #3730a3 0%, #312e81 100%);
            color: white;
            transform: translateY(-2px);
            box-shadow: 0 8px 20px rgba(79, 70, 229, 0.4);
        }

        .modal-content {
            border: none;
            border-radius: 20px;
            overflow: hidden;
            box-shadow: 0 10px 25px -5px rgba(0, 0, 0, 0.1);
        }

        .modal-header {
            background: linear-gradient(135deg, #4f46e5 0%, #06b6d4 100%);
            color: white;
            border-bottom: none;
            padding: 1.5rem;
        }

        .modal-header .modal-title {
            font-weight: 600;
        }

        .btn-close-white {
            filter: brightness(0) invert(1);
            opacity: 0.8;
        }
        
        .btn-close-white:hover {
            opacity: 1;
        }

        .form-control, .form-select {
            border-radius: 10px;
            padding: 0.6rem 1rem;
            border: 1px solid #cbd5e1;
            background-color: #f8fafc;
            transition: all 0.3s ease;
        }

        .form-control:focus, .form-select:focus {
            border-color: #4f46e5;
            box-shadow: 0 0 0 0.25rem rgba(79, 70, 229, 0.25);
            background-color: #ffffff;
        }

        .table-responsive {
            border-radius: 15px;
            overflow: hidden;
        }
        
        .table {
            margin-bottom: 0;
            vertical-align: middle;
        }
        
        .table th {
            background-color: #f8fafc;
            color: #475569;
            font-weight: 600;
            border-bottom: 2px solid #e2e8f0;
            padding: 1rem;
        }
        
        .table td {
            padding: 1rem;
            color: #1e293b;
            border-bottom: 1px solid #f1f5f9;
        }

        .table-actions {
            white-space: nowrap;
        }

        footer {
            text-align: center;
            padding: 30px;
            color: #64748b;
            font-size: 0.95rem;
            font-weight: 500;
        }

        .badge-expiration-proche {
            background: #f59e0b;
            color: #fff;
            animation: pulse 2s infinite;
        }

        @keyframes pulse {
            0% { box-shadow: 0 0 0 0 rgba(245, 158, 11, 0.7); }
            70% { box-shadow: 0 0 0 10px rgba(245, 158, 11, 0); }
            100% { box-shadow: 0 0 0 0 rgba(245, 158, 11, 0); }
        }
        
        .section-title-admin {
            font-size: 2rem;
            font-weight: 700;
            color: #1e293b;
            margin-bottom: 2rem;
            position: relative;
            display: inline-block;
            padding-bottom: 0.5rem;
        }

        .section-title-admin::after {
            content: '';
            position: absolute;
            bottom: 0;
            left: 0;
            width: 60px;
            height: 4px;
            background: linear-gradient(135deg, #4f46e5 0%, #06b6d4 100%);
            border-radius: 10px;
        }
    </style>
</head>
<body>

<nav class="navbar navbar-expand-lg sticky-top">
    <div class="container">
        <a class="navbar-brand fw-bold" href="#">
            <i class="bi bi-shield-lock-fill me-2"></i>Admin Panel
        </a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav ms-auto">
                <li class="nav-item"><a class="nav-link active" href="#" data-section="dashboard"><i class="bi bi-speedometer2 me-1"></i>Dashboard</a></li>
                <li class="nav-item"><a class="nav-link" href="#" data-section="specialites"><i class="bi bi-tags me-1"></i>Spécialités</a></li>
                <li class="nav-item"><a class="nav-link" href="#" data-section="abonnements"><i class="bi bi-credit-card me-1"></i>Abonnements</a></li>
                <li class="nav-item"><a class="nav-link" href="#" data-section="users"><i class="bi bi-people me-1"></i>Utilisateurs</a></li>
                <li class="nav-item"><a class="nav-link" href="#" data-section="profile"><i class="bi bi-person-gear me-1"></i>Mon profil</a></li>
            </ul>
            <a href="<?= core::$LEVELS['level01'] . core::$LOCATIONS['deconnection'] ?>" class="btn btn-sm btn-danger ms-3">
                <i class="bi bi-box-arrow-right"></i> Déconnexion
            </a>
        </div>
    </div>
</nav>

<div class="container mt-4">
    <div id="messagesArea"><?= core::displayMessages() ?></div>
    <div id="mainContent"></div>
</div>

<footer>
    <i class="bi bi-dot"></i> SyanaTech Services - Espace Administrateur
</footer>

<!-- MODALES -->
<!-- Modal Spécialité -->
<div class="modal fade" id="specialiteModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title"><i class="bi bi-tag"></i> Nouvelle spécialité</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <form id="specialiteForm">
                    <input type="hidden" name="id" id="specialiteId" value="0">
                    <div class="mb-3">
                        <label class="form-label">Libellé de la spécialité *</label>
                        <input type="text" class="form-control" name="libelle" id="specialiteLibelle" required>
                    </div>
                </form>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Annuler</button>
                <button type="button" class="btn btn-dark-custom" id="saveSpecialiteBtn">Enregistrer</button>
            </div>
        </div>
    </div>
</div>

<!-- Modal Validation Technicien -->
<div class="modal fade" id="validateTechnicienModal" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title"><i class="bi bi-person-up"></i> Valider un technicien</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <form id="validateTechnicienForm">
                    <input type="hidden" name="user_id" id="validateUserId">
                    <div class="mb-3">
                        <label class="form-label">Rechercher un client (référence ou email)</label>
                        <div class="input-group">
                            <input type="text" class="form-control" id="searchClientRef" placeholder="Référence client ou adresse email">
                            <button type="button" class="btn btn-outline-secondary" id="searchClientBtn"><i class="bi bi-search"></i> Chercher</button>
                        </div>
                        <div id="clientInfo" class="mt-2 d-none">
                            <div class="alert alert-info">
                                <strong>Client trouvé :</strong> <span id="clientName"></span><br>
                                <strong>Email :</strong> <span id="clientEmail"></span>
                            </div>
                        </div>
                    </div>
                    <hr>
                    <div class="mb-3">
                        <label class="form-label">Spécialité *</label>
                        <select class="form-select" name="specialite_id" id="techSpecialite" required>
                            <option value="">-- Sélectionner --</option>
                            <?php foreach ($specialites as $spec): ?>
                                <option value="<?= $spec['id_sepecialite'] ?>"><?= core::escape($spec['libelle_specialite']) ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Adresse atelier *</label>
                        <textarea class="form-control" name="adresse_atelier" id="techAdresse" rows="2" required></textarea>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Services proposés</label>
                        <textarea class="form-control" name="services" id="techServices" rows="2" placeholder="Décrivez les services proposés"></textarea>
                    </div>
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label">NRC</label>
                            <input type="text" class="form-control" name="nrc" id="techNrc">
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">NA</label>
                            <input type="text" class="form-control" name="na" id="techNa">
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">NIF</label>
                            <input type="text" class="form-control" name="nif" id="techNif">
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">RIB</label>
                            <input type="text" class="form-control" name="rib" id="techRib">
                        </div>
                        <div class="col-md-12 mb-3">
                            <label class="form-label">CCP</label>
                            <input type="text" class="form-control" name="ccp" id="techCcp">
                        </div>
                    </div>
                </form>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Annuler</button>
                <button type="button" class="btn btn-dark-custom" id="submitValidateTechnicienBtn">Valider comme technicien</button>
            </div>
        </div>
    </div>
</div>

<!-- Modal Modification Utilisateur -->
<div class="modal fade" id="editUserModal" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title"><i class="bi bi-pencil-square"></i> Modifier l'utilisateur</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <form id="editUserForm">
                    <input type="hidden" name="id" id="editUserId">
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Nom *</label>
                            <input type="text" class="form-control" name="nom" id="editNom" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Prénom *</label>
                            <input type="text" class="form-control" name="prenom" id="editPrenom" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Email *</label>
                            <input type="email" class="form-control" name="email" id="editEmail" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Mobile</label>
                            <input type="text" class="form-control" name="mobile" id="editMobile">
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Code postal</label>
                            <input type="text" class="form-control" name="code_postal" id="editCodePostal">
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Type d'utilisateur</label>
                            <select class="form-select" name="type_utilisateur" id="editType">
                                <option value="1">Client</option>
                                <option value="2">Technicien</option>
                                <option value="3">Administrateur</option>
                            </select>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Nouveau mot de passe (laisser vide pour ne pas changer)</label>
                            <input type="password" class="form-control" name="new_password" id="editPassword">
                        </div>
                    </div>
                    <hr>
                    <div id="technicianFields" style="display: none;">
                        <h6 class="fw-bold">Champs technicien</h6>
                        <div class="row">
                            <div class="col-md-12 mb-3">
                                <label class="form-label">Spécialité</label>
                                <select class="form-select" name="specialite_id" id="editSpecialite">
                                    <option value="">-- Aucune --</option>
                                    <?php foreach ($specialites as $spec): ?>
                                        <option value="<?= $spec['id_sepecialite'] ?>"><?= core::escape($spec['libelle_specialite']) ?></option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                            <div class="col-md-12 mb-3">
                                <label class="form-label">Adresse atelier</label>
                                <textarea class="form-control" name="adresse_atelier" id="editAdresseAtelier" rows="2"></textarea>
                            </div>
                            <div class="col-md-12 mb-3">
                                <label class="form-label">Services</label>
                                <textarea class="form-control" name="services" id="editServices" rows="2"></textarea>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label">NRC</label>
                                <input type="text" class="form-control" name="nrc" id="editNrc">
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label">NA</label>
                                <input type="text" class="form-control" name="na" id="editNa">
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label">NIF</label>
                                <input type="text" class="form-control" name="nif" id="editNif">
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label">RIB</label>
                                <input type="text" class="form-control" name="rib" id="editRib">
                            </div>
                            <div class="col-md-12 mb-3">
                                <label class="form-label">CCP</label>
                                <input type="text" class="form-control" name="ccp" id="editCcp">
                            </div>
                        </div>
                    </div>
                </form>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Annuler</button>
                <button type="button" class="btn btn-dark-custom" id="submitEditUserBtn">Enregistrer</button>
            </div>
        </div>
    </div>
</div>

<!-- Modal Création Admin -->
<div class="modal fade" id="createAdminModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title"><i class="bi bi-person-plus"></i> Créer un administrateur</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <form id="createAdminForm">
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Nom *</label>
                            <input type="text" class="form-control" name="nom" id="adminNom" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Prénom *</label>
                            <input type="text" class="form-control" name="prenom" id="adminPrenom" required>
                        </div>
                        <div class="col-md-12 mb-3">
                            <label class="form-label">Email *</label>
                            <input type="email" class="form-control" name="email" id="adminEmail" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Mobile</label>
                            <input type="text" class="form-control" name="mobile" id="adminMobile">
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Code postal</label>
                            <input type="text" class="form-control" name="code_postal" id="adminCodePostal">
                        </div>
                        <div class="col-md-12 mb-3">
                            <label class="form-label">Mot de passe * (min 6 caractères)</label>
                            <input type="password" class="form-control" name="password" id="adminPassword" required>
                        </div>
                    </div>
                </form>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Annuler</button>
                <button type="button" class="btn btn-dark-custom" id="submitCreateAdminBtn">Créer</button>
            </div>
        </div>
    </div>
</div>

<!-- Modal Confirmation -->
<div class="modal fade" id="confirmModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Confirmation</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body" id="confirmMessage"></div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Annuler</button>
                <button type="button" class="btn btn-danger" id="confirmActionBtn">Confirmer</button>
            </div>
        </div>
    </div>
</div>

<!-- Modal Refus Abonnement -->
<div class="modal fade" id="refusAbonnementModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title"><i class="bi bi-x-circle"></i> Refuser l'abonnement</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <form id="refusAbonnementForm">
                    <input type="hidden" name="abonnement_id" id="refusAbonnementId">
                    <div class="mb-3">
                        <label class="form-label">Motif du refus</label>
                        <textarea class="form-control" name="motif" id="refusMotif" rows="3" placeholder="Expliquez pourquoi cet abonnement est refusé..."></textarea>
                        <small class="text-muted">Ce motif sera visible par le technicien</small>
                    </div>
                </form>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Annuler</button>
                <button type="button" class="btn btn-danger" id="submitRefusAbonnementBtn">Confirmer le refus</button>
            </div>
        </div>
    </div>
</div>

<!-- Modal Visualisation PDF -->
<div class="modal fade" id="pdfModal" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title"><i class="bi bi-file-pdf"></i> Justificatif d'abonnement</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <iframe id="pdfFrame" src="" style="width:100%; height:500px;" frameborder="0"></iframe>
            </div>
        </div>
    </div>
</div>

<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script>
// Données injectées depuis PHP
const stats = <?= json_encode($stats) ?>;
const specialites = <?= json_encode($specialites) ?>;
const abonnementsAttente = <?= json_encode($abonnementsAttente) ?>;
const abonnementsActifs = <?= json_encode($abonnementsActifs) ?>;
const abonnementsExpirationProche = <?= json_encode($abonnementsExpirationProche) ?>;
const abonnementsExpires = <?= json_encode($abonnementsExpires) ?>;
const abonnementsAnnules = <?= json_encode($abonnementsAnnules) ?>;
const abonnementsRefuses = <?= json_encode($abonnementsRefuses) ?>;
const tousAbonnements = <?= json_encode($tousAbonnements) ?>;

let currentUsers = [];
let currentPendingAction = null;
let currentPendingData = null;

function showMessage(msg, type) {
    const alertClass = type === 'success' ? 'alert-success' : (type === 'error' ? 'alert-danger' : 'alert-info');
    const html = `<div class="alert ${alertClass} alert-dismissible fade show shadow-lg" role="alert" style="position: fixed; top: 20px; right: 20px; z-index: 9999; min-width: 300px; animation: slideInRight 0.3s ease-out;">
        ${msg}<button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>`;
    if (!$('style#toast-anim').length) {
        $('<style id="toast-anim">@keyframes slideInRight { from { transform: translateX(100%); opacity: 0; } to { transform: translateX(0); opacity: 1; } }</style>').appendTo('head');
    }
    $('#messagesArea').html(html);
    setTimeout(() => $('.alert').fadeOut(), 4000);
}

function confirmAction(message, onConfirm) {
    $('#confirmMessage').text(message);
    $('#confirmModal').modal('show');
    $('#confirmActionBtn').off('click').on('click', function() {
        $('#confirmModal').modal('hide');
        if (onConfirm) onConfirm();
    });
}

function escapeHtml(str) {
    if(!str) return '';
    return str.replace(/[&<>]/g, function(m) {
        if(m === '&') return '&amp;';
        if(m === '<') return '&lt;';
        if(m === '>') return '&gt;';
        return m;
    });
}

// ==================== DASHBOARD ====================
function loadDashboard() {
    let html = `<div class="row mb-4">
        <div class="col-12"><h2 class="section-title-admin"><i class="bi bi-speedometer2 me-2"></i>Tableau de bord</h2></div>
    </div>
    <div class="row g-4">
        <div class="col-md-3 col-sm-6"><div class="stat-card"><div class="stat-icon-wrapper"><i class="bi bi-person"></i></div><div class="stat-number">${stats.clients}</div><div class="text-muted fw-medium text-uppercase small">Clients actifs</div></div></div>
        <div class="col-md-3 col-sm-6"><div class="stat-card"><div class="stat-icon-wrapper"><i class="bi bi-wrench"></i></div><div class="stat-number">${stats.techniciens}</div><div class="text-muted fw-medium text-uppercase small">Techniciens actifs</div></div></div>
        <div class="col-md-3 col-sm-6"><div class="stat-card"><div class="stat-icon-wrapper"><i class="bi bi-cart"></i></div><div class="stat-number">${stats.commandes}</div><div class="text-muted fw-medium text-uppercase small">Commandes totales</div></div></div>
        <div class="col-md-3 col-sm-6"><div class="stat-card"><div class="stat-icon-wrapper"><i class="bi bi-credit-card"></i></div><div class="stat-number">${stats.abonnements}</div><div class="text-muted fw-medium text-uppercase small">Abonnements</div></div></div>
    </div>
    <div class="row mt-5">
        <div class="col-md-6 mb-4">
            <div class="card p-4 h-100">
                <h4 class="fw-bold text-dark mb-4"><i class="bi bi-lightning-charge text-primary me-2"></i> Actions rapides</h4>
                <div class="d-grid gap-3">
                    <button class="btn btn-dark-custom" onclick="$('#createAdminModal').modal('show')"><i class="bi bi-person-plus me-2"></i> Créer un administrateur</button>
                    <button class="btn btn-outline-primary btn-modern" onclick="$('#validateTechnicienModal').modal('show')"><i class="bi bi-person-up me-2"></i> Valider un technicien</button>
                </div>
            </div>
        </div>
        <div class="col-md-6 mb-4">
            <div class="card p-4 h-100">
                <h4 class="fw-bold text-dark mb-3"><i class="bi bi-info-circle text-primary me-2"></i> Bienvenue</h4>
                <p class="text-muted" style="line-height: 1.8;">Gérez les spécialités, les abonnements, les utilisateurs et supervisez l'activité de la plateforme avec cette nouvelle interface moderne et intuitive.</p>
            </div>
        </div>
    </div>`;
    $('#mainContent').html(html);
}

// ==================== SPÉCIALITÉS ====================
function loadSpecialites() {
    let rows = '';
    specialites.forEach(s => {
        rows += `<tr>
            <td>${s.id_sepecialite}</td>
            <td>${escapeHtml(s.reference_spcialite)}</td>
            <td><input type="text" class="form-control form-control-sm libelle-input" data-id="${s.id_sepecialite}" value="${escapeHtml(s.libelle_specialite)}"></td>
            <td><span class="badge ${s.etat_specialite == 1 ? 'bg-success' : 'bg-secondary'}">${s.etat_specialite == 1 ? 'Activée' : 'Archivée'}</span></td>
            <td class="table-actions">
                <button class="btn btn-sm btn-outline-primary save-spec me-1" data-id="${s.id_sepecialite}"><i class="bi bi-save"></i></button>
                <button class="btn btn-sm btn-outline-secondary toggle-spec me-1" data-id="${s.id_sepecialite}" data-etat="${s.etat_specialite}">
                    <i class="bi bi-${s.etat_specialite == 1 ? 'archive' : 'arrow-repeat'}"></i>
                </button>
                <button class="btn btn-sm btn-outline-danger delete-spec" data-id="${s.id_sepecialite}" data-libelle="${escapeHtml(s.libelle_specialite)}">
                    <i class="bi bi-trash"></i>
                </button>
            </td>
        </tr>`;
    });
    let html = `<div class="row mb-4">
        <div class="col-12"><h2 class="section-title-admin"><i class="bi bi-tags me-2"></i>Gestion des spécialités</h2></div>
    </div>
    <div class="card p-3">
        <div class="mb-3"><button class="btn btn-dark-custom" id="newSpecialiteBtn"><i class="bi bi-plus-circle"></i> Nouvelle spécialité</button></div>
        <div class="table-responsive"><table class="table table-hover"><thead><tr><th>ID</th><th>Référence</th><th>Libellé</th><th>État</th><th>Actions</th></tr></thead><tbody>${rows}</tbody></table></div>
    </div>`;
    $('#mainContent').html(html);
    
    $('.save-spec').click(function() {
        let id = $(this).data('id');
        let input = $(this).closest('tr').find('.libelle-input');
        let libelle = input.val();
        $.post('admin.php', {action: 'save_specialite', id: id, libelle: libelle}, function(res) {
            showMessage(res.message, res.success ? 'success' : 'error');
            if(res.success) setTimeout(() => location.reload(), 2000);
        }, 'json');
    });
    
    $('.toggle-spec').click(function() {
        let id = $(this).data('id');
        let etat = $(this).data('etat');
        $.post('admin.php', {action: 'toggle_specialite', id: id, etat: etat}, function(res) {
            showMessage(res.message, res.success ? 'success' : 'error');
            if(res.success) setTimeout(() => location.reload(), 2000);
        }, 'json');
    });
    
    $('.delete-spec').click(function() {
        let id = $(this).data('id');
        let libelle = $(this).data('libelle');
        confirmAction(`Supprimer définitivement la spécialité "${libelle}" ? Cette action est irréversible.`, function() {
            $.post('admin.php', {action: 'delete_specialite', id: id}, function(res) {
                showMessage(res.message, res.success ? 'success' : 'error');
                if(res.success) setTimeout(() => location.reload(), 2000);
            }, 'json');
        });
    });
    
    $('#newSpecialiteBtn').click(() => {
        $('#specialiteId').val(0);
        $('#specialiteLibelle').val('');
        $('#specialiteModal').modal('show');
    });
    
    $('#saveSpecialiteBtn').click(() => {
        let id = $('#specialiteId').val();
        let libelle = $('#specialiteLibelle').val().trim();
        if(!libelle) { showMessage('Veuillez saisir un libellé', 'error'); return; }
        $.post('admin.php', {action: 'save_specialite', id: id, libelle: libelle}, function(res) {
            showMessage(res.message, res.success ? 'success' : 'error');
            if(res.success) {
                $('#specialiteModal').modal('hide');
                setTimeout(() => location.reload(), 2000);
            }
        }, 'json');
    });
}

// ==================== ABONNEMENTS ====================
function loadAbonnements() {
    let attenteHtml = '';
    let actifsHtml = '';
    let expirationProcheHtml = '';
    let expiresHtml = '';
    let annulesHtml = '';
    let refusesHtml = '';
    let tousHtml = '';
    
    // Abonnements en attente
    if(abonnementsAttente.length === 0) {
        attenteHtml = '<tr><td colspan="8" class="text-center">Aucun abonnement en attente</td></tr>';
    } else {
        abonnementsAttente.forEach(a => {
            attenteHtml += `<tr>
                <td>${a.id_abonnement}</td>
                <td>${escapeHtml(a.reference_abonnement)}</td>
                <td>${escapeHtml(a.prenom_utilisateur + ' ' + a.nom_utilisateur)}</td>
                <td>${Number(a.montant_abonnement).toLocaleString()} DA</td>
                <td>${a.date_debut_abonnement}</td>
                <td>${a.duree_abonnement} mois</td>
                <td><a href="#" class="view-pdf" data-pdf="${escapeHtml(a.talent_ccp_abonnement)}"><i class="bi bi-file-pdf text-danger"></i> Voir PDF</a></td>
                <td class="table-actions">
                    <button class="btn btn-sm btn-success valider-abonnement" data-id="${a.id_abonnement}"><i class="bi bi-check-lg"></i> Valider</button>
                    <button class="btn btn-sm btn-danger refuser-abonnement" data-id="${a.id_abonnement}"><i class="bi bi-x-lg"></i> Refuser</button>
                </td>
            </tr>`;
        });
    }
    
    // Abonnements actifs
    if(abonnementsActifs.length === 0) {
        actifsHtml = '<tr><td colspan="7" class="text-center">Aucun abonnement actif</td></tr>';
    } else {
        abonnementsActifs.forEach(a => {
            const estExpire = new Date(a.date_fin) < new Date();
            actifsHtml += `<tr>
                <td>${a.id_abonnement}</td>
                <td>${escapeHtml(a.reference_abonnement)}</td>
                <td>${escapeHtml(a.prenom_utilisateur + ' ' + a.nom_utilisateur)}</td>
                <td>${Number(a.montant_abonnement).toLocaleString()} DA</td>
                <td>${a.date_debut_abonnement}</td>
                <td>${a.duree_abonnement} mois</td>
                <td>${a.date_fin}</td>
                <td>
                    <span class="badge ${estExpire ? 'bg-danger' : 'bg-success'}">${estExpire ? 'Expiré' : 'Actif'}</span>
                </td>
                <td class="table-actions">
                    <button class="btn btn-sm btn-warning annuler-abonnement" data-id="${a.id_abonnement}" data-ref="${escapeHtml(a.reference_abonnement)}"><i class="bi bi-ban"></i> Annuler</button>
                </td>
            </tr>`;
        });
    }
    
    // Abonnements expiration proche
    if(abonnementsExpirationProche.length === 0) {
        expirationProcheHtml = '<tr><td colspan="6" class="text-center">Aucun abonnement expirant prochainement</td></tr>';
    } else {
        abonnementsExpirationProche.forEach(a => {
            expirationProcheHtml += `<tr class="table-warning">
                <td>${a.id_abonnement}</td>
                <td>${escapeHtml(a.reference_abonnement)}</td>
                <td>${escapeHtml(a.prenom_utilisateur + ' ' + a.nom_utilisateur)}</td>
                <td>${a.date_fin}</td>
                <td><span class="badge badge-expiration-proche">Expire dans ${a.jours_restants} jour(s)</span></td>
                <td><a href="#" class="view-pdf" data-pdf="${escapeHtml(a.talent_ccp_abonnement)}"><i class="bi bi-file-pdf text-danger"></i> Voir PDF</a></td>
            </tr>`;
        });
    }
    
    // Abonnements expirés
    if(abonnementsExpires.length === 0) {
        expiresHtml = '<tr><td colspan="6" class="text-center">Aucun abonnement expiré</td></tr>';
    } else {
        abonnementsExpires.forEach(a => {
            expiresHtml += `<tr>
                <td>${a.id_abonnement}</td>
                <td>${escapeHtml(a.reference_abonnement)}</td>
                <td>${escapeHtml(a.prenom_utilisateur + ' ' + a.nom_utilisateur)}</td>
                <td>${a.date_fin}</td>
                <td><span class="badge bg-secondary">Expiré</span></td>
                <td><a href="#" class="view-pdf" data-pdf="${escapeHtml(a.talent_ccp_abonnement)}"><i class="bi bi-file-pdf text-danger"></i> Voir PDF</a></td>
            </tr>`;
        });
    }
    
    // Abonnements annulés
    if(abonnementsAnnules.length === 0) {
        annulesHtml = '<tr><td colspan="7" class="text-center">Aucun abonnement annulé</td></tr>';
    } else {
        abonnementsAnnules.forEach(a => {
            annulesHtml += `<tr>
                <td>${a.id_abonnement}</td>
                <td>${escapeHtml(a.reference_abonnement)}</td>
                <td>${escapeHtml(a.prenom_utilisateur + ' ' + a.nom_utilisateur)}</td>
                <td>${a.date_debut_abonnement}</td>
                <td>${a.duree_abonnement} mois</td>
                <td><span class="badge bg-danger">Annulé</span></td>
                <td><a href="#" class="view-pdf" data-pdf="${escapeHtml(a.talent_ccp_abonnement)}"><i class="bi bi-file-pdf text-danger"></i> Voir PDF</a></td>
            </tr>`;
        });
    }
    
    // Abonnements refusés
    if(abonnementsRefuses.length === 0) {
        refusesHtml = '<tr><td colspan="7" class="text-center">Aucun abonnement refusé</td></tr>';
    } else {
        abonnementsRefuses.forEach(a => {
            refusesHtml += `<tr>
                <td>${a.id_abonnement}</td>
                <td>${escapeHtml(a.reference_abonnement)}</td>
                <td>${escapeHtml(a.prenom_utilisateur + ' ' + a.nom_utilisateur)}</td>
                <td>${a.date_debut_abonnement}</td>
                <td>${a.duree_abonnement} mois</td>
                <td><span class="badge bg-danger">Refusé</span></td>
                <td><a href="#" class="view-pdf" data-pdf="${escapeHtml(a.talent_ccp_abonnement)}"><i class="bi bi-file-pdf text-danger"></i> Voir PDF</a></td>
            </tr>`;
        });
    }
    
    // Tous les abonnements
    if(tousAbonnements.length === 0) {
        tousHtml = '<tr><td colspan="7" class="text-center">Aucun abonnement</td></tr>';
    } else {
        tousAbonnements.forEach(a => {
            let statutBadge = '';
            if(a.etat_abonnement == 0) statutBadge = '<span class="badge bg-warning">En attente</span>';
            else if(a.etat_abonnement == 1 && new Date(a.date_fin) < new Date()) statutBadge = '<span class="badge bg-secondary">Expiré</span>';
            else if(a.etat_abonnement == 1) statutBadge = '<span class="badge bg-success">Actif</span>';
            else if(a.etat_abonnement == 2) statutBadge = '<span class="badge bg-danger">Annulé</span>';
            else if(a.etat_abonnement == 3) statutBadge = '<span class="badge bg-danger">Refusé</span>';
            
            tousHtml += `<tr>
                <td>${a.id_abonnement}</td>
                <td>${escapeHtml(a.reference_abonnement)}</td>
                <td>${escapeHtml(a.prenom_utilisateur + ' ' + a.nom_utilisateur)}</td>
                <td>${Number(a.montant_abonnement).toLocaleString()} DA</td>
                <td>${a.date_debut_abonnement}</td>
                <td>${a.duree_abonnement} mois</td>
                <td>${statutBadge}</td>
                <td><a href="#" class="view-pdf" data-pdf="${escapeHtml(a.talent_ccp_abonnement)}"><i class="bi bi-file-pdf text-danger"></i> Voir PDF</a></td>
            </tr>`;
        });
    }
    
    let html = `<div class="row mb-4 align-items-center">
        <div class="col-md-8"><h2 class="section-title-admin mb-0"><i class="bi bi-credit-card me-2"></i>Gestion des abonnements</h2></div>
        <div class="col-md-4">
            <div class="input-group">
                <span class="input-group-text bg-white border-end-0"><i class="bi bi-search text-muted"></i></span>
                <input type="text" class="form-control border-start-0" id="searchAbonnementsInput" placeholder="Rechercher (réf, nom, ID...)">
            </div>
        </div>
    </div>
    
    <!-- Abonnements en attente de validation -->
    <div class="card p-3 mb-4">
        <h5 class="mb-3"><i class="bi bi-clock-history text-warning"></i> Abonnements en attente de validation</h5>
        <div class="table-responsive"><table class="table table-hover"><thead><tr><th>ID</th><th>Référence</th><th>Technicien</th><th>Montant</th><th>Date début</th><th>Durée</th><th>Justificatif</th><th>Actions</th></tr></thead><tbody>${attenteHtml}</tbody></table></div>
    </div>
    
    <!-- Abonnements expirant prochainement (Alerte) -->
    ${abonnementsExpirationProche.length > 0 ? `
    <div class="card p-3 mb-4 border-warning">
        <h5 class="mb-3"><i class="bi bi-exclamation-triangle text-warning"></i> Abonnements expirant dans moins de 7 jours</h5>
        <div class="table-responsive"><table class="table table-hover"><thead><tr><th>ID</th><th>Référence</th><th>Technicien</th><th>Date d'expiration</th><th>Alerte</th><th>Justificatif</th></tr></thead><tbody>${expirationProcheHtml}</tbody></table></div>
    </div>
    ` : ''}
    
    <!-- Abonnements actifs -->
    <div class="card p-3 mb-4">
        <h5 class="mb-3"><i class="bi bi-check-circle text-success"></i> Abonnements actifs</h5>
        <div class="table-responsive"><table class="table table-hover"><thead><tr><th>ID</th><th>Référence</th><th>Technicien</th><th>Montant</th><th>Date début</th><th>Durée</th><th>Date fin</th><th>Statut</th><th>Actions</th></tr></thead><tbody>${actifsHtml}</tbody></table></div>
    </div>
    
    <!-- Abonnements expirés -->
    <div class="card p-3 mb-4">
        <h5 class="mb-3"><i class="bi bi-calendar-x text-secondary"></i> Abonnements expirés</h5>
        <div class="table-responsive"><table class="table table-hover"><thead><tr><th>ID</th><th>Référence</th><th>Technicien</th><th>Date d'expiration</th><th>Statut</th><th>Justificatif</th></tr></thead><tbody>${expiresHtml}</tbody></table></div>
    </div>
    
    <!-- Abonnements annulés -->
    <div class="card p-3 mb-4">
        <h5 class="mb-3"><i class="bi bi-ban text-danger"></i> Abonnements annulés</h5>
        <div class="table-responsive"><table class="table table-hover"><thead><tr><th>ID</th><th>Référence</th><th>Technicien</th><th>Date début</th><th>Durée</th><th>Statut</th><th>Justificatif</th></tr></thead><tbody>${annulesHtml}</tbody></table></div>
    </div>
    
    <!-- Abonnements refusés -->
    <div class="card p-3 mb-4">
        <h5 class="mb-3"><i class="bi bi-x-circle text-danger"></i> Abonnements refusés</h5>
        <div class="table-responsive"><table class="table table-hover"><thead><tr><th>ID</th><th>Référence</th><th>Technicien</th><th>Date début</th><th>Durée</th><th>Statut</th><th>Justificatif</th><tr></thead><tbody>${refusesHtml}</tbody></table></div>
    </div>
    
    <!-- Historique complet -->
    <div class="card p-3">
        <h5 class="mb-3"><i class="bi bi-clock-history"></i> Historique complet des abonnements</h5>
        <div class="table-responsive"><table class="table table-hover"><thead><tr><th>ID</th><th>Référence</th><th>Technicien</th><th>Montant</th><th>Date début</th><th>Durée</th><th>Statut</th><th>Justificatif</th></tr></thead><tbody>${tousHtml}</tbody></table></div>
    </div>`;
    
    $('#mainContent').html(html);
    
    // Recherche filtrée
    $('#searchAbonnementsInput').on('keyup', function() {
        let value = $(this).val().toLowerCase();
        $('.table tbody tr').filter(function() {
            if ($(this).find('td[colspan]').length > 0) return; // Skip empty message rows
            $(this).toggle($(this).text().toLowerCase().indexOf(value) > -1);
        });
    });
    
    // Événements pour les abonnements
    $('.valider-abonnement').click(function() {
        let id = $(this).data('id');
        confirmAction('Valider cet abonnement ? Il sera immédiatement activé.', function() {
            $.post('admin.php', {action: 'valider_abonnement', abonnement_id: id}, function(res) {
                showMessage(res.message, res.success ? 'success' : 'error');
                if(res.success) setTimeout(() => location.reload(), 2000);
            }, 'json');
        });
    });
    
    $('.refuser-abonnement').click(function() {
        let id = $(this).data('id');
        $('#refusAbonnementId').val(id);
        $('#refusMotif').val('');
        $('#refusAbonnementModal').modal('show');
    });
    
    $('.annuler-abonnement').click(function() {
        let id = $(this).data('id');
        let ref = $(this).data('ref');
        confirmAction(`Annuler l'abonnement ${ref} ? Cette action est irréversible.`, function() {
            $.post('admin.php', {action: 'annuler_abonnement', abonnement_id: id}, function(res) {
                showMessage(res.message, res.success ? 'success' : 'error');
                if(res.success) setTimeout(() => location.reload(), 2000);
            }, 'json');
        });
    });
    
    $('.view-pdf').click(function(e) {
        e.preventDefault();
        let pdfPath = $(this).data('pdf');
        if(pdfPath) {
            $('#pdfFrame').attr('src', pdfPath);
            $('#pdfModal').modal('show');
        } else {
            showMessage('Aucun justificatif disponible', 'warning');
        }
    });
    
    $('#submitRefusAbonnementBtn').click(function() {
        let id = $('#refusAbonnementId').val();
        let motif = $('#refusMotif').val();
        $.post('admin.php', {action: 'refuser_abonnement', abonnement_id: id, motif: motif}, function(res) {
            showMessage(res.message, res.success ? 'success' : 'error');
            if(res.success) {
                $('#refusAbonnementModal').modal('hide');
                setTimeout(() => location.reload(), 2000);
            }
        }, 'json');
    });
}

// ==================== UTILISATEURS ====================
function loadUsers() {
    let html = `<div class="row mb-4">
        <div class="col-12"><h2 class="section-title-admin"><i class="bi bi-people me-2"></i>Gestion des utilisateurs</h2></div>
    </div>
    <div class="card p-3">
        <div class="row mb-3">
            <div class="col-md-5">
                <div class="input-group">
                    <input type="text" class="form-control" id="searchUsersInput" placeholder="Nom, prénom, référence, code postal, adresse...">
                    <button class="btn btn-dark-custom" id="searchUsersBtn"><i class="bi bi-search"></i> Rechercher</button>
                </div>
            </div>
            <div class="col-md-3">
                <select class="form-select" id="filterType">
                    <option value="">Tous les types</option>
                    <option value="1">Clients</option>
                    <option value="2">Techniciens</option>
                    <option value="3">Administrateurs</option>
                </select>
            </div>
            <div class="col-md-3">
                <select class="form-select" id="filterEtat">
                    <option value="">Tous les états</option>
                    <option value="1">Actifs</option>
                    <option value="2">Bannis</option>
                    <option value="0">Archivés</option>
                </select>
            </div>
            <div class="col-md-1">
                <button class="btn btn-success w-100" id="createAdminBtn"><i class="bi bi-person-plus"></i></button>
            </div>
        </div>
        <div id="usersListContainer"><div class="text-center">Chargement...</div></div>
    </div>`;
    $('#mainContent').html(html);
    
    $('#searchUsersBtn, #filterType, #filterEtat').on('change keyup', function() {
        searchUsers();
    });
    $('#searchUsersInput').on('keypress', function(e) {
        if(e.which === 13) searchUsers();
    });
    $('#createAdminBtn').click(() => $('#createAdminModal').modal('show'));
    
    searchUsers();
}

function searchUsers() {
    let search = $('#searchUsersInput').val();
    let typeFilter = $('#filterType').val();
    let etatFilter = $('#filterEtat').val();
    
    $.post('admin.php', {action: 'search_users', search: search, type_filter: typeFilter, etat_filter: etatFilter}, function(res) {
        if(res.success) {
            currentUsers = res.users;
            renderUsersList(res.users);
        } else {
            showMessage(res.message, 'error');
        }
    }, 'json');
}

function renderUsersList(users) {
    if(!users || users.length === 0) {
        $('#usersListContainer').html('<div class="alert alert-info">Aucun utilisateur trouvé</div>');
        return;
    }
    
    const typeLabels = {1: 'Client', 2: 'Technicien', 3: 'Administrateur'};
    const etatLabels = {1: 'Actif', 2: 'Banni', 0: 'Archivé'};
    const etatClasses = {1: 'bg-success', 2: 'bg-danger', 0: 'bg-warning'};
    
    let html = `<div class="table-responsive"><table class="table table-hover"><thead>
        <tr><th>ID</th><th>Référence</th><th>Nom complet</th><th>Email</th><th>Type</th><th>État</th><th>Actions</th></tr>
    </thead><tbody>`;
    
    users.forEach(u => {
        html += `<tr>
            <td>${u.id_utilisateur}</td>
            <td>${escapeHtml(u.reference_utilisateur)}</td>
            <td>${escapeHtml(u.prenom_utilisateur + ' ' + u.nom_utilisateur)}</td>
            <td>${escapeHtml(u.email_utilisateur)}</td>
            <td><span class="badge bg-secondary">${typeLabels[u.type_utilisateur] || '?'}</span></td>
            <td><span class="badge ${etatClasses[u.etat_utilisateur] || 'bg-secondary'}">${etatLabels[u.etat_utilisateur] || '?'}</span></td>
            <td class="table-actions">
                <button class="btn btn-sm btn-outline-primary edit-user me-1" data-id="${u.id_utilisateur}"><i class="bi bi-pencil"></i></button>`;
        
        if(u.etat_utilisateur == 1) {
            html += `<button class="btn btn-sm btn-outline-danger ban-user me-1" data-id="${u.id_utilisateur}"><i class="bi bi-ban"></i> Bannir</button>`;
        } else if(u.etat_utilisateur == 2) {
            html += `<button class="btn btn-sm btn-outline-success restore-user me-1" data-id="${u.id_utilisateur}"><i class="bi bi-arrow-repeat"></i> Réactiver</button>`;
        } else if(u.etat_utilisateur == 0) {
            html += `<button class="btn btn-sm btn-outline-success restore-user me-1" data-id="${u.id_utilisateur}"><i class="bi bi-arrow-repeat"></i> Restaurer</button>
                     <button class="btn btn-sm btn-outline-danger delete-user-permanent me-1" data-id="${u.id_utilisateur}" data-nom="${escapeHtml(u.prenom_utilisateur + ' ' + u.nom_utilisateur)}"><i class="bi bi-trash"></i> Supprimer</button>`;
        }
        
        if(u.type_utilisateur == 1 && u.etat_utilisateur == 1) {
            html += `<button class="btn btn-sm btn-outline-success validate-technician me-1" data-id="${u.id_utilisateur}" data-nom="${escapeHtml(u.prenom_utilisateur + ' ' + u.nom_utilisateur)}" data-ref="${escapeHtml(u.reference_utilisateur)}"><i class="bi bi-person-up"></i> Promouvoir</button>`;
        }
        
        html += `</td></tr>`;
    });
    html += `</tbody></table></div>`;
    $('#usersListContainer').html(html);
    
    $('.edit-user').click(function() {
        let userId = $(this).data('id');
        let user = currentUsers.find(u => u.id_utilisateur == userId);
        if(user) {
            $('#editUserId').val(user.id_utilisateur);
            $('#editNom').val(user.nom_utilisateur);
            $('#editPrenom').val(user.prenom_utilisateur);
            $('#editEmail').val(user.email_utilisateur);
            $('#editMobile').val(user.mobile_utilisateur || '');
            $('#editCodePostal').val(user.code_postal_utilisateur || '');
            $('#editType').val(user.type_utilisateur);
            $('#editSpecialite').val(user.sepecialite_technicien_utilisateur || '');
            $('#editAdresseAtelier').val(user.adresse_technicien_utilisateur || '');
            $('#editServices').val(user.services_technicien_utilisateur || '');
            $('#editNrc').val(user.nrc_technicien_utilisateur || '');
            $('#editNa').val(user.na_technicien_utilisateur || '');
            $('#editNif').val(user.nif_technicien_utilisateur || '');
            $('#editRib').val(user.rib_technicien_utilisateur || '');
            $('#editCcp').val(user.ccp_technicien_utilisateur || '');
            
            if(user.type_utilisateur == 2) {
                $('#technicianFields').show();
            } else {
                $('#technicianFields').hide();
            }
            $('#editUserModal').modal('show');
        }
    });
    
    $('.ban-user').click(function() {
        let id = $(this).data('id');
        confirmAction('Êtes-vous sûr de vouloir bannir cet utilisateur ?', function() {
            $.post('admin.php', {action: 'toggle_user', id: id, toggle_action: 'ban'}, function(res) {
                showMessage(res.message, res.success ? 'success' : 'error');
                if(res.success) searchUsers();
            }, 'json');
        });
    });
    
    $('.restore-user').click(function() {
        let id = $(this).data('id');
        confirmAction('Restaurer cet utilisateur ?', function() {
            $.post('admin.php', {action: 'toggle_user', id: id, toggle_action: 'restore'}, function(res) {
                showMessage(res.message, res.success ? 'success' : 'error');
                if(res.success) searchUsers();
            }, 'json');
        });
    });
    
    $('.delete-user-permanent').click(function() {
        let id = $(this).data('id');
        let nom = $(this).data('nom');
        confirmAction(`Supprimer définitivement ${nom} ? Cette action est irréversible.`, function() {
            $.post('admin.php', {action: 'delete_user_permanent', id: id}, function(res) {
                showMessage(res.message, res.success ? 'success' : 'error');
                if(res.success) searchUsers();
            }, 'json');
        });
    });
    
    $('.validate-technician').click(function() {
        let userId = $(this).data('id');
        let userName = $(this).data('nom');
        let userRef = $(this).data('ref');
        $('#validateUserId').val(userId);
        $('#clientInfo').removeClass('d-none');
        $('#clientName').text(userName);
        $('#clientEmail').text('');
        $('#techSpecialite').val('');
        $('#techAdresse').val('');
        $('#techServices').val('');
        $('#techNrc').val('');
        $('#techNa').val('');
        $('#techNif').val('');
        $('#techRib').val('');
        $('#techCcp').val('');
        $('#validateTechnicienModal').modal('show');
        
        $.post('admin.php', {action: 'get_user_details', user_id: userId}, function(res) {
            if(res.success && res.user) {
                $('#clientEmail').text(res.user.email_utilisateur || '-');
            }
        }, 'json').fail(() => $('#clientEmail').text('Non disponible'));
    });
    
    $('#submitEditUserBtn').click(() => {
        $.post('admin.php', $('#editUserForm').serialize() + '&action=update_user', function(res) {
            showMessage(res.message, res.success ? 'success' : 'error');
            if(res.success) {
                $('#editUserModal').modal('hide');
                searchUsers();
            }
        }, 'json');
    });
}

// ==================== PROFIL ADMIN ====================
function loadProfile() {
    $.post('admin.php', {action: 'get_admin_profile'}, function(res) {
        if(res.success && res.admin) {
            let html = `<div class="row mb-4">
                <div class="col-12"><h2 class="section-title-admin"><i class="bi bi-person-gear me-2"></i>Mon profil</h2></div>
            </div>
            <div class="card p-4">
                <form id="profileForm">
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Nom *</label>
                            <input type="text" class="form-control" name="nom" value="${escapeHtml(res.admin.nom_utilisateur)}" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Prénom *</label>
                            <input type="text" class="form-control" name="prenom" value="${escapeHtml(res.admin.prenom_utilisateur)}" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Email *</label>
                            <input type="email" class="form-control" name="email" value="${escapeHtml(res.admin.email_utilisateur)}" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Mobile</label>
                            <input type="text" class="form-control" name="mobile" value="${escapeHtml(res.admin.mobile_utilisateur)}">
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Code postal</label>
                            <input type="text" class="form-control" name="code_postal" value="${escapeHtml(res.admin.code_postal_utilisateur)}">
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Nouveau mot de passe (laisser vide pour ne pas changer)</label>
                            <input type="password" class="form-control" name="new_password">
                        </div>
                    </div>
                    <button type="submit" class="btn btn-dark-custom"><i class="bi bi-save"></i> Mettre à jour</button>
                </form>
            </div>`;
            $('#mainContent').html(html);
            
            $('#profileForm').submit(function(e) {
                e.preventDefault();
                $.post('admin.php', $(this).serialize() + '&action=update_profile', function(res) {
                    showMessage(res.message, res.success ? 'success' : 'error');
                    if(res.success) setTimeout(() => loadProfile(), 1000);
                }, 'json');
            });
        } else {
            showMessage('Erreur lors du chargement du profil', 'error');
        }
    }, 'json');
}

// ==================== INITIALISATION ====================
$(document).ready(function() {
    let initialSection = 'dashboard';
    if(window.location.hash) {
        let hash = window.location.hash.substring(1);
        if(['dashboard', 'specialites', 'abonnements', 'users', 'profile'].includes(hash)) {
            initialSection = hash;
        }
    }
    
    $('.nav-link').removeClass('active');
    $(`.nav-link[data-section="${initialSection}"]`).addClass('active');
    switch(initialSection) {
        case 'dashboard': loadDashboard(); break;
        case 'specialites': loadSpecialites(); break;
        case 'abonnements': loadAbonnements(); break;
        case 'users': loadUsers(); break;
        case 'profile': loadProfile(); break;
    }
    
    $('.nav-link').click(function(e) {
        e.preventDefault();
        $('.nav-link').removeClass('active');
        $(this).addClass('active');
        const section = $(this).data('section');
        window.location.hash = section;
        switch(section) {
            case 'dashboard': loadDashboard(); break;
            case 'specialites': loadSpecialites(); break;
            case 'abonnements': loadAbonnements(); break;
            case 'users': loadUsers(); break;
            case 'profile': loadProfile(); break;
        }
    });
    
    $('#submitCreateAdminBtn').click(() => {
        let password = $('#adminPassword').val();
        if(password.length < 6) {
            showMessage('Le mot de passe doit contenir au moins 6 caractères', 'error');
            return;
        }
        $.post('admin.php', $('#createAdminForm').serialize() + '&action=create_admin', function(res) {
            showMessage(res.message, res.success ? 'success' : 'error');
            if(res.success) {
                $('#createAdminModal').modal('hide');
                $('#createAdminForm')[0].reset();
                if($('.nav-link.active').data('section') === 'users') searchUsers();
            }
        }, 'json');
    });
    
    $('#submitValidateTechnicienBtn').click(() => {
        let userId = $('#validateUserId').val();
        if(!userId) { showMessage('Veuillez d\'abord rechercher un client', 'error'); return; }
        let specialite = $('#techSpecialite').val();
        if(!specialite) { showMessage('La spécialité est obligatoire', 'error'); return; }
        let adresse = $('#techAdresse').val().trim();
        if(!adresse) { showMessage('L\'adresse de l\'atelier est obligatoire', 'error'); return; }
        
        $.post('admin.php', $('#validateTechnicienForm').serialize() + '&action=validate_technicien', function(res) {
            showMessage(res.message, res.success ? 'success' : 'error');
            if(res.success) {
                $('#validateTechnicienModal').modal('hide');
                $('#validateTechnicienForm')[0].reset();
                $('#clientInfo').addClass('d-none');
                if($('.nav-link.active').data('section') === 'users') searchUsers();
            }
        }, 'json');
    });
    
    $('#searchClientBtn').click(() => {
        let ref = $('#searchClientRef').val().trim();
        if(!ref) { showMessage('Veuillez saisir une référence ou un email', 'error'); return; }
        $.post('admin.php', {action: 'get_user_by_ref', reference: ref}, function(res) {
            if(res.success && res.user) {
                $('#validateUserId').val(res.user.id_utilisateur);
                $('#clientInfo').removeClass('d-none');
                $('#clientName').text(res.user.prenom_utilisateur + ' ' + res.user.nom_utilisateur);
                $('#clientEmail').text(res.user.email_utilisateur);
                if(res.user.type_utilisateur != 1) {
                    showMessage('Cet utilisateur n\'est pas un client', 'warning');
                } else {
                    showMessage('✔ Client trouvé : ' + res.user.prenom_utilisateur + ' ' + res.user.nom_utilisateur, 'success');
                }
            } else {
                showMessage(res.message || 'Client non trouvé avec ces critères', 'error');
                $('#clientInfo').addClass('d-none');
            }
        }, 'json');
    });
});
</script>
</body>
</html>