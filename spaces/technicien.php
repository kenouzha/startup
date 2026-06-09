<?php
// technicien.php - Espace Technicien
session_start();
ob_start();

require_once 'core.php';

$type_account = core::getAccountTypeByName('technicien');
core::checkAccessAuthorization($type_account);
$technicien = core::getSessionValue(core::getSessionAccount($type_account));
$technicienId = (isset($technicien)) ? $technicien->id_utilisateur : core::redirectAccessPage(core::$LEVELS['level01'], 0);

$pdo = core::generatePDO();

// Création du dossier d'upload si inexistant
$uploadDir = 'uploads/abonnements/';
if (!is_dir($uploadDir)) {
    mkdir($uploadDir, 0777, true);
}

// Fonction pour vérifier si le technicien peut effectuer des actions (abonnement actif non expiré)
function isAbonnementActif($technicienId) {
    $abonnementActuel = core::fetchOne("
        SELECT date_debut_abonnement, duree_abonnement, etat_abonnement
        FROM abonnement 
        WHERE technicien_abonnement = :id AND etat_abonnement = 1
        ORDER BY date_debut_abonnement DESC 
        LIMIT 1
    ", [':id' => $technicienId]);
    
    if (!$abonnementActuel) return false;
    
    $dateFin = strtotime($abonnementActuel->date_debut_abonnement . ' + ' . $abonnementActuel->duree_abonnement . ' months');
    return ($dateFin >= time());
}

// Vérifier s'il existe une demande en attente
function hasDemandeEnAttente($technicienId) {
    $count = core::fetchValue("
        SELECT COUNT(*) FROM abonnement 
        WHERE technicien_abonnement = :id AND etat_abonnement = 0
    ", [':id' => $technicienId]);
    return ($count > 0);
}

$abonnementActif = isAbonnementActif($technicienId);
$demandeEnAttente = hasDemandeEnAttente($technicienId);

// Traitement AJAX
$action = $_GET['action'] ?? $_POST['action'] ?? '';

if ($action && ($_SERVER['REQUEST_METHOD'] === 'POST' || ($action === 'create_abonnement' && $_SERVER['REQUEST_METHOD'] === 'POST'))) {
    header('Content-Type: application/json');
    $response = ['success' => false, 'message' => ''];
    
    try {
        switch ($action) {
            // ==================== GESTION COMMANDES ====================
            case 'update_commande_status':
                if (!$abonnementActif) {
                    throw new Exception('Votre abonnement a expiré. Veuillez renouveler pour continuer.');
                }
                $commandeId = (int)($_POST['commande_id'] ?? 0);
                $dateField = $_POST['date_field'] ?? '';
                $dateValue = date('Y-m-d H:i:s');
                
                if ($dateField === 'acception') {
                    core::update('commande', ['date_acception_commande' => $dateValue], 'id_commande = :id', [':id' => $commandeId]);
                    $response['message'] = 'Commande acceptée';
                } elseif ($dateField === 'debut') {
                    core::update('commande', ['date_debut_intervention_commande' => $dateValue], 'id_commande = :id', [':id' => $commandeId]);
                    $response['message'] = 'Intervention démarrée';
                } elseif ($dateField === 'fin') {
                    core::update('commande', ['date_fin_intervention_commande' => $dateValue], 'id_commande = :id', [':id' => $commandeId]);
                    $response['message'] = 'Intervention terminée';
                } else {
                    throw new Exception('Action inconnue');
                }
                $response['success'] = true;
                break;
            
            // ==================== GESTION ENGINS ====================
            case 'update_diagnostic':
                if (!$abonnementActif) {
                    throw new Exception('Votre abonnement a expiré. Veuillez renouveler pour continuer.');
                }
                $enginId = (int)($_POST['engin_id'] ?? 0);
                $diagnostic = trim($_POST['diagnostic'] ?? '');
                core::update('engin', ['diagnostiqueTechnicienEngin' => $diagnostic], 'id_engin = :id', [':id' => $enginId]);
                $response['success'] = true;
                $response['message'] = 'Diagnostic enregistré';
                break;
                
            case 'update_rapport':
                if (!$abonnementActif) {
                    throw new Exception('Votre abonnement a expiré. Veuillez renouveler pour continuer.');
                }
                $enginId = (int)($_POST['engin_id'] ?? 0);
                $rapport = trim($_POST['rapport'] ?? '');
                $statut = (int)($_POST['statut'] ?? 1);
                $etat = (int)($_POST['etat'] ?? 3);
                core::update('engin', [
                    'rapport_intervention_engin' => $rapport,
                    'statut_engin' => $statut,
                    'etat_engin' => $etat
                ], 'id_engin = :id', [':id' => $enginId]);
                $response['success'] = true;
                $response['message'] = 'Rapport enregistré';
                break;
            
            // ==================== GESTION ABONNEMENT ====================
            case 'create_abonnement':
                if ($demandeEnAttente) {
                    throw new Exception('Vous avez déjà une demande d\'abonnement en attente de validation.');
                }
                
                $duree = (int)($_POST['duree'] ?? 0);
                $dateDebut = $_POST['date_debut'] ?? date('Y-m-d');
                
                if (!preg_match('/^\d{4}-\d{2}-\d{2}$/', $dateDebut)) {
                    throw new Exception('Format de date invalide');
                }
                
                // Déterminer le prix selon la durée
                $prix = match($duree) {
                    1 => 20000,
                    3 => 55000,
                    6 => 90000,
                    12 => 150000,
                    24 => 250000,
                    default => throw new Exception('Durée invalide')
                };
                
                // Vérifier le chevauchement avec le dernier abonnement actif/validé
                $dernierAbonnement = core::fetchOne("
                    SELECT date_debut_abonnement, duree_abonnement 
                    FROM abonnement 
                    WHERE technicien_abonnement = :id AND etat_abonnement IN (1, 0)
                    ORDER BY date_debut_abonnement DESC 
                    LIMIT 1
                ", [':id' => $technicienId]);
                
                if ($dernierAbonnement) {
                    $dateFinDernier = strtotime($dernierAbonnement->date_debut_abonnement . ' + ' . $dernierAbonnement->duree_abonnement . ' months');
                    $dateDebutTimestamp = strtotime($dateDebut);
                    
                    if ($dateDebutTimestamp <= $dateFinDernier) {
                        $dateFinFormatee = date('d/m/Y', $dateFinDernier);
                        throw new Exception("La date de début doit être postérieure à la fin du dernier abonnement ($dateFinFormatee)");
                    }
                }
                
                if (!isset($_FILES['justificatif']) || $_FILES['justificatif']['error'] !== UPLOAD_ERR_OK) {
                    throw new Exception('Le justificatif de paiement (PDF) est requis');
                }
                
                $nomFichier = core::upload_file($_FILES['justificatif']);
                if (empty($nomFichier)) {
                    throw new Exception('Erreur lors de l\'upload du justificatif');
                }
                
                $cheminFichier = 'uploads/' . $nomFichier;
                $sourcePath = 'uploads/' . $nomFichier;
                $destPath = $uploadDir . $nomFichier;
                if (file_exists($sourcePath)) {
                    rename($sourcePath, $destPath);
                    $cheminFichier = 'uploads/abonnements/' . $nomFichier;
                }
                
                $ref = 'ABO-' . date('Ymd') . '-' . str_pad(rand(1, 9999), 4, '0', STR_PAD_LEFT);
                
                core::insert('abonnement', [
                    'technicien_abonnement' => $technicienId,
                    'reference_abonnement' => $ref,
                    'montant_abonnement' => $prix,
                    'date_debut_abonnement' => $dateDebut,
                    'duree_abonnement' => $duree,
                    'talent_ccp_abonnement' => $cheminFichier,
                    'mode_paiement_abonnement' => 4,
                    'etat_abonnement' => 0
                ]);
                
                $response['success'] = true;
                $response['message'] = 'Demande d\'abonnement soumise avec succès ! Référence : ' . $ref . '. En attente de validation par l\'administrateur.';
                break;
            
            // ==================== PROFIL TECHNICIEN ====================
            case 'update_profile':
                $nom = trim($_POST['nom'] ?? '');
                $prenom = trim($_POST['prenom'] ?? '');
                $email = trim($_POST['email'] ?? '');
                $mobile = trim($_POST['mobile'] ?? '');
                $codePostal = trim($_POST['code_postal'] ?? '');
                $adresseAtelier = trim($_POST['adresse_atelier'] ?? '');
                $services = trim($_POST['services'] ?? '');
                $nrc = trim($_POST['nrc'] ?? '');
                $na = trim($_POST['na'] ?? '');
                $nif = trim($_POST['nif'] ?? '');
                $rib = trim($_POST['rib'] ?? '');
                $ccp = trim($_POST['ccp'] ?? '');
                $newPassword = trim($_POST['new_password'] ?? '');
                
                if (empty($nom) || empty($prenom) || empty($email)) {
                    throw new Exception('Nom, prénom et email sont requis');
                }
                
                $updateData = [
                    'nom_utilisateur' => $nom,
                    'prenom_utilisateur' => $prenom,
                    'email_utilisateur' => $email,
                    'mobile_utilisateur' => $mobile,
                    'code_postal_utilisateur' => $codePostal,
                    'adresse_technicien_utilisateur' => $adresseAtelier,
                    'services_technicien_utilisateur' => $services,
                    'nrc_technicien_utilisateur' => $nrc,
                    'na_technicien_utilisateur' => $na,
                    'nif_technicien_utilisateur' => $nif,
                    'rib_technicien_utilisateur' => $rib,
                    'ccp_technicien_utilisateur' => $ccp
                ];
                
                if (!empty($newPassword)) {
                    $updateData['password_utilisateur'] = password_hash($newPassword, PASSWORD_DEFAULT);
                }
                
                core::update('utilisateur', $updateData, 'id_utilisateur = :id', [':id' => $technicienId]);
                
                $updatedTechnicien = core::fetchOne("SELECT * FROM utilisateur WHERE id_utilisateur = :id", [':id' => $technicienId]);
                core::setSessionValue(core::getSessionAccount($type_account), $updatedTechnicien);
                
                $response['success'] = true;
                $response['message'] = 'Profil mis à jour avec succès';
                break;
                
            case 'get_technicien_profile':
                $technicienProfile = core::fetchOne("SELECT * FROM utilisateur WHERE id_utilisateur = :id", [':id' => $technicienId]);
                if ($technicienProfile) {
                    $response['success'] = true;
                    $response['technicien'] = $technicienProfile;
                } else {
                    $response['success'] = false;
                    $response['message'] = 'Profil non trouvé';
                }
                break;
                
            case 'get_engin_details':
                $enginId = (int)($_POST['engin_id'] ?? 0);
                $engin = core::fetchOne("SELECT * FROM engin WHERE id_engin = :id", [':id' => $enginId]);
                $response['success'] = true;
                $response['engin'] = $engin;
                break;
        }
    } catch (Exception $e) {
        $response['message'] = $e->getMessage();
    }
    
    echo json_encode($response);
    exit;
}

// Récupération des données
$technicienData = core::fetchOne("SELECT * FROM utilisateur WHERE id_utilisateur = :id", [':id' => $technicienId]);

$commandes = core::fetchAll("
    SELECT c.*, 
           u.nom_utilisateur, u.prenom_utilisateur, u.mobile_utilisateur,
           e.id_engin, e.marque_engin, e.modele_engin, e.serie_engin, e.numero_serie_engin,
           e.statut_engin, e.etat_engin, e.diagnostiqueTechnicienEngin, e.rapport_intervention_engin,
           e.observation_client_engin, e.date_recuperation_engin
    FROM commande c
    JOIN utilisateur u ON c.client_commande = u.id_utilisateur
    LEFT JOIN engin e ON c.id_commande = e.commande_engin
    WHERE c.technicien_commande = :id
    ORDER BY c.date_saisie_commande DESC
", [':id' => $technicienId]);

$recommandations = core::fetchAll("
    SELECT r.*, u.nom_utilisateur, u.prenom_utilisateur
    FROM recommandation r
    JOIN utilisateur u ON r.client_recommandation = u.id_utilisateur
    WHERE r.technicien_recommandation = :id
    ORDER BY r.date_saisie_recommandation DESC
", [':id' => $technicienId]);

$abonnementActuel = core::fetchOne("
    SELECT * FROM abonnement 
    WHERE technicien_abonnement = :id 
    ORDER BY 
        CASE etat_abonnement 
            WHEN 1 THEN 1 
            WHEN 0 THEN 2 
            ELSE 3 
        END, 
        date_debut_abonnement DESC 
    LIMIT 1
", [':id' => $technicienId]);

$abonnements = core::fetchAll("
    SELECT * FROM abonnement 
    WHERE technicien_abonnement = :id 
    ORDER BY date_debut_abonnement DESC
", [':id' => $technicienId]);

// Vérifier l'expiration imminente
$expirationImminente = false;
$joursRestants = 0;
$dateExpiration = null;

if ($abonnementActuel && $abonnementActuel->etat_abonnement == 1) {
    $dateFin = strtotime($abonnementActuel->date_debut_abonnement . ' + ' . $abonnementActuel->duree_abonnement . ' months');
    $aujourdhui = time();
    $joursRestants = ceil(($dateFin - $aujourdhui) / (60 * 60 * 24));
    $dateExpiration = date('d/m/Y', $dateFin);
    $expirationImminente = ($joursRestants <= 7 && $joursRestants > 0);
}

$specialites = core::fetchAll("SELECT * FROM specialite WHERE etat_specialite = 1");

// Récupérer les engins par commande pour affichage groupé
$enginsParCommande = [];
foreach ($commandes as $cmd) {
    if (!isset($enginsParCommande[$cmd['id_commande']])) {
        $enginsParCommande[$cmd['id_commande']] = [];
    }
    if ($cmd['id_engin']) {
        $enginsParCommande[$cmd['id_commande']][] = $cmd;
    }
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=yes">
    <title>Technicien - SyanaTech Services</title>
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <!-- AOS Animation CSS -->
    <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">
    <style>
        body {
            font-family: 'Outfit', sans-serif;
            background-color: #f4f6f9;
            color: #1e293b;
        }
        .navbar {
            background: linear-gradient(135deg, #4f46e5 0%, #3730a3 100%);
            box-shadow: 0 4px 15px rgba(0,0,0,0.1);
        }
        .card {
            border: none;
            border-radius: 16px;
            box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.05), 0 2px 4px -1px rgba(0, 0, 0, 0.03);
            margin-bottom: 20px;
            transition: all 0.3s ease;
            background: #ffffff;
        }
        .card:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 15px -3px rgba(0, 0, 0, 0.1);
        }
        .btn-blue {
            background: linear-gradient(135deg, #4f46e5 0%, #3730a3 100%);
            color: white;
            border: none;
            border-radius: 50px;
            transition: all 0.3s ease;
            box-shadow: 0 4px 15px rgba(79, 70, 229, 0.3);
        }
        .btn-blue:hover {
            background: linear-gradient(135deg, #3730a3 0%, #312e81 100%);
            color: white;
            transform: translateY(-2px);
            box-shadow: 0 8px 20px rgba(79, 70, 229, 0.4);
        }
        .btn-outline-blue {
            border: 2px solid #4f46e5;
            color: #4f46e5;
            border-radius: 50px;
            background: transparent;
            transition: all 0.3s ease;
        }
        .btn-outline-blue:hover {
            background: #4f46e5;
            color: white;
            transform: translateY(-2px);
        }
        .btn-green {
            background: linear-gradient(135deg, #10b981 0%, #059669 100%);
            color: white;
            border: none;
            border-radius: 50px;
            transition: all 0.3s ease;
            box-shadow: 0 4px 15px rgba(16, 185, 129, 0.3);
        }
        .btn-green:hover {
            background: linear-gradient(135deg, #059669 0%, #047857 100%);
            color: white;
            transform: translateY(-2px);
            box-shadow: 0 8px 20px rgba(16, 185, 129, 0.4);
        }
        .btn-outline-success {
            border: 2px solid #10b981;
            color: #10b981;
            border-radius: 50px;
            background: transparent;
            transition: all 0.3s ease;
        }
        .btn-outline-success:hover {
            background: #10b981;
            color: white;
            transform: translateY(-2px);
        }
        .btn-outline-primary {
            border: 2px solid #3b82f6;
            color: #3b82f6;
            border-radius: 50px;
            background: transparent;
            transition: all 0.3s ease;
        }
        .btn-outline-primary:hover {
            background: #3b82f6;
            color: white;
            transform: translateY(-2px);
        }
        .modal-header {
            background: linear-gradient(135deg, #4f46e5 0%, #3730a3 100%);
            color: white;
            border-radius: 15px 15px 0 0;
        }
        .btn-close-white {
            filter: brightness(0) invert(1);
        }
        .engin-card {
            background: #f8fafc;
            border: 1px solid #e2e8f0;
            border-radius: 12px;
            padding: 15px;
            margin-bottom: 15px;
            transition: all 0.2s ease;
        }
        .engin-card:hover {
            border-color: #cbd5e1;
            box-shadow: 0 2px 4px rgba(0,0,0,0.02);
        }
        .abonnement-card {
            background: linear-gradient(135deg, #4f46e5 0%, #06b6d4 100%);
            color: white;
            border-radius: 20px;
            padding: 24px;
            box-shadow: 0 10px 25px rgba(79, 70, 229, 0.2);
            position: relative;
            overflow: hidden;
        }
        .abonnement-card::before {
            content: '';
            position: absolute;
            top: -50%;
            right: -20%;
            width: 300px;
            height: 300px;
            background: radial-gradient(circle, rgba(255,255,255,0.2) 0%, transparent 70%);
            border-radius: 50%;
        }
        .alert-expiration {
            background: #fffbeb;
            border-left: 4px solid #f59e0b;
            color: #b45309;
        }
        .badge-expiration {
            background: #f59e0b;
            color: #fff;
            animation: pulse 2s infinite;
        }
        @keyframes pulse {
            0% { transform: scale(1); box-shadow: 0 0 0 0 rgba(245, 158, 11, 0.7); }
            50% { transform: scale(1.05); box-shadow: 0 0 0 10px rgba(245, 158, 11, 0); }
            100% { transform: scale(1); box-shadow: 0 0 0 0 rgba(245, 158, 11, 0); }
        }
        .nav-tabs {
            border-bottom: 2px solid #e2e8f0;
        }
        .nav-tabs .nav-link {
            border: none;
            color: #64748b;
            font-weight: 500;
            padding: 1rem 1.5rem;
            border-bottom: 2px solid transparent;
            margin-bottom: -2px;
            transition: all 0.3s ease;
        }
        .nav-tabs .nav-link:hover {
            color: #4f46e5;
            border-color: transparent;
        }
        .nav-tabs .nav-link.active {
            color: #4f46e5;
            background: transparent;
            border-bottom: 2px solid #4f46e5;
        }
        .section-title {
            font-size: 1.8rem;
            font-weight: 700;
            color: #1e293b;
            margin-bottom: 1.5rem;
            position: relative;
            display: inline-block;
            padding-bottom: 0.5rem;
        }
        .section-title::after {
            content: '';
            position: absolute;
            bottom: 0;
            left: 0;
            width: 50px;
            height: 4px;
            background: linear-gradient(135deg, #4f46e5 0%, #06b6d4 100%);
            border-radius: 2px;
        }
        footer {
            text-align: center;
            padding: 20px;
            color: #64748b;
            margin-top: 40px;
        }
        /* Decor background */
        .bg-decorative {
            position: relative;
        }
        .bg-decorative::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background-image: radial-gradient(#cbd5e1 1px, transparent 1px);
            background-size: 30px 30px;
            opacity: 0.3;
            pointer-events: none;
            z-index: -1;
        }
    </style>
</head>
<body class="bg-decorative">

<nav class="navbar navbar-expand-lg sticky-top">
    <div class="container">
        <a class="navbar-brand fw-bold text-white" href="#">
            <i class="bi bi-wrench me-2"></i>SyanaTech Services - Technicien
        </a>
        <div class="ms-auto d-flex gap-2 align-items-center">
            <?php if ($expirationImminente && $abonnementActuel && $abonnementActuel->etat_abonnement == 1): ?>
                <span class="badge badge-expiration p-2">
                    <i class="bi bi-exclamation-triangle"></i> Expire dans <?= $joursRestants ?> jour(s)
                </span>
            <?php endif; ?>
            <span class="badge bg-light text-dark p-2">
                <i class="bi bi-person-circle"></i> <?= core::escape($technicienData->prenom_utilisateur . ' ' . $technicienData->nom_utilisateur) ?>
            </span>
            <a href="<?= core::$LEVELS['level01'] . core::$LOCATIONS['deconnection'] ?>" class="btn btn-sm btn-danger">
                <i class="bi bi-box-arrow-right"></i> Déconnexion
            </a>
        </div>
    </div>
</nav>

<div class="container mt-4">
    <div id="messagesArea"><?= core::displayMessages() ?></div>
    
    <?php if (!$abonnementActif && $abonnementActuel && $abonnementActuel->etat_abonnement == 1): ?>
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            <i class="bi bi-exclamation-circle fs-4 me-2"></i>
            <strong>Votre abonnement a expiré !</strong> Vous ne pouvez plus accepter de nouvelles commandes ni modifier les rapports d'intervention.
            Veuillez souscrire un nouvel abonnement pour continuer à travailler.
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    <?php endif; ?>
    
    <?php if ($demandeEnAttente): ?>
        <div class="alert alert-warning alert-dismissible fade show" role="alert">
            <i class="bi bi-clock-history me-2"></i>
            <strong>Demande en attente de validation !</strong> Vous avez soumis une demande d'abonnement qui est en cours de traitement par l'administrateur.
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    <?php endif; ?>
    
    <ul class="nav nav-tabs mb-4" id="myTab" role="tablist">
        <li class="nav-item">
            <button class="nav-link active" data-bs-toggle="tab" data-bs-target="#commandes" type="button">
                <i class="bi bi-list-check"></i> Mes commandes
            </button>
        </li>
        <li class="nav-item">
            <button class="nav-link" data-bs-toggle="tab" data-bs-target="#recommandations" type="button">
                <i class="bi bi-star-fill"></i> Recommandations
                <?php if(count($recommandations) > 0): ?>
                    <span class="badge bg-danger ms-1"><?= count($recommandations) ?></span>
                <?php endif; ?>
            </button>
        </li>
        <li class="nav-item">
            <button class="nav-link" data-bs-toggle="tab" data-bs-target="#abonnement" type="button">
                <i class="bi bi-credit-card"></i> Mon abonnement
            </button>
        </li>
        <li class="nav-item">
            <button class="nav-link" data-bs-toggle="tab" data-bs-target="#monProfil" type="button">
                <i class="bi bi-person-gear"></i> Mon profil
            </button>
        </li>
    </ul>
    
    <div class="tab-content">
        <!-- ==================== ONGLET MES COMMANDES ==================== -->
        <div class="tab-pane fade show active" id="commandes" role="tabpanel">
            <?php if (empty($commandes) || (isset($commandes[0]['id_commande']) && !$commandes[0]['id_commande'])): ?>
                <div class="card p-4 text-center">
                    <i class="bi bi-inbox fs-1 text-muted"></i>
                    <p class="mt-2">Aucune commande reçue pour le moment</p>
                </div>
            <?php else: ?>
                <?php 
                $currentCommandeId = null;
                $commandeData = [];
                foreach ($commandes as $cmd) {
                    if (!isset($commandeData[$cmd['id_commande']])) {
                        $commandeData[$cmd['id_commande']] = [
                            'commande' => [
                                'id_commande' => $cmd['id_commande'],
                                'reference_commande' => $cmd['reference_commande'],
                                'service_commande' => $cmd['service_commande'],
                                'type_intervention_commande' => $cmd['type_intervention_commande'],
                                'date_saisie_commande' => $cmd['date_saisie_commande'],
                                'date_acception_commande' => $cmd['date_acception_commande'],
                                'date_debut_intervention_commande' => $cmd['date_debut_intervention_commande'],
                                'date_fin_intervention_commande' => $cmd['date_fin_intervention_commande'],
                                'prenom_utilisateur' => $cmd['prenom_utilisateur'],
                                'nom_utilisateur' => $cmd['nom_utilisateur'],
                                'mobile_utilisateur' => $cmd['mobile_utilisateur']
                            ],
                            'engins' => []
                        ];
                    }
                    if ($cmd['id_engin']) {
                        $commandeData[$cmd['id_commande']]['engins'][] = $cmd;
                    }
                }
                ?>
                <?php foreach ($commandeData as $cmdId => $data): ?>
                    <div class="card p-3">
                        <div class="d-flex justify-content-between align-items-center flex-wrap mb-3">
                            <div>
                                <h5 class="mb-1">
                                    <i class="bi bi-receipt"></i> 
                                    Commande #<?= core::escape($data['commande']['reference_commande'] ?? $cmdId) ?>
                                </h5>
                                <small class="text-muted">
                                    Client : <?= core::escape($data['commande']['prenom_utilisateur'] . ' ' . $data['commande']['nom_utilisateur']) ?> 
                                    | Tél : <?= core::escape($data['commande']['mobile_utilisateur']) ?>
                                </small>
                            </div>
                            <div>
                                <span class="badge bg-info me-1"><?= $data['commande']['type_intervention_commande'] == 1 ? 'À domicile' : 'En atelier' ?></span>
                                <?php if ($data['commande']['date_fin_intervention_commande']): ?>
                                    <span class="badge bg-success">Terminée</span>
                                <?php elseif ($data['commande']['date_debut_intervention_commande']): ?>
                                    <span class="badge bg-warning">En cours</span>
                                <?php elseif ($data['commande']['date_acception_commande']): ?>
                                    <span class="badge bg-primary">Acceptée</span>
                                <?php else: ?>
                                    <span class="badge bg-secondary">En attente</span>
                                <?php endif; ?>
                            </div>
                        </div>
                        
                        <p><strong>Service demandé :</strong> <?= core::escape($data['commande']['service_commande']) ?></p>
                        
                        <div class="d-flex gap-2 flex-wrap mb-3">
                            <?php if (!$data['commande']['date_acception_commande']): ?>
                                <button class="btn btn-sm btn-blue update-status" data-id="<?= $cmdId ?>" data-field="acception" <?= !$abonnementActif ? 'disabled' : '' ?>>
                                    <i class="bi bi-check-circle"></i> Accepter la commande
                                </button>
                            <?php endif; ?>
                            <?php if ($data['commande']['date_acception_commande'] && !$data['commande']['date_debut_intervention_commande']): ?>
                                <button class="btn btn-sm btn-outline-blue update-status" data-id="<?= $cmdId ?>" data-field="debut" <?= !$abonnementActif ? 'disabled' : '' ?>>
                                    <i class="bi bi-play-circle"></i> Démarrer l'intervention
                                </button>
                            <?php endif; ?>
                            <?php if ($data['commande']['date_debut_intervention_commande'] && !$data['commande']['date_fin_intervention_commande']): ?>
                                <button class="btn btn-sm btn-outline-success update-status" data-id="<?= $cmdId ?>" data-field="fin" <?= !$abonnementActif ? 'disabled' : '' ?>>
                                    <i class="bi bi-stop-circle"></i> Terminer l'intervention
                                </button>
                            <?php endif; ?>
                        </div>
                        
                        <?php if (!empty($data['engins'])): ?>
                            <h6 class="fw-bold mt-2"><i class="bi bi-tools"></i> Engins à réparer (<?= count($data['engins']) ?>)</h6>
                            <div class="engins-container">
                                <?php foreach ($data['engins'] as $engin): ?>
                                    <div class="engin-card" data-engin-id="<?= $engin['id_engin'] ?>">
                                        <div class="d-flex justify-content-between align-items-start flex-wrap">
                                            <div>
                                                <strong><?= core::escape($engin['marque_engin'] ?: 'Marque non spécifiée') ?></strong>
                                                <?php if ($engin['modele_engin']): ?> - <?= core::escape($engin['modele_engin']) ?><?php endif; ?>
                                                <?php if ($engin['serie_engin']): ?><br><small class="text-muted">Série: <?= core::escape($engin['serie_engin']) ?></small><?php endif; ?>
                                            </div>
                                            <div>
                                                <span class="badge <?= $engin['etat_engin'] == 3 ? 'bg-success' : ($engin['etat_engin'] == 2 ? 'bg-warning' : 'bg-secondary') ?>">
                                                    <?= $engin['etat_engin'] == 3 ? 'Terminé' : ($engin['etat_engin'] == 2 ? 'En cours' : 'En attente') ?>
                                                </span>
                                            </div>
                                        </div>
                                        
                                        <?php if ($engin['observation_client_engin']): ?>
                                            <p class="mt-2 mb-1"><strong>Observation client :</strong> <?= core::escape($engin['observation_client_engin']) ?></p>
                                        <?php endif; ?>
                                        
                                        <hr class="my-2">
                                        
                                        <div class="row">
                                            <div class="col-md-6 mb-2">
                                                <label class="form-label fw-bold small">Diagnostic</label>
                                                <textarea class="form-control form-control-sm diagnostic-text" rows="2" placeholder="Diagnostic technique..." <?= !$abonnementActif ? 'disabled' : '' ?>><?= core::escape($engin['diagnostiqueTechnicienEngin'] ?? '') ?></textarea>
                                                <button class="btn btn-sm btn-outline-primary mt-1 save-diagnostic" data-id="<?= $engin['id_engin'] ?>" <?= !$abonnementActif ? 'disabled' : '' ?>>
                                                    <i class="bi bi-save"></i> Sauvegarder diagnostic
                                                </button>
                                            </div>
                                            <div class="col-md-6 mb-2">
                                                <label class="form-label fw-bold small">Rapport d'intervention</label>
                                                <textarea class="form-control form-control-sm rapport-text" rows="2" placeholder="Rapport détaillé..." <?= !$abonnementActif ? 'disabled' : '' ?>><?= core::escape($engin['rapport_intervention_engin'] ?? '') ?></textarea>
                                                <div class="mt-1">
                                                    <select class="form-select form-select-sm statut-select d-inline-block w-auto" style="width: auto;" <?= !$abonnementActif ? 'disabled' : '' ?>>
                                                        <option value="0" <?= ($engin['statut_engin'] ?? '') == 0 ? 'selected' : '' ?>>Hors service</option>
                                                        <option value="1" <?= ($engin['statut_engin'] ?? '') == 1 ? 'selected' : '' ?>>Réparé</option>
                                                        <option value="2" <?= ($engin['statut_engin'] ?? '') == 2 ? 'selected' : '' ?>>En panne</option>
                                                    </select>
                                                    <select class="form-select form-select-sm etat-select d-inline-block w-auto ms-2" style="width: auto;" <?= !$abonnementActif ? 'disabled' : '' ?>>
                                                        <option value="1" <?= ($engin['etat_engin'] ?? '') == 1 ? 'selected' : '' ?>>En attente</option>
                                                        <option value="2" <?= ($engin['etat_engin'] ?? '') == 2 ? 'selected' : '' ?>>En cours</option>
                                                        <option value="3" <?= ($engin['etat_engin'] ?? '') == 3 ? 'selected' : '' ?>>Terminé</option>
                                                        <option value="4" <?= ($engin['etat_engin'] ?? '') == 4 ? 'selected' : '' ?>>Récupéré</option>
                                                    </select>
                                                    <button class="btn btn-sm btn-blue mt-1 save-rapport" data-id="<?= $engin['id_engin'] ?>" <?= !$abonnementActif ? 'disabled' : '' ?>>
                                                        <i class="bi bi-file-text"></i> Enregistrer rapport
                                                    </button>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                <?php endforeach; ?>
                            </div>
                        <?php else: ?>
                            <p class="text-muted small mt-2"><i class="bi bi-info-circle"></i> Aucun engin enregistré pour cette commande</p>
                        <?php endif; ?>
                    </div>
                <?php endforeach; ?>
            <?php endif; ?>
        </div>
        
        <!-- ==================== ONGLET RECOMMANDATIONS ==================== -->
        <div class="tab-pane fade" id="recommandations" role="tabpanel">
            <?php if (empty($recommandations)): ?>
                <div class="card p-4 text-center">
                    <i class="bi bi-star fs-1 text-muted"></i>
                    <p class="mt-2">Aucune recommandation pour le moment</p>
                    <small class="text-muted">Les clients vous laisseront des recommandations après les interventions</small>
                </div>
            <?php else: ?>
                <?php foreach ($recommandations as $rec): ?>
                    <div class="card p-3">
                        <div class="d-flex align-items-center mb-2">
                            <i class="bi bi-person-circle fs-3 me-2 text-primary"></i>
                            <div>
                                <strong><?= core::escape($rec['prenom_utilisateur'] . ' ' . $rec['nom_utilisateur']) ?></strong>
                                <br>
                                <small class="text-muted">le <?= date('d/m/Y à H:i', strtotime($rec['date_saisie_recommandation'])) ?></small>
                            </div>
                        </div>
                        <p class="mb-0 ps-3 border-start border-3 border-primary"><?= nl2br(core::escape($rec['texte_recommandation'])) ?></p>
                    </div>
                <?php endforeach; ?>
            <?php endif; ?>
        </div>
        
        <!-- ==================== ONGLET MON ABONNEMENT ==================== -->
        <div class="tab-pane fade" id="abonnement" role="tabpanel">
            <div class="card p-4">
                <div class="d-flex justify-content-between align-items-center flex-wrap mb-3">
                    <h4 class="mb-0"><i class="bi bi-credit-card"></i> Mon abonnement</h4>
                    <?php if (!$demandeEnAttente && (!$abonnementActuel || $abonnementActuel->etat_abonnement != 0)): ?>
                        <button class="btn btn-green" data-bs-toggle="modal" data-bs-target="#newAbonnementModal">
                            <i class="bi bi-plus-circle"></i> Souscrire / Renouveler
                        </button>
                    <?php elseif ($demandeEnAttente): ?>
                        <button class="btn btn-secondary" disabled>
                            <i class="bi bi-clock-history"></i> Demande en attente
                        </button>
                    <?php endif; ?>
                </div>
                
                <?php if ($abonnementActuel): ?>
                    <?php if ($abonnementActuel->etat_abonnement == 0): ?>
                        <div class="alert alert-warning mb-3">
                            <i class="bi bi-clock-history me-2"></i>
                            <strong>Demande en attente de validation</strong><br>
                            Votre demande d'abonnement a été soumise le <?= date('d/m/Y', strtotime($abonnementActuel->date_debut_abonnement)) ?> 
                            et est en cours de traitement par l'administrateur.
                            <?php if ($abonnementActuel->talent_ccp_abonnement): ?>
                                <br><a href="<?= core::escape($abonnementActuel->talent_ccp_abonnement) ?>" target="_blank" class="mt-2 d-inline-block">
                                    <i class="bi bi-file-pdf"></i> Voir le justificatif soumis
                                </a>
                            <?php endif; ?>
                        </div>
                    <?php elseif ($abonnementActuel->etat_abonnement == 1): ?>
                        <?php 
                        $dateFin = strtotime($abonnementActuel->date_debut_abonnement . ' + ' . $abonnementActuel->duree_abonnement . ' months');
                        $aujourdhui = time();
                        $joursRestants = ceil(($dateFin - $aujourdhui) / (60 * 60 * 24));
                        $estExpire = ($dateFin < $aujourdhui);
                        ?>
                        
                        <?php if ($estExpire): ?>
                            <div class="alert alert-danger mb-3">
                                <i class="bi bi-exclamation-circle me-2"></i>
                                <strong>Abonnement expiré</strong><br>
                                Votre abonnement a expiré le <?= date('d/m/Y', $dateFin) ?>.
                                Veuillez souscrire un nouvel abonnement pour continuer à travailler.
                            </div>
                        <?php elseif ($joursRestants <= 7): ?>
                            <div class="alert alert-warning mb-3 alert-expiration">
                                <i class="bi bi-exclamation-triangle me-2"></i>
                                <strong>Abonnement bientôt expiré</strong><br>
                                Votre abonnement expire dans <strong><?= $joursRestants ?> jour(s)</strong> (le <?= date('d/m/Y', $dateFin) ?>).
                                Pensez à renouveler dès maintenant pour éviter toute interruption.
                            </div>
                        <?php endif; ?>
                        
                        <div class="abonnement-card mb-4">
                            <div class="row">
                                <div class="col-md-6">
                                    <h5 class="text-white mb-3">Abonnement en cours</h5>
                                    <p><strong>Référence :</strong> <?= core::escape($abonnementActuel->reference_abonnement) ?></p>
                                    <p><strong>Montant :</strong> <?= number_format($abonnementActuel->montant_abonnement, 0, ',', ' ') ?> DA</p>
                                    <p><strong>Date de début :</strong> <?= date('d/m/Y', strtotime($abonnementActuel->date_debut_abonnement)) ?></p>
                                    <p><strong>Durée :</strong> <?= $abonnementActuel->duree_abonnement ?> mois</p>
                                </div>
                                <div class="col-md-6">
                                    <h5 class="text-white mb-3">Informations complémentaires</h5>
                                    <p><strong>Date de fin :</strong> <?= date('d/m/Y', $dateFin) ?></p>
                                    <p><strong>Statut :</strong> 
                                        <?php if ($estExpire): ?>
                                            <span class="badge bg-danger">Expiré</span>
                                        <?php elseif ($joursRestants <= 7): ?>
                                            <span class="badge bg-warning text-dark">Expire bientôt</span>
                                        <?php else: ?>
                                            <span class="badge bg-success">Actif</span>
                                        <?php endif; ?>
                                    </p>
                                    <?php if ($abonnementActuel->talent_ccp_abonnement): ?>
                                        <p><strong>Justificatif :</strong> 
                                            <a href="<?= core::escape($abonnementActuel->talent_ccp_abonnement) ?>" target="_blank" class="text-white">
                                                <i class="bi bi-file-pdf"></i> Voir le reçu
                                            </a>
                                        </p>
                                    <?php endif; ?>
                                </div>
                            </div>
                        </div>
                    <?php elseif ($abonnementActuel->etat_abonnement == 3): ?>
                        <div class="alert alert-danger mb-3">
                            <i class="bi bi-x-circle me-2"></i>
                            <strong>Demande refusée</strong><br>
                            Votre demande d'abonnement a été refusée par l'administrateur. Vous pouvez soumettre une nouvelle demande.
                        </div>
                    <?php elseif ($abonnementActuel->etat_abonnement == 2): ?>
                        <div class="alert alert-secondary mb-3">
                            <i class="bi bi-ban me-2"></i>
                            <strong>Abonnement annulé</strong><br>
                            Cet abonnement a été annulé. Vous pouvez souscrire un nouvel abonnement.
                        </div>
                    <?php endif; ?>
                    
                <?php else: ?>
                    <div class="alert alert-warning">
                        <i class="bi bi-exclamation-triangle"></i> Aucun abonnement actif. Veuillez souscrire à un abonnement pour commencer à recevoir des commandes.
                    </div>
                <?php endif; ?>
                
                <?php if (count($abonnements) > 0): ?>
                    <hr>
                    <h6 class="fw-bold mt-3"><i class="bi bi-clock-history"></i> Historique des abonnements</h6>
                    <div class="table-responsive">
                        <table class="table table-sm">
                            <thead>
                                <tr><th>Référence</th><th>Montant</th><th>Date début</th><th>Durée</th><th>Statut</th><th>Justificatif</th></tr>
                            </thead>
                            <tbody>
                                <?php foreach ($abonnements as $histo): 
                                    $dateFinHisto = strtotime($histo['date_debut_abonnement'] . ' + ' . $histo['duree_abonnement'] . ' months');
                                    $estExpire = ($dateFinHisto < time());
                                ?>
                                    <tr>
                                        <td><?= core::escape($histo['reference_abonnement']) ?></td>
                                        <td><?= number_format($histo['montant_abonnement'], 0, ',', ' ') ?> DA</td>
                                        <td><?= date('d/m/Y', strtotime($histo['date_debut_abonnement'])) ?></td>
                                        <td><?= $histo['duree_abonnement'] ?> mois</td>
                                        <td>
                                            <?php if ($histo['etat_abonnement'] == 0): ?>
                                                <span class="badge bg-warning">En attente</span>
                                            <?php elseif ($histo['etat_abonnement'] == 1 && $estExpire): ?>
                                                <span class="badge bg-secondary">Expiré</span>
                                            <?php elseif ($histo['etat_abonnement'] == 1): ?>
                                                <span class="badge bg-success">Actif</span>
                                            <?php elseif ($histo['etat_abonnement'] == 2): ?>
                                                <span class="badge bg-danger">Annulé</span>
                                            <?php elseif ($histo['etat_abonnement'] == 3): ?>
                                                <span class="badge bg-danger">Refusé</span>
                                            <?php endif; ?>
                                        </td>
                                        <td>
                                            <?php if ($histo['talent_ccp_abonnement']): ?>
                                                <a href="<?= core::escape($histo['talent_ccp_abonnement']) ?>" target="_blank" class="btn btn-sm btn-outline-primary">
                                                    <i class="bi bi-file-pdf"></i> PDF
                                                </a>
                                            <?php else: ?>
                                                -
                                            <?php endif; ?>
                                         </td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                <?php endif; ?>
            </div>
        </div>
        
        <!-- ==================== ONGLET MON PROFIL ==================== -->
        <div class="tab-pane fade" id="monProfil" role="tabpanel">
            <div class="card p-4">
                <h4 class="mb-3"><i class="bi bi-person-gear"></i> Mon profil</h4>
                <form id="profileForm" enctype="multipart/form-data">
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Nom *</label>
                            <input type="text" class="form-control" name="nom" value="<?= core::escape($technicienData->nom_utilisateur) ?>" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Prénom *</label>
                            <input type="text" class="form-control" name="prenom" value="<?= core::escape($technicienData->prenom_utilisateur) ?>" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Email *</label>
                            <input type="email" class="form-control" name="email" value="<?= core::escape($technicienData->email_utilisateur) ?>" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Mobile</label>
                            <input type="tel" class="form-control" name="mobile" value="<?= core::escape($technicienData->mobile_utilisateur) ?>">
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Code postal</label>
                            <input type="text" class="form-control" name="code_postal" value="<?= core::escape($technicienData->code_postal_utilisateur) ?>">
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Nouveau mot de passe (laisser vide pour ne pas changer)</label>
                            <input type="password" class="form-control" name="new_password">
                        </div>
                    </div>
                    
                    <hr>
                    <h6 class="fw-bold"><i class="bi bi-briefcase"></i> Informations professionnelles</h6>
                    <div class="row mt-3">
                        <div class="col-12 mb-3">
                            <label class="form-label">Adresse de l'atelier</label>
                            <textarea class="form-control" name="adresse_atelier" rows="2"><?= core::escape($technicienData->adresse_technicien_utilisateur) ?></textarea>
                        </div>
                        <div class="col-12 mb-3">
                            <label class="form-label">Services proposés</label>
                            <textarea class="form-control" name="services" rows="3" placeholder="Décrivez les services que vous proposez..."><?= core::escape($technicienData->services_technicien_utilisateur) ?></textarea>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">NRC</label>
                            <input type="text" class="form-control" name="nrc" value="<?= core::escape($technicienData->nrc_technicien_utilisateur) ?>">
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">NA</label>
                            <input type="text" class="form-control" name="na" value="<?= core::escape($technicienData->na_technicien_utilisateur) ?>">
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">NIF</label>
                            <input type="text" class="form-control" name="nif" value="<?= core::escape($technicienData->nif_technicien_utilisateur) ?>">
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">RIB</label>
                            <input type="text" class="form-control" name="rib" value="<?= core::escape($technicienData->rib_technicien_utilisateur) ?>">
                        </div>
                        <div class="col-12 mb-3">
                            <label class="form-label">CCP</label>
                            <input type="text" class="form-control" name="ccp" value="<?= core::escape($technicienData->ccp_technicien_utilisateur) ?>">
                        </div>
                    </div>
                    
                    <button type="submit" class="btn btn-blue mt-3">
                        <i class="bi bi-save"></i> Mettre à jour mon profil
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>

<footer>
    <i class="bi bi-dot"></i> SyanaTech Services - Espace Technicien
</footer>

<!-- ==================== MODALE NOUVEL ABONNEMENT ==================== -->
<div class="modal fade" id="newAbonnementModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title"><i class="bi bi-credit-card"></i> Souscrire un abonnement</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <form id="abonnementForm" enctype="multipart/form-data">
                    <div class="mb-3">
                        <label class="form-label">Durée de l'abonnement</label>
                        <select class="form-select" name="duree" id="dureeAbonnement" required>
                            <option value="">-- Sélectionner --</option>
                            <option value="1">1 mois - 20 000 DA</option>
                            <option value="3">3 mois - 55 000 DA</option>
                            <option value="6">6 mois - 90 000 DA</option>
                            <option value="12">12 mois - 150 000 DA</option>
                            <option value="24">24 mois - 250 000 DA</option>
                        </select>
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label">Date de début souhaitée</label>
                        <input type="date" class="form-control" name="date_debut" id="dateDebutAbonnement" required>
                        <small class="text-muted" id="dateMinMessage">
                            <?php
                            $dateMin = date('Y-m-d');
                            $dernierAbonnement = core::fetchOne("
                                SELECT date_debut_abonnement, duree_abonnement 
                                FROM abonnement 
                                WHERE technicien_abonnement = :id AND etat_abonnement IN (1, 0)
                                ORDER BY date_debut_abonnement DESC 
                                LIMIT 1
                            ", [':id' => $technicienId]);
                            
                            if ($dernierAbonnement) {
                                $dateFinDernier = strtotime($dernierAbonnement->date_debut_abonnement . ' + ' . $dernierAbonnement->duree_abonnement . ' months');
                                $dateMin = date('Y-m-d', $dateFinDernier + 86400);
                                echo "Date minimale recommandée : " . date('d/m/Y', $dateFinDernier + 86400);
                            } else {
                                echo "Vous pouvez commencer dès aujourd'hui.";
                            }
                            ?>
                        </small>
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label">Mode de paiement</label>
                        <div class="alert alert-info">
                            <i class="bi bi-phone"></i> <strong>BaridiMob</strong> - Paiement mobile via CCP
                        </div>
                        <p class="small text-muted">Effectuez votre paiement via BaridiMob et téléchargez le reçu ci-dessous.</p>
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label">Justificatif de paiement (PDF) *</label>
                        <input type="file" class="form-control" name="justificatif" accept="application/pdf" required>
                        <small class="text-muted">Téléchargez le reçu BaridiMob au format PDF</small>
                    </div>
                    
                    <div class="alert alert-warning small">
                        <i class="bi bi-info-circle"></i> 
                        Après validation de votre paiement par l'administrateur, votre abonnement sera activé à la date que vous avez choisie.
                        Vous recevrez une confirmation dans votre espace.
                    </div>
                </form>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Annuler</button>
                <button type="button" class="btn btn-green" id="submitAbonnementBtn">
                    <i class="bi bi-check-circle"></i> Soumettre la demande
                </button>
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
                <button type="button" class="btn btn-primary" id="confirmActionBtn">Confirmer</button>
            </div>
        </div>
    </div>
</div>

<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script>
function showMessage(msg, type) {
    const alertClass = type === 'success' ? 'alert-success' : (type === 'error' ? 'alert-danger' : 'alert-info');
    const html = `<div class="alert ${alertClass} alert-dismissible fade show" role="alert">
        ${msg}<button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>`;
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

// ==================== GESTION DES COMMANDES ====================
$('.update-status').click(function() {
    let commandeId = $(this).data('id');
    let field = $(this).data('field');
    let actionText = field === 'acception' ? 'accepter cette commande' : (field === 'debut' ? 'démarrer l\'intervention' : 'terminer l\'intervention');
    
    confirmAction(`Êtes-vous sûr de vouloir ${actionText} ?`, function() {
        $.post('technicien.php', {action: 'update_commande_status', commande_id: commandeId, date_field: field}, function(res) {
            showMessage(res.message, res.success ? 'success' : 'error');
            if(res.success) setTimeout(() => location.reload(), 1000);
        }, 'json');
    });
});

// ==================== GESTION DES DIAGNOSTICS ====================
$('.save-diagnostic').click(function() {
    let enginId = $(this).data('id');
    let diagnostic = $(this).closest('.engin-card').find('.diagnostic-text').val();
    
    $.post('technicien.php', {action: 'update_diagnostic', engin_id: enginId, diagnostic: diagnostic}, function(res) {
        showMessage(res.message, res.success ? 'success' : 'error');
    }, 'json');
});

// ==================== GESTION DES RAPPORTS ====================
$('.save-rapport').click(function() {
    let enginId = $(this).data('id');
    let container = $(this).closest('.engin-card');
    let rapport = container.find('.rapport-text').val();
    let statut = container.find('.statut-select').val();
    let etat = container.find('.etat-select').val();
    
    $.post('technicien.php', {action: 'update_rapport', engin_id: enginId, rapport: rapport, statut: statut, etat: etat}, function(res) {
        showMessage(res.message, res.success ? 'success' : 'error');
        if(res.success && (statut == 1 || etat == 3)) {
            setTimeout(() => location.reload(), 1500);
        }
    }, 'json');
});

// ==================== PROFIL ====================
$('#profileForm').submit(function(e) {
    e.preventDefault();
    $.post('technicien.php', $(this).serialize() + '&action=update_profile', function(res) {
        showMessage(res.message, res.success ? 'success' : 'error');
        if(res.success) setTimeout(() => location.reload(), 1500);
    }, 'json');
});

// ==================== ABONNEMENT ====================
$('#newAbonnementModal').on('show.bs.modal', function() {
    let dateMin = '<?= date('Y-m-d', isset($dateFinDernier) ? $dateFinDernier + 86400 : time()) ?>';
    $('#dateDebutAbonnement').attr('min', dateMin);
    $('#dateDebutAbonnement').val(dateMin);
});

$('#submitAbonnementBtn').click(function() {
    let duree = $('#dureeAbonnement').val();
    if(!duree) {
        showMessage('Veuillez sélectionner une durée', 'error');
        return;
    }
    
    let dateDebut = $('#dateDebutAbonnement').val();
    if(!dateDebut) {
        showMessage('Veuillez sélectionner une date de début', 'error');
        return;
    }
    
    let fileInput = $('input[name="justificatif"]')[0];
    if(!fileInput.files || fileInput.files.length === 0) {
        showMessage('Veuillez sélectionner le justificatif de paiement (PDF)', 'error');
        return;
    }
    
    let formData = new FormData();
    formData.append('action', 'create_abonnement');
    formData.append('duree', duree);
    formData.append('date_debut', dateDebut);
    formData.append('justificatif', fileInput.files[0]);
    
    $.ajax({
        url: 'technicien.php',
        type: 'POST',
        data: formData,
        processData: false,
        contentType: false,
        dataType: 'json',
        success: function(res) {
            showMessage(res.message, res.success ? 'success' : 'error');
            if(res.success) {
                $('#newAbonnementModal').modal('hide');
                $('#abonnementForm')[0].reset();
                setTimeout(() => location.reload(), 2000);
            }
        },
        error: function() {
            showMessage('Erreur lors de la soumission', 'error');
        }
    });
});

$(document).ready(function() {
    $('#newAbonnementModal').on('hidden.bs.modal', function() {
        $('#abonnementForm')[0].reset();
    });
});
</script>
</body>
</html>