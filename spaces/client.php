<?php session_start(); ob_start();

require_once 'core.php';
$type_account = core::getAccountTypeByName('client');
core::checkAccessAuthorization($type_account);
$client = core::getSessionValue(core::getSessionAccount($type_account));
$clientId = (isset($client)) ? $client->id_utilisateur : core::redirectAccessPage(core::$LEVELS['level01'], 0);
$pdo = core::generatePDO();

// Traitement AJAX
$action = $_GET['action'] ?? $_POST['action'] ?? '';

if ($action && $_SERVER['REQUEST_METHOD'] === 'POST') 
{
    header('Content-Type: application/json');
    $response = ['success' => false, 'message' => ''];
    
    try 
    {
        switch ($action) 
        {
            // ==================== MISE À JOUR PROFIL ====================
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
                
                core::update('utilisateur', $updateData, 'id_utilisateur = :id', [':id' => $clientId]);
                
                // Recharger le client en session
                $updatedClient = core::fetchOne("SELECT * FROM utilisateur WHERE id_utilisateur = :id", [':id' => $clientId]);
                core::setSessionValue(core::getSessionAccount($type_account), $updatedClient);
                
                $response['success'] = true;
                $response['message'] = 'Profil mis à jour avec succès';
                break;
            
            // ==================== CRÉATION COMMANDE AVEC MULTI-ENGINS ====================
            case 'create_commande':
                $technicienId = !empty($_POST['technicien_id']) ? (int)$_POST['technicien_id'] : null;
                $service = trim($_POST['service'] ?? '');
                $typeIntervention = $_POST['type_intervention'] ?? 1;
                
                if (empty($service)) throw new Exception('Description du service requise');
                
                // Création commande
                $ref = 'CMD_' . date('YmdHis') . rand(100, 999);
                $num = 'CMD-' . date('Ymd') . '-' . rand(1000, 9999);
                $commandeId = core::insert('commande', [
                    'client_commande' => $clientId,
                    'technicien_commande' => $technicienId,
                    'reference_commande' => $ref,
                    'numero_commande' => $num,
                    'service_commande' => $service,
                    'type_intervention_commande' => $typeIntervention,
                    'date_saisie_commande' => date('Y-m-d H:i:s'),
                    'date_soumission_commande' => date('Y-m-d H:i:s')
                ]);
                
                // Création des engins (0 à N)
                $marques = $_POST['marque'] ?? [];
                $modeles = $_POST['modele'] ?? [];
                $observations = $_POST['observation'] ?? [];
                
                for ($i = 0; $i < count($marques); $i++) {
                    $marque = trim($marques[$i] ?? '');
                    $modele = trim($modeles[$i] ?? '');
                    $observation = trim($observations[$i] ?? '');
                    
                    if (!empty($marque) || !empty($modele) || !empty($observation)) {
                        $enginRef = 'ENG_' . date('YmdHis') . rand(100, 999) . '_' . $i;
                        core::insert('engin', [
                            'commande_engin' => $commandeId,
                            'reference_engin' => $enginRef,
                            'marque_engin' => $marque,
                            'modele_engin' => $modele,
                            'observation_client_engin' => $observation,
                            'statut_engin' => 2,
                            'etat_engin' => 1
                        ]);
                    }
                }
                
                $response['success'] = true;
                $response['message'] = 'Commande créée avec succès';
                break;
            
            // ==================== RECOMMANDATION ====================
            case 'add_recommandation':
                $commandeId = (int)($_POST['commande_id'] ?? 0);
                $technicienId = (int)($_POST['technicien_id'] ?? 0);
                $texte = trim($_POST['texte'] ?? '');
                $note = (int)($_POST['note'] ?? 0);
                
                if (empty($texte)) throw new Exception('Texte de recommandation requis');
                if ($technicienId <= 0) throw new Exception('Technicien non identifié');
                if ($note < 1 || $note > 5) throw new Exception('Note invalide (1 à 5 étoiles)');
                
                // Vérifier que la commande appartient bien au client et qu'elle est terminée
                $commande = core::fetchOne("
                    SELECT id_commande, technicien_commande, date_fin_intervention_commande
                    FROM commande 
                    WHERE id_commande = :id AND client_commande = :client
                ", [':id' => $commandeId, ':client' => $clientId]);
                
                if (!$commande) throw new Exception('Commande non trouvée');
                if ($commande->technicien_commande != $technicienId) throw new Exception('Technicien non associé à cette commande');
                if (!$commande->date_fin_intervention_commande) throw new Exception('La commande n\'est pas encore terminée');
                
                // Mettre à jour la note dans la commande
                core::update('commande', ['evaluation_client_commande' => $note], 'id_commande = :id', [':id' => $commandeId]);
                
                // Vérifier si une recommandation existe déjà pour ce client/technicien
                $recommandationExistante = core::fetchOne("
                    SELECT id_recommandation FROM recommandation 
                    WHERE client_recommandation = :client AND technicien_recommandation = :tech
                ", [':client' => $clientId, ':tech' => $technicienId]);
                
                if ($recommandationExistante) {
                    throw new Exception('Vous avez déjà laissé une recommandation pour ce technicien');
                }
                
                // Insérer la recommandation
                $ref = 'REC_' . date('YmdHis') . rand(100, 999);
                core::insert('recommandation', [
                    'client_recommandation' => $clientId,
                    'technicien_recommandation' => $technicienId,
                    'reference_recommandation' => $ref,
                    'texte_recommandation' => $texte,
                    'date_saisie_recommandation' => date('Y-m-d H:i:s')
                ]);
                
                $response['success'] = true;
                $response['message'] = 'Merci ! Votre recommandation et votre évaluation ont été enregistrées.';
                break;
            
            // ==================== RÉCLAMATION ====================
            case 'add_reclamation':
                $commandeId = (int)($_POST['commande_id'] ?? 0);
                $texte = trim($_POST['texte'] ?? '');
                if (empty($texte)) throw new Exception('Texte requis');
                
                core::update('commande', [
                    'date_reclamation_commande' => date('Y-m-d H:i:s'),
                    'texte_reclamation' => $texte
                ], 'id_commande = :id', [':id' => $commandeId]);
                $response['success'] = true;
                $response['message'] = 'Réclamation enregistrée';
                break;
            
            // ==================== RÉCUPÉRATION DES RECOMMANDATIONS D'UN TECHNICIEN ====================
            case 'get_recommandations':
                $technicienId = (int)($_POST['technicien_id'] ?? 0);
                $recommandations = core::fetchAll("
                    SELECT r.*, u.prenom_utilisateur, u.nom_utilisateur
                    FROM recommandation r
                    JOIN utilisateur u ON r.client_recommandation = u.id_utilisateur
                    WHERE r.technicien_recommandation = :id
                    ORDER BY r.date_saisie_recommandation DESC
                ", [':id' => $technicienId]);
                
                $response['success'] = true;
                $response['recommandations'] = $recommandations;
                break;
            
            // ==================== RÉCUPÉRATION DE LA FICHE TECHNICIEN ====================
            case 'get_technicien_details':
                $technicienId = (int)($_POST['technicien_id'] ?? 0);
                $technicien = core::fetchOne("
                    SELECT u.*, s.libelle_specialite
                    FROM utilisateur u
                    LEFT JOIN specialite s ON u.sepecialite_technicien_utilisateur = s.id_sepecialite
                    WHERE u.id_utilisateur = :id AND u.type_utilisateur = 2
                ", [':id' => $technicienId]);
                
                if (!$technicien) throw new Exception('Technicien non trouvé');
                
                // Nombre de recommandations
                $sql = "SELECT COUNT(*) as total FROM recommandation WHERE technicien_recommandation = :id";
                $total_recommandations = core::fetchOne($sql, [':id' => $technicienId]);
                $nbRecommandations = (isset($total_recommandations)) ? $total_recommandations->total : 0;
                
                // Note moyenne du technicien (depuis les commandes terminées et notées)
                $moyenne = core::fetchOne("
                    SELECT AVG(c.evaluation_client_commande) as moyenne, COUNT(c.id_commande) as total_notes
                    FROM commande c
                    WHERE c.technicien_commande = :id AND c.evaluation_client_commande IS NOT NULL AND c.date_fin_intervention_commande IS NOT NULL
                ", [':id' => $technicienId]);
                
                $response['success'] = true;
                $response['technicien'] = $technicien;
                $response['nb_recommandations'] = $nbRecommandations;
                $response['note_moyenne'] = $moyenne ? round($moyenne->moyenne, 1) : 0;
                $response['total_notes'] = $moyenne ? $moyenne->total_notes : 0;
                break;
                
            // ==================== RÉCUPÉRATION DES ENGINS D'UNE COMMANDE ====================
            case 'get_commande_engins':
                $commandeId = (int)($_POST['commande_id'] ?? 0);
                $engins = core::fetchAll("
                    SELECT * FROM engin 
                    WHERE commande_engin = :id
                    ORDER BY id_engin ASC
                ", [':id' => $commandeId]);
                
                $response['success'] = true;
                $response['engins'] = $engins;
                break;
                
            // ==================== FILTRAGE DES TECHNICIENS PAR SPÉCIALITÉ ====================
            case 'get_techniciens_by_specialite':
                $specialiteId = (int)($_POST['specialite_id'] ?? 0);
                
                $sql = "
                    SELECT u.*, 
                           COUNT(DISTINCT r.id_recommandation) as nb_recommandations,
                           ROUND(AVG(c.evaluation_client_commande), 1) as note_moyenne,
                           COUNT(DISTINCT CASE WHEN c.evaluation_client_commande IS NOT NULL THEN c.id_commande END) as total_notes,
                           s.libelle_specialite
                    FROM utilisateur u
                    LEFT JOIN recommandation r ON u.id_utilisateur = r.technicien_recommandation
                    LEFT JOIN commande c ON u.id_utilisateur = c.technicien_commande AND c.evaluation_client_commande IS NOT NULL AND c.date_fin_intervention_commande IS NOT NULL
                    LEFT JOIN specialite s ON u.sepecialite_technicien_utilisateur = s.id_sepecialite
                    WHERE u.type_utilisateur = 2 AND u.etat_utilisateur = 1
                ";
                
                if ($specialiteId > 0) {
                    $sql .= " AND u.sepecialite_technicien_utilisateur = :spec";
                    $params = [':spec' => $specialiteId];
                } else {
                    $params = [];
                }
                
                $sql .= " GROUP BY u.id_utilisateur ORDER BY note_moyenne DESC, nb_recommandations DESC";
                
                $techniciens = core::fetchAll($sql, $params);
                
                $response['success'] = true;
                $response['techniciens'] = $techniciens;
                break;
        }
    } 
    catch (Exception $e) 
    {
        $response['message'] = $e->getMessage();
    }

    echo json_encode($response);
    exit;
}

// Récupération du client à jour
$client = core::fetchOne("SELECT * FROM utilisateur WHERE id_utilisateur = :id", [':id' => $clientId]);

// Récupération des commandes avec les engins
$commandes = core::fetchAll("
    SELECT c.*, u.nom_utilisateur, u.prenom_utilisateur, u.mobile_utilisateur,
           COUNT(DISTINCT e.id_engin) as nb_engins
    FROM commande c
    LEFT JOIN utilisateur u ON c.technicien_commande = u.id_utilisateur
    LEFT JOIN engin e ON c.id_commande = e.commande_engin
    WHERE c.client_commande = :id
    GROUP BY c.id_commande
    ORDER BY c.date_saisie_commande DESC
", [':id' => $clientId]);

// Récupération des techniciens triés par note moyenne
$techniciens = core::fetchAll("
    SELECT u.*, 
           COUNT(DISTINCT r.id_recommandation) as nb_recommandations,
           ROUND(AVG(c.evaluation_client_commande), 1) as note_moyenne,
           COUNT(DISTINCT CASE WHEN c.evaluation_client_commande IS NOT NULL THEN c.id_commande END) as total_notes,
           s.libelle_specialite
    FROM utilisateur u
    LEFT JOIN recommandation r ON u.id_utilisateur = r.technicien_recommandation
    LEFT JOIN commande c ON u.id_utilisateur = c.technicien_commande AND c.evaluation_client_commande IS NOT NULL AND c.date_fin_intervention_commande IS NOT NULL
    LEFT JOIN specialite s ON u.sepecialite_technicien_utilisateur = s.id_sepecialite
    WHERE u.type_utilisateur = 2 AND u.etat_utilisateur = 1
    GROUP BY u.id_utilisateur
    ORDER BY note_moyenne DESC, nb_recommandations DESC
");

$specialites = core::fetchAll("SELECT * FROM specialite WHERE etat_specialite = 1");
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=yes">
    <title>Client - SyanaTech Services</title>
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
        .btn-primary-custom {
            background: linear-gradient(135deg, #4f46e5 0%, #3730a3 100%);
            color: white;
            border: none;
            border-radius: 50px;
            padding: 10px 25px;
            transition: all 0.3s ease;
            box-shadow: 0 4px 15px rgba(79, 70, 229, 0.3);
        }
        .btn-primary-custom:hover {
            background: linear-gradient(135deg, #3730a3 0%, #312e81 100%);
            color: white;
            transform: translateY(-2px);
            box-shadow: 0 8px 20px rgba(79, 70, 229, 0.4);
        }
        .btn-outline-primary-custom {
            border: 2px solid #4f46e5;
            color: #4f46e5;
            border-radius: 50px;
            background: transparent;
            transition: all 0.3s ease;
        }
        .btn-outline-primary-custom:hover {
            background: #4f46e5;
            color: white;
            transform: translateY(-2px);
        }
        .technicien-card {
            transition: all 0.3s;
            border-left: 4px solid #4f46e5;
        }
        .badge-reco {
            background: rgba(79, 70, 229, 0.1);
            color: #4f46e5;
            border-radius: 30px;
            padding: 5px 12px;
        }
        .modal-header {
            background: linear-gradient(135deg, #4f46e5 0%, #3730a3 100%);
            color: white;
            border-radius: 15px 15px 0 0;
        }
        .btn-close-white {
            filter: brightness(0) invert(1);
        }
        .rating i {
            color: #f59e0b;
            font-size: 1.2rem;
        }
        .engin-row {
            background: #f8fafc;
            border-radius: 12px;
            padding: 15px;
            margin-bottom: 15px;
            position: relative;
            border: 1px solid #e2e8f0;
            transition: all 0.2s ease;
        }
        .engin-row:hover {
            border-color: #cbd5e1;
            box-shadow: 0 2px 4px rgba(0,0,0,0.02);
        }
        .remove-engin {
            position: absolute;
            top: 10px;
            right: 10px;
        }
        .sort-btn.active {
            background: #4f46e5;
            color: white;
            border-color: #4f46e5;
        }
        .star-rating {
            display: inline-flex;
            flex-direction: row-reverse;
            gap: 5px;
        }
        .star-rating input {
            display: none;
        }
        .star-rating label {
            cursor: pointer;
            font-size: 1.5rem;
            color: #cbd5e1;
            transition: color 0.2s;
        }
        .star-rating label:hover,
        .star-rating label:hover ~ label,
        .star-rating input:checked ~ label {
            color: #f59e0b;
        }
        .engin-detail {
            background: #ffffff;
            border-radius: 12px;
            padding: 12px;
            margin-bottom: 10px;
            border: 1px solid #e2e8f0;
            transition: all 0.2s ease;
        }
        .engin-detail:hover {
            background: #f8fafc;
            border-color: #cbd5e1;
        }
        .specialite-filter {
            cursor: pointer;
            transition: all 0.2s;
        }
        .specialite-filter:hover {
            transform: translateY(-2px);
        }
        .specialite-filter.active {
            background: #4f46e5;
            color: white;
            border-color: #4f46e5;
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
            <i class="bi bi-tools me-2"></i>SyanaTech Services - Client
        </a>
        <div class="ms-auto d-flex gap-2 align-items-center">
            <span class="badge bg-light text-dark p-2">
                <i class="bi bi-person-circle"></i> <?= core::escape($client->prenom_utilisateur . ' ' . $client->nom_utilisateur) ?>
            </span>
            <a href="<?= core::$LEVELS['level01'] . core::$LOCATIONS['deconnection'] ?>" class="btn btn-sm btn-danger">
                <i class="bi bi-box-arrow-right"></i> Déconnexion
            </a>
        </div>
    </div>
</nav>

<div class="container mt-4">
    <div id="messagesArea"></div>
    
    <ul class="nav nav-tabs mb-4" id="myTab" role="tablist">
        <li class="nav-item">
            <button class="nav-link active" data-bs-toggle="tab" data-bs-target="#nouvelle" type="button">
                <i class="bi bi-plus-circle"></i> Nouvelle commande
            </button>
        </li>
        <li class="nav-item">
            <button class="nav-link" data-bs-toggle="tab" data-bs-target="#mesCommandes" type="button">
                <i class="bi bi-cart-check"></i> Mes commandes
            </button>
        </li>
        <li class="nav-item">
            <button class="nav-link" data-bs-toggle="tab" data-bs-target="#techniciens" type="button">
                <i class="bi bi-people"></i> Techniciens
            </button>
        </li>
        <li class="nav-item">
            <button class="nav-link" data-bs-toggle="tab" data-bs-target="#monProfil" type="button">
                <i class="bi bi-person-gear"></i> Mon profil
            </button>
        </li>
    </ul>
    
    <div class="tab-content">
        <!-- ==================== ONGLET NOUVELLE COMMANDE ==================== -->
        <div class="tab-pane fade show active" id="nouvelle" role="tabpanel">
            <div class="card p-4">
                <h4 class="mb-3"><i class="bi bi-plus-circle"></i> Demander une intervention</h4>
                <form id="commandeForm">
                    <div class="row mb-3">
                        <div class="col-md-6 mb-3 mb-md-0">
                            <label class="form-label">Filtrer par spécialité</label>
                            <select class="form-select" id="filter_specialite_form">
                                <option value="">-- Toutes les spécialités --</option>
                                <?php foreach ($specialites as $spec): ?>
                                    <option value="<?= $spec['id_sepecialite'] ?>"><?= core::escape($spec['libelle_specialite']) ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Technicien (optionnel)</label>
                            <select class="form-select" name="technicien_id" id="technicien_select">
                                <option value="" data-specialite="">-- Aucun (choix automatique) --</option>
                                <?php foreach ($techniciens as $tech): ?>
                                    <option value="<?= $tech['id_utilisateur'] ?>" data-specialite="<?= $tech['sepecialite_technicien_utilisateur'] ?>">
                                        <?= core::escape($tech['prenom_utilisateur'] . ' ' . $tech['nom_utilisateur']) ?> 
                                        <?= $tech['libelle_specialite'] ? ' - ' . core::escape($tech['libelle_specialite']) : '' ?>
                                        (Note: <?= $tech['note_moyenne'] ?: 'N/A' ?>/5 - <?= $tech['nb_recommandations'] ?> recos)
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label">Description du service / panne *</label>
                        <textarea class="form-control" name="service" rows="3" required></textarea>
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label">Type d'intervention</label>
                        <select class="form-select" name="type_intervention">
                            <option value="1">À domicile</option>
                            <option value="2">En atelier local</option>
                        </select>
                    </div>
                    
                    <div class="mb-3">
                        <div class="form-check">
                            <input class="form-check-input" type="checkbox" id="hasEngins" checked>
                            <label class="form-check-label" for="hasEngins">
                                Ajouter des engins à réparer
                            </label>
                        </div>
                    </div>
                    
                    <div id="enginsContainer">
                        <div class="engin-row" data-index="0">
                            <button type="button" class="btn btn-sm btn-danger remove-engin" style="display:none;">
                                <i class="bi bi-trash"></i>
                            </button>
                            <div class="row">
                                <div class="col-md-4 mb-2">
                                    <label class="form-label">Marque</label>
                                    <input type="text" class="form-control" name="marque[]" placeholder="Ex: Honda">
                                </div>
                                <div class="col-md-4 mb-2">
                                    <label class="form-label">Modèle</label>
                                    <input type="text" class="form-control" name="modele[]" placeholder="Ex: GX390">
                                </div>
                                <div class="col-md-4 mb-2">
                                    <label class="form-label">Description de la panne</label>
                                    <input type="text" class="form-control" name="observation[]" placeholder="Problème constaté">
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <button type="button" id="addEnginBtn" class="btn btn-sm btn-outline-secondary mb-3">
                        <i class="bi bi-plus-circle"></i> Ajouter un engin
                    </button>
                    
                    <button type="submit" class="btn btn-primary-custom w-100">
                        <i class="bi bi-send"></i> Envoyer la demande
                    </button>
                </form>
            </div>
        </div>
        
        <!-- ==================== ONGLET MES COMMANDES ==================== -->
        <div class="tab-pane fade" id="mesCommandes" role="tabpanel">
            <?php if (empty($commandes)): ?>
                <div class="card p-4 text-center">
                    <i class="bi bi-inbox fs-1 text-muted"></i>
                    <p class="mt-2">Aucune commande passée</p>
                </div>
            <?php else: ?>
                <?php foreach ($commandes as $cmd): ?>
                    <div class="card p-3">
                        <div class="d-flex justify-content-between flex-wrap align-items-start">
                            <div>
                                <h5 class="mb-1">
                                    <i class="bi bi-receipt"></i> 
                                    #<?= core::escape($cmd['reference_commande'] ?? $cmd['id_commande']) ?>
                                </h5>
                                <small class="text-muted">
                                    <?= date('d/m/Y H:i', strtotime($cmd['date_saisie_commande'])) ?>
                                </small>
                            </div>
                            <span class="badge <?= $cmd['date_fin_intervention_commande'] ? 'bg-success' : 'bg-warning' ?>">
                                <?= $cmd['date_fin_intervention_commande'] ? 'Terminée' : 'En cours' ?>
                            </span>
                        </div>
                        
                        <hr>
                        
                        <p><strong>Service :</strong> <?= core::escape($cmd['service_commande']) ?></p>
                        
                        <p><strong>Technicien :</strong> 
                            <?= core::escape($cmd['prenom_utilisateur'] . ' ' . $cmd['nom_utilisateur'] ?? 'Non assigné') ?>
                        </p>
                        
                        <!-- Affichage de l'évaluation si existante -->
                        <?php if ($cmd['evaluation_client_commande']): ?>
                            <p><strong>Votre évaluation :</strong> 
                                <?php for ($i = 1; $i <= 5; $i++): ?>
                                    <i class="bi bi-star-fill text-warning <?= $i <= $cmd['evaluation_client_commande'] ? '' : 'text-secondary' ?>" style="opacity: <?= $i <= $cmd['evaluation_client_commande'] ? '1' : '0.3' ?>"></i>
                                <?php endfor; ?>
                            </p>
                        <?php endif; ?>
                        
                        <p><strong>Nombre d'engins :</strong> <?= $cmd['nb_engins'] ?>
                            <?php if($cmd['nb_engins'] > 0): ?>
                                <button class="btn btn-sm btn-outline-primary-custom ms-2 btn-view-engins" data-id="<?= $cmd['id_commande'] ?>">
                                    <i class="bi bi-eye"></i> Voir les engins
                                </button>
                            <?php elseif($cmd['nb_engins'] == 0): ?>
                                <span class="badge bg-info">Sans engin</span>
                            <?php endif; ?>
                        </p>
                        
                        <?php if ($cmd['technicien_commande'] && $cmd['mobile_utilisateur']): ?>
                            <p><strong>Contact technicien :</strong> <?= core::escape($cmd['mobile_utilisateur']) ?></p>
                        <?php endif; ?>
                        
                        <!-- Bouton Recommandation (uniquement si commande terminée ET pas encore recommandé ce technicien) -->
                        <?php if ($cmd['date_fin_intervention_commande'] && $cmd['technicien_commande']): 
                            $dejaRecommande = core::fetchValue("
                                SELECT COUNT(*) FROM recommandation 
                                WHERE client_recommandation = :client AND technicien_recommandation = :tech
                            ", [':client' => $clientId, ':tech' => $cmd['technicien_commande']]);
                        ?>
                            <?php if (!$dejaRecommande): ?>
                                <button class="btn btn-sm btn-primary-custom mt-2 btn-recommandation" 
                                        data-id="<?= $cmd['id_commande'] ?>" 
                                        data-tech-id="<?= $cmd['technicien_commande'] ?>"
                                        data-tech-nom="<?= core::escape($cmd['prenom_utilisateur'] . ' ' . $cmd['nom_utilisateur']) ?>">
                                    <i class="bi bi-star"></i> Laisser une recommandation et évaluation
                                </button>
                            <?php else: ?>
                                <p class="text-success small mt-2">
                                    <i class="bi bi-check-circle"></i> Merci pour votre recommandation pour ce technicien !
                                </p>
                            <?php endif; ?>
                        <?php endif; ?>
                        
                        <!-- Bouton Réclamation -->
                        <?php if ($cmd['date_fin_intervention_commande'] && !$cmd['date_reclamation_commande']): ?>
                            <button class="btn btn-sm btn-outline-danger mt-2 btn-reclamation" data-id="<?= $cmd['id_commande'] ?>">
                                <i class="bi bi-flag"></i> Signaler un problème
                            </button>
                        <?php elseif ($cmd['date_reclamation_commande']): ?>
                            <p class="text-warning small mt-2">
                                <i class="bi bi-info-circle"></i> Réclamation soumise le <?= date('d/m/Y', strtotime($cmd['date_reclamation_commande'])) ?>
                            </p>
                        <?php endif; ?>
                    </div>
                <?php endforeach; ?>
            <?php endif; ?>
        </div>
        
        <!-- ==================== ONGLET TECHNICIENS ==================== -->
        <div class="tab-pane fade" id="techniciens" role="tabpanel">
            <div class="card p-3">
                <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-3">
                    <h4 class="mb-0"><i class="bi bi-people"></i> Nos techniciens</h4>
                </div>
                
                <!-- Filtre par spécialité -->
                <div class="mb-3">
                    <label class="form-label fw-bold"><i class="bi bi-funnel"></i> Filtrer par spécialité</label>
                    <div class="d-flex flex-wrap gap-2">
                        <button class="btn btn-sm btn-outline-secondary specialite-filter active" data-specialite="0">
                            <i class="bi bi-grid-3x3-gap-fill"></i> Tous
                        </button>
                        <?php foreach ($specialites as $spec): ?>
                            <button class="btn btn-sm btn-outline-secondary specialite-filter" data-specialite="<?= $spec['id_sepecialite'] ?>">
                                <i class="bi bi-tag"></i> <?= core::escape($spec['libelle_specialite']) ?>
                            </button>
                        <?php endforeach; ?>
                    </div>
                </div>
                
                <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-3">
                    <div class="btn-group" role="group" id="sortButtons">
                        <button type="button" class="btn btn-sm btn-outline-secondary sort-btn active" data-sort="note">
                            <i class="bi bi-star-fill"></i> Meilleure note
                        </button>
                        <button type="button" class="btn btn-sm btn-outline-secondary sort-btn" data-sort="recos">
                            <i class="bi bi-chat-dots"></i> Plus recommandés
                        </button>
                        <button type="button" class="btn btn-sm btn-outline-secondary sort-btn" data-sort="alpha">
                            <i class="bi bi-sort-alpha-down"></i> Alphabétique
                        </button>
                        <button type="button" class="btn btn-sm btn-outline-secondary sort-btn" data-sort="postal">
                            <i class="bi bi-geo-alt"></i> Code postal (proximité)
                        </button>
                    </div>
                </div>
                
                <div id="techniciensList">
                    <div class="text-center py-4">
                        <div class="spinner-border text-primary" role="status">
                            <span class="visually-hidden">Chargement...</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        
        <!-- ==================== ONGLET MON PROFIL ==================== -->
        <div class="tab-pane fade" id="monProfil" role="tabpanel">
            <div class="card p-4">
                <h4><i class="bi bi-person-gear"></i> Mon profil</h4>
                <form id="profileForm">
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Nom *</label>
                            <input type="text" class="form-control" name="nom" value="<?= core::escape($client->nom_utilisateur) ?>" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Prénom *</label>
                            <input type="text" class="form-control" name="prenom" value="<?= core::escape($client->prenom_utilisateur) ?>" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Email *</label>
                            <input type="email" class="form-control" name="email" value="<?= core::escape($client->email_utilisateur) ?>" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Mobile</label>
                            <input type="tel" class="form-control" name="mobile" value="<?= core::escape($client->mobile_utilisateur) ?>">
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Code postal</label>
                            <input type="text" class="form-control" name="code_postal" value="<?= core::escape($client->code_postal_utilisateur) ?>">
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Nouveau mot de passe (laisser vide pour ne pas changer)</label>
                            <input type="password" class="form-control" name="new_password">
                        </div>
                    </div>
                    <button type="submit" class="btn btn-primary-custom">
                        <i class="bi bi-save"></i> Mettre à jour
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>

<footer>
    <i class="bi bi-dot"></i> SyanaTech Services - Espace Client
</footer>

<!-- ==================== MODALES ==================== -->
<!-- Modal recommandations -->
<div class="modal fade" id="recommandationsModal" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title"><i class="bi bi-chat-dots"></i> Recommandations</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body" id="recommandationsContent">
                <div class="text-center">Chargement...</div>
            </div>
        </div>
    </div>
</div>

<!-- Modal fiche technicien -->
<div class="modal fade" id="technicienModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title"><i class="bi bi-person-badge"></i> Fiche technicien</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body" id="technicienDetailsContent">
                <div class="text-center">Chargement...</div>
            </div>
        </div>
    </div>
</div>

<!-- Modal Recommandation et Évaluation -->
<div class="modal fade" id="recommandationModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title"><i class="bi bi-star"></i> Laisser une recommandation</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <form id="recommandationForm">
                    <input type="hidden" name="commande_id" id="recoCommandeId">
                    <input type="hidden" name="technicien_id" id="recoTechnicienId">
                    
                    <div class="mb-3">
                        <label class="form-label">Technicien</label>
                        <input type="text" class="form-control" id="recoTechnicienNom" readonly disabled>
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label">Votre note (1 à 5 étoiles) *</label>
                        <div class="star-rating">
                            <input type="radio" name="note" value="5" id="star5"><label for="star5"><i class="bi bi-star-fill"></i></label>
                            <input type="radio" name="note" value="4" id="star4"><label for="star4"><i class="bi bi-star-fill"></i></label>
                            <input type="radio" name="note" value="3" id="star3"><label for="star3"><i class="bi bi-star-fill"></i></label>
                            <input type="radio" name="note" value="2" id="star2"><label for="star2"><i class="bi bi-star-fill"></i></label>
                            <input type="radio" name="note" value="1" id="star1"><label for="star1"><i class="bi bi-star-fill"></i></label>
                        </div>
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label">Votre recommandation *</label>
                        <textarea class="form-control" name="texte" rows="4" placeholder="Décrivez votre expérience avec ce technicien..." required></textarea>
                    </div>
                    
                    <div class="alert alert-info small">
                        <i class="bi bi-info-circle"></i> Votre recommandation aidera d'autres clients à choisir leurs techniciens.
                    </div>
                </form>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Annuler</button>
                <button type="button" class="btn btn-primary-custom" id="submitRecommandationBtn">
                    <i class="bi bi-send"></i> Envoyer
                </button>
            </div>
        </div>
    </div>
</div>

<!-- Modal Engins -->
<div class="modal fade" id="enginsModal" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title"><i class="bi bi-tools"></i> Engins de la commande</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body" id="enginsContent">
                <div class="text-center">Chargement...</div>
            </div>
        </div>
    </div>
</div>

<!-- Modal Success -->
<div class="modal fade" id="successModal" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content text-center p-4" style="border-radius: 16px;">
            <div class="modal-body">
                <i class="bi bi-check-circle-fill text-success" style="font-size: 4rem;"></i>
                <h4 class="mt-3">Succès !</h4>
                <p>Votre commande a été ajoutée avec succès.</p>
                <button type="button" class="btn btn-primary-custom mt-3" data-bs-dismiss="modal">Voir mes commandes</button>
            </div>
        </div>
    </div>
</div>

<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script>
// Variables globales
let currentTechniciensData = <?= json_encode($techniciens) ?>;
let clientCodePostal = "<?= core::escape($client->code_postal_utilisateur) ?>";
let currentSpecialiteFilter = 0;

// ==================== FONCTIONS UTILITAIRES ====================
function showMessage(msg, type) {
    const alertClass = type === 'success' ? 'alert-success' : (type === 'error' ? 'alert-danger' : 'alert-info');
    const html = `<div class="alert ${alertClass} alert-dismissible fade show" role="alert">${msg}<button type="button" class="btn-close" data-bs-dismiss="alert"></button></div>`;
    $('#messagesArea').html(html);
    setTimeout(() => $('.alert').fadeOut(), 4000);
}

// ==================== GESTION DES ENGINS DYNAMIQUES ====================
let enginCounter = 1;

$('#hasEngins').change(function() {
    if($(this).is(':checked')) {
        $('#enginsContainer').show();
        $('#addEnginBtn').show();
    } else {
        $('#enginsContainer').hide();
        $('#addEnginBtn').hide();
    }
}).trigger('change');

$('#addEnginBtn').click(function() {
    const newIndex = enginCounter++;
    const newEnginHtml = `
        <div class="engin-row" data-index="${newIndex}">
            <button type="button" class="btn btn-sm btn-danger remove-engin">
                <i class="bi bi-trash"></i>
            </button>
            <div class="row">
                <div class="col-md-4 mb-2">
                    <label class="form-label">Marque</label>
                    <input type="text" class="form-control" name="marque[]" placeholder="Ex: Honda">
                </div>
                <div class="col-md-4 mb-2">
                    <label class="form-label">Modèle</label>
                    <input type="text" class="form-control" name="modele[]" placeholder="Ex: GX390">
                </div>
                <div class="col-md-4 mb-2">
                    <label class="form-label">Description de la panne</label>
                    <input type="text" class="form-control" name="observation[]" placeholder="Problème constaté">
                </div>
            </div>
        </div>
    `;
    $('#enginsContainer').append(newEnginHtml);
    updateRemoveButtons();
});

function updateRemoveButtons() {
    const rows = $('.engin-row');
    rows.each(function(index) {
        const removeBtn = $(this).find('.remove-engin');
        if(rows.length === 1) {
            removeBtn.hide();
        } else {
            removeBtn.show();
        }
    });
}

$(document).on('click', '.remove-engin', function() {
    $(this).closest('.engin-row').remove();
    updateRemoveButtons();
});

// ==================== SOUMISSION FORMULAIRES ====================
$('#commandeForm').submit(function(e) {
    e.preventDefault();
    const formData = $(this).serialize() + '&action=create_commande';
    $.post('client.php', formData, function(res) {
        if(res.success) {
            $('#commandeForm')[0].reset();
            $('#enginsContainer .engin-row:not(:first)').remove();
            enginCounter = 1;
            updateRemoveButtons();
            
            // Show custom modern modal instead of native alert
            $('#successModal').modal('show');
            $('#successModal').on('hidden.bs.modal', function () {
                window.location.hash = 'mesCommandes';
                location.reload();
            });
        } else {
            showMessage(res.message, 'error');
        }
    }, 'json');
});

$('#profileForm').submit(function(e) {
    e.preventDefault();
    $.post('client.php', $(this).serialize() + '&action=update_profile', function(res) {
        showMessage(res.message, res.success ? 'success' : 'error');
        if(res.success) setTimeout(() => location.reload(), 1500);
    }, 'json');
});

// ==================== VISUALISATION DES ENGINS D'UNE COMMANDE ====================
$('.btn-view-engins').click(function() {
    const commandeId = $(this).data('id');
    $('#enginsModal').modal('show');
    $('#enginsContent').html('<div class="text-center">Chargement...</div>');
    
    $.post('client.php', {action: 'get_commande_engins', commande_id: commandeId}, function(res) {
        if(res.success && res.engins) {
            if(res.engins.length === 0) {
                $('#enginsContent').html('<div class="text-center text-muted">Aucun engin enregistré pour cette commande</div>');
            } else {
                let html = '<div class="list-group">';
                res.engins.forEach(engin => {
                    const statutLabel = engin.statut_engin == 0 ? 'Hors service' : (engin.statut_engin == 1 ? 'Réparé' : 'En panne');
                    const statutClass = engin.statut_engin == 0 ? 'danger' : (engin.statut_engin == 1 ? 'success' : 'warning');
                    const etatLabel = engin.etat_engin == 1 ? 'En attente' : (engin.etat_engin == 2 ? 'En cours' : (engin.etat_engin == 3 ? 'Terminé' : 'Récupéré'));
                    const etatClass = engin.etat_engin == 1 ? 'secondary' : (engin.etat_engin == 2 ? 'primary' : (engin.etat_engin == 3 ? 'success' : 'info'));
                    
                    html += `
                        <div class="engin-detail">
                            <div class="d-flex justify-content-between align-items-start">
                                <div class="fw-bold">${engin.marque_engin || 'Non renseignée'} ${engin.modele_engin ? '- ' + engin.modele_engin : ''}</div>
                                <div>
                                    <span class="badge bg-${etatClass} me-1">${etatLabel}</span>
                                    <span class="badge bg-${statutClass}">${statutLabel}</span>
                                </div>
                            </div>
                            ${engin.serie_engin ? `<div><small class="text-muted">Série: ${engin.serie_engin}</small></div>` : ''}
                            ${engin.numero_serie_engin ? `<div><small class="text-muted">N° série: ${engin.numero_serie_engin}</small></div>` : ''}
                            ${engin.observation_client_engin ? `<div class="mt-2"><strong>Panne constatée:</strong> ${engin.observation_client_engin}</div>` : ''}
                            ${engin.diagnostiqueTechnicienEngin ? `<div class="mt-2"><strong>Diagnostic technicien:</strong> ${engin.diagnostiqueTechnicienEngin}</div>` : ''}
                            ${engin.rapport_intervention_engin ? `<div class="mt-2"><strong>Rapport d'intervention:</strong> ${engin.rapport_intervention_engin}</div>` : ''}
                            ${engin.date_recuperation_engin ? `<div class="mt-2"><small class="text-muted">Récupéré le: ${new Date(engin.date_recuperation_engin).toLocaleDateString()}</small></div>` : ''}
                        </div>
                    `;
                });
                html += '</div>';
                $('#enginsContent').html(html);
            }
        } else {
            $('#enginsContent').html('<div class="alert alert-danger">Erreur lors du chargement des engins</div>');
        }
    }, 'json');
});

// ==================== RECLAMATION ====================
$('.btn-reclamation').click(function() {
    const commandeId = $(this).data('id');
    const texte = prompt("Décrivez votre réclamation :");
    if(texte && texte.trim()) {
        $.post('client.php', {action: 'add_reclamation', commande_id: commandeId, texte: texte.trim()}, function(res) {
            showMessage(res.message, res.success ? 'success' : 'error');
            if(res.success) location.reload();
        }, 'json');
    }
});

// ==================== RECOMMANDATION ET ÉVALUATION ====================
$('.btn-recommandation').click(function() {
    const commandeId = $(this).data('id');
    const technicienId = $(this).data('tech-id');
    const technicienNom = $(this).data('tech-nom');
    
    $('#recoCommandeId').val(commandeId);
    $('#recoTechnicienId').val(technicienId);
    $('#recoTechnicienNom').val(technicienNom);
    
    $('#recommandationForm')[0].reset();
    $('input[name="note"]').prop('checked', false);
    
    $('#recommandationModal').modal('show');
});

$('#submitRecommandationBtn').click(function() {
    const commandeId = $('#recoCommandeId').val();
    const technicienId = $('#recoTechnicienId').val();
    const texte = $('textarea[name="texte"]').val().trim();
    const note = $('input[name="note"]:checked').val();
    
    if(!texte) {
        showMessage('Veuillez saisir votre recommandation', 'error');
        return;
    }
    
    if(!note) {
        showMessage('Veuillez attribuer une note (1 à 5 étoiles)', 'error');
        return;
    }
    
    $.post('client.php', {
        action: 'add_recommandation',
        commande_id: commandeId,
        technicien_id: technicienId,
        texte: texte,
        note: note
    }, function(res) {
        showMessage(res.message, res.success ? 'success' : 'error');
        if(res.success) {
            $('#recommandationModal').modal('hide');
            setTimeout(() => location.reload(), 1500);
        }
    }, 'json');
});

// ==================== RECOMMANDATIONS TECHNICIEN (visualisation) ====================
function viewRecommandations(technicienId) {
    $('#recommandationsModal').modal('show');
    $('#recommandationsContent').html('<div class="text-center">Chargement...</div>');
    
    $.post('client.php', {action: 'get_recommandations', technicien_id: technicienId}, function(res) {
        if(res.success && res.recommandations) {
            if(res.recommandations.length === 0) {
                $('#recommandationsContent').html('<div class="text-center text-muted">Aucune recommandation pour ce technicien</div>');
            } else {
                let html = '<div class="list-group">';
                res.recommandations.forEach(rec => {
                    html += `
                        <div class="list-group-item">
                            <div class="d-flex justify-content-between align-items-start">
                                <strong>${rec.prenom_utilisateur} ${rec.nom_utilisateur}</strong>
                                <small class="text-muted">${new Date(rec.date_saisie_recommandation).toLocaleDateString()}</small>
                            </div>
                            <p class="mt-2 mb-0">${rec.texte_recommandation}</p>
                        </div>
                    `;
                });
                html += '</div>';
                $('#recommandationsContent').html(html);
            }
        } else {
            $('#recommandationsContent').html('<div class="alert alert-danger">Erreur lors du chargement</div>');
        }
    }, 'json');
}

// ==================== FICHE TECHNICIEN ====================
function viewTechnicienDetails(technicienId) {
    $('#technicienModal').modal('show');
    $('#technicienDetailsContent').html('<div class="text-center">Chargement...</div>');
    
    $.post('client.php', {action: 'get_technicien_details', technicien_id: technicienId}, function(res) {
        if(res.success && res.technicien) {
            const t = res.technicien;
            let stars = '';
            const noteMoyenne = res.note_moyenne || 0;
            for(let i = 1; i <= 5; i++) {
                stars += `<i class="bi bi-star-fill ${i <= Math.round(noteMoyenne) ? 'text-warning' : 'text-secondary'}" style="opacity: ${i <= Math.round(noteMoyenne) ? '1' : '0.3'};"></i>`;
            }
            
            const html = `
                <div class="text-center mb-3">
                    <i class="bi bi-person-circle" style="font-size: 80px; color: #1e3c72;"></i>
                    <h4 class="mt-2">${t.prenom_utilisateur} ${t.nom_utilisateur}</h4>
                    <div class="badge-reco mb-2">
                        <i class="bi bi-chat-dots"></i> ${res.nb_recommandations} recommandation${res.nb_recommandations > 1 ? 's' : ''}
                        <br>
                        ${stars} (${res.note_moyenne || 0}/5 - ${res.total_notes} avis)
                    </div>
                </div>
                <hr>
                <table class="table table-borderless">
                    <tr><td><i class="bi bi-envelope"></i> Email</td><td>${t.email_utilisateur || '-'}</td></tr>
                    <tr><td><i class="bi bi-phone"></i> Mobile</td><td>${t.mobile_utilisateur || '-'}</td></tr>
                    <tr><td><i class="bi bi-geo-alt"></i> Code postal</td><td>${t.code_postal_utilisateur || '-'}</td></tr>
                    <tr><td><i class="bi bi-tag"></i> Spécialité</td><td>${t.libelle_specialite || 'Généraliste'}</td></tr>
                    <tr><td><i class="bi bi-buildings"></i> Adresse atelier</td><td>${t.adresse_technicien_utilisateur || '-'}</td></tr>
                    <tr><td><i class="bi bi-card-list"></i> Services</td><td>${(t.services_technicien_utilisateur || '').substring(0, 200) || 'Non renseignés'}</td></tr>
                </table>
            `;
            $('#technicienDetailsContent').html(html);
        } else {
            $('#technicienDetailsContent').html('<div class="alert alert-danger">Technicien non trouvé</div>');
        }
    }, 'json');
}

// ==================== COMMANDER DIRECTEMENT UN TECHNICIEN ====================
function orderTechnician(technicienId, technicienNom) {
    const newTab = new bootstrap.Tab(document.querySelector('#myTab button[data-bs-target="#nouvelle"]'));
    newTab.show();
    $('#technicien_select').val(technicienId);
    showMessage(`Commande pour le technicien ${technicienNom} pré-sélectionné`, 'info');
    $('html, body').animate({ scrollTop: $('#nouvelle').offset().top - 100 }, 500);
}

// ==================== FONCTIONS DE TRI ====================
function sortByNote(techniciens) {
    return [...techniciens].sort((a, b) => (b.note_moyenne || 0) - (a.note_moyenne || 0));
}

function sortByRecommandations(techniciens) {
    return [...techniciens].sort((a, b) => b.nb_recommandations - a.nb_recommandations);
}

function sortByAlphabetical(techniciens) {
    return [...techniciens].sort((a, b) => {
        const nameA = (a.prenom_utilisateur + ' ' + a.nom_utilisateur).toLowerCase();
        const nameB = (b.prenom_utilisateur + ' ' + b.nom_utilisateur).toLowerCase();
        return nameA.localeCompare(nameB);
    });
}

function sortByPostalCode(techniciens) {
    if(!clientCodePostal) {
        showMessage("Veuillez renseigner votre code postal dans votre profil pour utiliser ce tri", "warning");
        return techniciens;
    }
    return [...techniciens].sort((a, b) => {
        const cpA = a.code_postal_utilisateur || '';
        const cpB = b.code_postal_utilisateur || '';
        const distanceA = cpA ? Math.abs(parseInt(cpA) - parseInt(clientCodePostal)) : 999999;
        const distanceB = cpB ? Math.abs(parseInt(cpB) - parseInt(clientCodePostal)) : 999999;
        return distanceA - distanceB;
    });
}

function renderTechniciensList(techniciens) {
    if(techniciens.length === 0) {
        $('#techniciensList').html('<div class="alert alert-info">Aucun technicien trouvé pour cette spécialité</div>');
        return;
    }
    
    let html = '';
    techniciens.forEach(tech => {
        let stars = '';
        const noteMoyenne = tech.note_moyenne || 0;
        for(let i = 1; i <= 5; i++) {
            stars += `<i class="bi bi-star-fill ${i <= Math.round(noteMoyenne) ? 'text-warning' : 'text-secondary'}" style="opacity: ${i <= Math.round(noteMoyenne) ? '1' : '0.3'}; font-size: 0.8rem;"></i>`;
        }
        
        html += `
            <div class="card technicien-card mb-3" 
                 data-id="${tech.id_utilisateur}"
                 data-nom="${escapeHtml(tech.nom_utilisateur)}"
                 data-prenom="${escapeHtml(tech.prenom_utilisateur)}"
                 data-code-postal="${escapeHtml(tech.code_postal_utilisateur)}"
                 data-recommandations="${tech.nb_recommandations}"
                 data-note-moyenne="${tech.note_moyenne || 0}">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-start flex-wrap">
                        <div>
                            <h5 class="card-title mb-1">
                                ${escapeHtml(tech.prenom_utilisateur + ' ' + tech.nom_utilisateur)}
                            </h5>
                            ${tech.libelle_specialite ? `<span class="badge bg-secondary">${escapeHtml(tech.libelle_specialite)}</span>` : ''}
                            <p class="text-muted small mt-2 mb-0">
                                <i class="bi bi-geo-alt"></i> Code postal : ${escapeHtml(tech.code_postal_utilisateur || 'Non renseigné')}
                            </p>
                        </div>
                        <div class="text-end">
                            <div class="badge-reco mb-2">
                                ${noteMoyenne > 0 ? `<div>${stars} (${noteMoyenne}/5)</div>` : '<div class="text-muted small">Pas encore évalué</div>'}
                                <div class="mt-1"><i class="bi bi-chat-dots"></i> ${tech.nb_recommandations} recommandation${tech.nb_recommandations > 1 ? 's' : ''}</div>
                            </div>
                            <div>
                                <button class="btn btn-sm btn-outline-primary-custom btn-view-recos" data-id="${tech.id_utilisateur}">
                                    <i class="bi bi-chat"></i> Recos
                                </button>
                                <button class="btn btn-sm btn-outline-primary btn-view-details" data-id="${tech.id_utilisateur}">
                                    <i class="bi bi-eye"></i> Fiche
                                </button>
                                <button class="btn btn-sm btn-primary-custom btn-order-technician" data-id="${tech.id_utilisateur}">
                                    <i class="bi bi-cart-plus"></i> Commander
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        `;
    });
    $('#techniciensList').html(html);
    
    $('.btn-view-recos').click(function() {
        viewRecommandations($(this).data('id'));
    });
    
    $('.btn-view-details').click(function() {
        viewTechnicienDetails($(this).data('id'));
    });
    
    $('.btn-order-technician').click(function() {
        const id = $(this).data('id');
        const nom = $(this).closest('.card-body').find('.card-title').text();
        orderTechnician(id, nom);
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

// ==================== CHARGEMENT DES TECHNICIENS AVEC FILTRE ====================
function loadTechniciens(specialiteId = 0) {
    $('#techniciensList').html('<div class="text-center py-4"><div class="spinner-border text-primary" role="status"><span class="visually-hidden">Chargement...</span></div></div>');
    
    $.post('client.php', {action: 'get_techniciens_by_specialite', specialite_id: specialiteId}, function(res) {
        if(res.success && res.techniciens) {
            currentTechniciensData = res.techniciens;
            
            // Appliquer le tri actif
            const activeSort = $('.sort-btn.active').data('sort');
            let sortedTechniciens = [...currentTechniciensData];
            
            switch(activeSort) {
                case 'note':
                    sortedTechniciens = sortByNote(sortedTechniciens);
                    break;
                case 'recos':
                    sortedTechniciens = sortByRecommandations(sortedTechniciens);
                    break;
                case 'alpha':
                    sortedTechniciens = sortByAlphabetical(sortedTechniciens);
                    break;
                case 'postal':
                    sortedTechniciens = sortByPostalCode(sortedTechniciens);
                    break;
                default:
                    sortedTechniciens = sortByNote(sortedTechniciens);
            }
            
            renderTechniciensList(sortedTechniciens);
        } else {
            $('#techniciensList').html('<div class="alert alert-danger">Erreur lors du chargement des techniciens</div>');
        }
    }, 'json');
}

// ==================== GESTION DES BOUTONS DE TRI ====================
$('.sort-btn').click(function() {
    $('.sort-btn').removeClass('active');
    $(this).addClass('active');
    
    const sortType = $(this).data('sort');
    let sortedTechniciens = [...currentTechniciensData];
    
    switch(sortType) {
        case 'note':
            sortedTechniciens = sortByNote(sortedTechniciens);
            break;
        case 'recos':
            sortedTechniciens = sortByRecommandations(sortedTechniciens);
            break;
        case 'alpha':
            sortedTechniciens = sortByAlphabetical(sortedTechniciens);
            break;
        case 'postal':
            sortedTechniciens = sortByPostalCode(sortedTechniciens);
            break;
    }
    
    renderTechniciensList(sortedTechniciens);
});

// ==================== GESTION DES FILTRES PAR SPÉCIALITÉ ====================
$('.specialite-filter').click(function() {
    $('.specialite-filter').removeClass('active');
    $(this).addClass('active');
    
    const specialiteId = $(this).data('specialite');
    currentSpecialiteFilter = specialiteId;
    loadTechniciens(specialiteId);
});

// ==================== FILTRE TECHNICIEN FORMULAIRE COMMANDE ====================
$('#filter_specialite_form').change(function() {
    const spec = $(this).val();
    $('#technicien_select option').each(function() {
        if ($(this).val() === '') {
            $(this).prop('hidden', false).prop('disabled', false);
            return;
        }
        if (spec === '' || $(this).data('specialite') == spec) {
            $(this).prop('hidden', false).prop('disabled', false);
        } else {
            $(this).prop('hidden', true).prop('disabled', true);
        }
    });
    $('#technicien_select').val(''); // Reset selection when filter changes
});

// ==================== INITIALISATION ====================
$(document).ready(function() {
    updateRemoveButtons();
    loadTechniciens(0);
    
    // Open correct tab if hash is present in URL
    if(window.location.hash) {
        const tabEl = document.querySelector('button[data-bs-target="' + window.location.hash + '"]');
        if(tabEl) {
            const targetTab = new bootstrap.Tab(tabEl);
            targetTab.show();
        }
    }
});
</script>
</body>
</html>