<?php session_start(); ob_start();

require_once('../core_library.php'); 

core_library::checkAccessAuthorization(0);

try
{
    $html = '';
    $account = null;
    $id = (isset($_POST['id'])) ? $_POST['id'] : core_library::throwException(core_library::$MESSAGES->ERR101_missing_id);
    
    $pdo = core_library::generatePDO();
    $stmt = $pdo->prepare(core_library::$SQL->user_consult_data);
    $stmt->bindParam(':lgn', $id);
    $stmt->execute();

    $account = (isset($stmt) && $stmt !== false && $stmt->rowCount() > 0) ? $stmt->fetchObject() : null;

    if(isset($account)) 
    {
        $html = '
            <div class="tab-pane fade show active">
                <form method="post" action="core/utilisateur/modify.php">
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Nom *</label>
                            <input type="text" class="form-control" name="nom" value="' . $account->nom_utilisateur . '" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Prénom *</label>
                            <input type="text" class="form-control" name="prenom" value="' . $account->prenom_utilisateur . '" required>
                        </div>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Email *</label>
                        <input type="email" class="form-control" name="email" value="' . $account->email_utilisateur . '" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Téléphone *</label>
                        <input type="tel" class="form-control" name="mobile" value="' . $account->mobile_utilisateur . '" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Code postal</label>
                        <input type="text" class="form-control" name="codePostal" value="' . $account->code_postal_utilisateur . '" >
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Nouveau mot de passe *</label>
                        <input type="password" class="form-control" name="password" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Confirmer le nouveau mot de passe *</label>
                        <input type="password" class="form-control" name="confirm" required>
                    </div>
                    <button type="submit" class="btn btn-primary w-100">
                        <i class="fas fa-save"></i> Sauvegarder
                    </button>
                </form>
            </div>';
    }
    else
    {
        core_library::throwException(core_library::$MESSAGES->ERR102_missing_account);
    }
} 
catch (Exception $exception)
{
    header("location: ../../404.html");
}