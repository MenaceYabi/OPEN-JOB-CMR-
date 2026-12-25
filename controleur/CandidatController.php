<?php


function afficherDashboardCandidat(): void
{
    exigerRole('CANDIDAT');

    require_once __DIR__ . '/../vues/candidat/dashboard.php';
}

declare(strict_types=1);

/**
 * Contrôleur du dashboard candidat — OPEN JOB CMR
 * S'appuie sur exigerRole('CANDIDAT'), $connexion (PDO) et $_SESSION['utilisateur_id'].
 */
class CandidatController
{
    private const SECTIONS = [
        'vue_ensemble' => 'Vue d\'ensemble',
        'mon_profil'     => 'Mon profil',
        'offres'         => 'Offres d\'emploi',
        'candidatures'   => 'Mes candidatures',
        'favoris'        => 'Mes favoris',
        'notifications'  => 'Notifications',
        'mon_cv'         => 'Mon CV',
        'parametres'     => 'Paramètres',
    ];

    public function dashboard(): void
    {
        if (session_status() !== PHP_SESSION_ACTIVE) {
            session_start();
        }

        if (function_exists('exigerRole')) {
            exigerRole('CANDIDAT');
        } elseif (empty($_SESSION['utilisateur_id']) || ($_SESSION['role'] ?? '') !== 'CANDIDAT') {
            header('Location: index.php?page=connexion');
            exit;
        }

        $utilisateurId = (int) $_SESSION['utilisateur_id'];

        require_once __DIR__ . '/../config/database.php';
        /** @var PDO $connexion */
        if (!isset($connexion) || !($connexion instanceof PDO)) {
            http_response_code(500);
            exit('Connexion PDO indisponible.');
        }

        if (empty($_SESSION['csrf_token'])) {
            $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
        }

        $sectionActive = (string) ($_GET['section'] ?? 'vue_ensemble');
        if (!array_key_exists($sectionActive, self::SECTIONS)) {
            $sectionActive = 'vue_ensemble';
        }

        $candidat = $this->chargerProfilCandidat($connexion, $utilisateurId);
        if (empty($candidat)) {
            header('Location: index.php?page=connexion');
            exit;
        }

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $flash = $this->traiterPost($connexion, $utilisateurId, $candidat, $sectionActive);
            $_SESSION['candidat_flash'] = $flash;

            $redirectionSection = !empty($_POST['redirect_section']) && array_key_exists((string) $_POST['redirect_section'], self::SECTIONS)
                ? (string) $_POST['redirect_section']
                : $sectionActive;

            header('Location: index.php?page=candidat_dashboard&section=' . urlencode($redirectionSection));
            exit;
        }

        $flash = $_SESSION['candidat_flash'] ?? null;
        unset($_SESSION['candidat_flash']);

        $candidatId = !empty($candidat['candidat_id']) ? (int) $candidat['candidat_id'] : 0;
        $completionProfil = $this->calculerCompletion($candidat);

        $stats = [
            'total_candidatures' => 0,
            'en_attente'         => 0,
            'acceptees'          => 0,
            'favoris'            => 0,
            'non_lues'           => 0,
        ];
        $candidatures = [];
        $favoris = [];
        $favorisIds = [];
        $notifications = [];
        $offres = [];

        if ($candidatId > 0 && $this->tableExiste($connexion, 'candidatures')) {
            $stStats = $connexion->prepare(
                'SELECT
                    COUNT(*) AS total,
                    COALESCE(SUM(CASE WHEN statut = "EN_ATTENTE" THEN 1 ELSE 0 END), 0) AS en_attente,
                    COALESCE(SUM(CASE WHEN statut = "ACCEPTEE" THEN 1 ELSE 0 END), 0) AS acceptees
                 FROM candidatures
                 WHERE candidat_id = :candidat_id'
            );
            $stStats->execute([':candidat_id' => $candidatId]);
            $rowStats = $stStats->fetch(PDO::FETCH_ASSOC) ?: [];
            $stats['total_candidatures'] = (int) ($rowStats['total'] ?? 0);
            $stats['en_attente']         = (int) ($rowStats['en_attente'] ?? 0);
            $stats['acceptees']          = (int) ($rowStats['acceptees'] ?? 0);

            if ($this->tableExiste($connexion, 'offres')) {
                $stCand = $connexion->prepare(
                    'SELECT ca.id, ca.offre_id, ca.statut, ca.date_candidature,
                            o.titre, o.entreprise_nom, o.ville, o.type_contrat
                     FROM candidatures ca
                     INNER JOIN offres o ON o.id = ca.offre_id
                     WHERE ca.candidat_id = :candidat_id
                     ORDER BY ca.date_candidature DESC'
                );
                $stCand->execute([':candidat_id' => $candidatId]);
                $candidatures = $stCand->fetchAll(PDO::FETCH_ASSOC) ?: [];
            }
        }

        if ($candidatId > 0 && $this->tableExiste($connexion, 'favoris') && $this->tableExiste($connexion, 'offres')) {
            $stFav = $connexion->prepare(
                'SELECT f.id AS favori_id, f.offre_id, f.date_ajout,
                        o.titre, o.entreprise_nom, o.ville, o.domaine, o.type_contrat
                 FROM favoris f
                 INNER JOIN offres o ON o.id = f.offre_id
                 WHERE f.candidat_id = :candidat_id
                 ORDER BY f.date_ajout DESC'
            );
            $stFav->execute([':candidat_id' => $candidatId]);
            $favoris = $stFav->fetchAll(PDO::FETCH_ASSOC) ?: [];
            $stats['favoris'] = count($favoris);
            foreach ($favoris as $fav) {
                $favorisIds[] = (int) $fav['offre_id'];
            }
        }

        if ($this->tableExiste($connexion, 'notifications')) {
            $stNotif = $connexion->prepare(
                'SELECT id, titre, message, est_lue, date_creation
                 FROM notifications
                 WHERE utilisateur_id = :utilisateur_id
                 ORDER BY date_creation DESC
                 LIMIT 40'
            );
            $stNotif->execute([':utilisateur_id' => $utilisateurId]);
            $notifications = $stNotif->fetchAll(PDO::FETCH_ASSOC) ?: [];
            foreach ($notifications as $notif) {
                if ((int) ($notif['est_lue'] ?? 0) === 0) {
                    $stats['non_lues']++;
                }
            }
        }

        $filtres = [
            'q'            => trim((string) ($_GET['q'] ?? '')),
            'ville'        => trim((string) ($_GET['ville'] ?? '')),
            'domaine'      => trim((string) ($_GET['domaine'] ?? '')),
            'type_contrat' => trim((string) ($_GET['type_contrat'] ?? '')),
        ];

        if ($this->tableExiste($connexion, 'offres')) {
            $sql = 'SELECT id, titre, entreprise_nom, ville, domaine, type_contrat, date_publication
                    FROM offres
                    WHERE statut = "PUBLIEE"';
            $params = [];

            if ($filtres['q'] !== '') {
                $sql .= ' AND (titre LIKE :q OR entreprise_nom LIKE :q OR description LIKE :q)';
                $params[':q'] = '%' . $filtres['q'] . '%';
            }
            if ($filtres['ville'] !== '') {
                $sql .= ' AND ville = :ville';
                $params[':ville'] = $filtres['ville'];
            }
            if ($filtres['domaine'] !== '') {
                $sql .= ' AND domaine = :domaine';
                $params[':domaine'] = $filtres['domaine'];
            }
            if ($filtres['type_contrat'] !== '') {
                $sql .= ' AND type_contrat = :type_contrat';
                $params[':type_contrat'] = $filtres['type_contrat'];
            }

            $sql .= ' ORDER BY date_publication DESC LIMIT 40';
            $stOffres = $connexion->prepare($sql);
            $stOffres->execute($params);
            $offres = $stOffres->fetchAll(PDO::FETCH_ASSOC) ?: [];
        }

        $menuDashboard = [
            ['key' => 'vue_ensemble', 'label' => 'Vue d\'ensemble',  'icon' => 'bi-grid-1x2',       'badge' => 0],
            ['key' => 'mon_profil',     'label' => 'Mon profil',      'icon' => 'bi-person',         'badge' => 0],
            ['key' => 'offres',         'label' => 'Offres d\'emploi',  'icon' => 'bi-briefcase',      'badge' => 0],
            ['key' => 'candidatures',   'label' => 'Mes candidatures','icon' => 'bi-file-earmark-check', 'badge' => 0],
            ['key' => 'favoris',        'label' => 'Mes favoris',     'icon' => 'bi-bookmark-heart', 'badge' => $stats['favoris']],
            ['key' => 'notifications',  'label' => 'Notifications',   'icon' => 'bi-bell',           'badge' => $stats['non_lues']],
            ['key' => 'mon_cv',         'label' => 'Mon CV',          'icon' => 'bi-file-earmark-pdf','badge' => 0],
            ['key' => 'parametres',     'label' => 'Paramètres',      'icon' => 'bi-gear',           'badge' => 0],
        ];

        $titreSection = self::SECTIONS[$sectionActive];
        $csrfToken = (string) $_SESSION['csrf_token'];
        $dashboardCss = 'assets/css/candidat_dashboard.css';

        require_once __DIR__ . '/../vues/candidat/dashboard.php';
    }

    private function chargerProfilCandidat(PDO $connexion, int $utilisateurId): array
    {
        $stmt = $connexion->prepare(
            'SELECT
                u.id AS utilisateur_id,
                u.email,
                u.role,
                u.statut,
                u.date_creation,
                c.id AS candidat_id,
                c.nom,
                c.prenom,
                c.telephone,
                c.ville,
                c.titre_professionnel,
                c.domaine,
                c.niveau_etude,
                c.biographie,
                c.cv_path,
                c.photo_path,
                c.linkedin_url,
                c.portfolio_url
             FROM utilisateurs u
             LEFT JOIN candidats c ON c.utilisateur_id = u.id
             WHERE u.id = :utilisateur_id
               AND u.role = "CANDIDAT"
             LIMIT 1'
        );
        $stmt->execute([':utilisateur_id' => $utilisateurId]);
        return $stmt->fetch(PDO::FETCH_ASSOC) ?: [];
    }

    private function traiterPost(PDO $connexion, int $utilisateurId, array $candidat, string $sectionActive): array
    {
        $token = (string) ($_POST['csrf_token'] ?? '');
        if (!hash_equals((string) ($_SESSION['csrf_token'] ?? ''), $token)) {
            return ['type' => 'error', 'message' => 'Jeton de sécurité invalide.'];
        }

        $action = (string) ($_POST['action'] ?? '');
        $candidatId = !empty($candidat['candidat_id']) ? (int) $candidat['candidat_id'] : 0;

        if ($action === 'update_profil') {
            $nom = trim((string) ($_POST['nom'] ?? ''));
            $prenom = trim((string) ($_POST['prenom'] ?? ''));
            if ($nom === '' || $prenom === '') {
                return ['type' => 'error', 'message' => 'Le nom et le prénom sont obligatoires.'];
            }

            $params = [
                ':utilisateur_id'      => $utilisateurId,
                ':nom'                 => $nom,
                ':prenom'              => $prenom,
                ':telephone'           => trim((string) ($_POST['telephone'] ?? '')),
                ':ville'               => trim((string) ($_POST['ville'] ?? '')),
                ':titre_professionnel' => trim((string) ($_POST['titre_professionnel'] ?? '')),
                ':domaine'             => trim((string) ($_POST['domaine'] ?? '')),
                ':niveau_etude'        => trim((string) ($_POST['niveau_etude'] ?? '')),
                ':biographie'          => trim((string) ($_POST['biographie'] ?? '')),
                ':linkedin_url'        => trim((string) ($_POST['linkedin_url'] ?? '')),
                ':portfolio_url'       => trim((string) ($_POST['portfolio_url'] ?? '')),
            ];

            if ($candidatId > 0) {
                $stmt = $connexion->prepare(
                    'UPDATE candidats SET
                        nom = :nom, prenom = :prenom, telephone = :telephone, ville = :ville,
                        titre_professionnel = :titre_professionnel, domaine = :domaine,
                        niveau_etude = :niveau_etude, biographie = :biographie,
                        linkedin_url = :linkedin_url, portfolio_url = :portfolio_url
                     WHERE utilisateur_id = :utilisateur_id'
                );
            } else {
                $stmt = $connexion->prepare(
                    'INSERT INTO candidats (
                        utilisateur_id, nom, prenom, telephone, ville, titre_professionnel,
                        domaine, niveau_etude, biographie, linkedin_url, portfolio_url
                    ) VALUES (
                        :utilisateur_id, :nom, :prenom, :telephone, :ville, :titre_professionnel,
                        :domaine, :niveau_etude, :biographie, :linkedin_url, :portfolio_url
                    )'
                );
            }
            $stmt->execute($params);

            // Photo de profil optionnelle depuis Mon profil
            if (!empty($_FILES['photo_profil']['name'])) {
                $upload = $this->enregistrerFichier(
                    $_FILES['photo_profil'],
                    ['jpg' => 'image/jpeg', 'jpeg' => 'image/jpeg', 'png' => 'image/png', 'webp' => 'image/webp'],
                    2 * 1024 * 1024,
                    'assets/uploads/photos'
                );
                if (!$upload['ok']) {
                    return ['type' => 'error', 'message' => $upload['message']];
                }
                $stPhoto = $connexion->prepare('UPDATE candidats SET photo_path = :path WHERE utilisateur_id = :uid');
                $stPhoto->execute([':path' => $upload['path'], ':uid' => $utilisateurId]);
            }

            return ['type' => 'success', 'message' => 'Profil enregistré avec succès.'];
        }

        if ($action === 'update_cv') {
            if (empty($_FILES['cv']['name'])) {
                return ['type' => 'error', 'message' => 'Veuillez sélectionner un fichier CV.'];
            }
            $upload = $this->enregistrerFichier(
                $_FILES['cv'],
                [
                    'pdf'  => 'application/pdf',
                    'doc'  => 'application/msword',
                    'docx' => 'application/vnd.openxmlformats-officedocument.wordprocessingml.document',
                ],
                5 * 1024 * 1024,
                'assets/uploads/cv'
            );
            if (!$upload['ok']) {
                return ['type' => 'error', 'message' => $upload['message']];
            }
            if ($candidatId <= 0) {
                $stIns = $connexion->prepare('INSERT INTO candidats (utilisateur_id, cv_path) VALUES (:uid, :path)');
                $stIns->execute([':uid' => $utilisateurId, ':path' => $upload['path']]);
            } else {
                $stUpd = $connexion->prepare('UPDATE candidats SET cv_path = :path WHERE utilisateur_id = :uid');
                $stUpd->execute([':path' => $upload['path'], ':uid' => $utilisateurId]);
            }
            return ['type' => 'success', 'message' => 'Votre CV a été mis à jour.'];
        }

        if ($action === 'toggle_favori' && $candidatId > 0 && $this->tableExiste($connexion, 'favoris')) {
            $offreId = (int) ($_POST['offre_id'] ?? 0);
            if ($offreId > 0) {
                $stCheck = $connexion->prepare('SELECT id FROM favoris WHERE candidat_id = :cid AND offre_id = :oid LIMIT 1');
                $stCheck->execute([':cid' => $candidatId, ':oid' => $offreId]);
                $existingId = $stCheck->fetchColumn();
                if ($existingId) {
                    $connexion->prepare('DELETE FROM favoris WHERE id = :id')->execute([':id' => (int) $existingId]);
                    return ['type' => 'success', 'message' => 'Offre retirée des favoris.'];
                }
                $connexion->prepare('INSERT INTO favoris (candidat_id, offre_id) VALUES (:cid, :oid)')->execute([
                    ':cid' => $candidatId,
                    ':oid' => $offreId,
                ]);
                return ['type' => 'success', 'message' => 'Offre ajoutée aux favoris.'];
            }
        }

        if ($action === 'postuler' && $candidatId > 0 && $this->tableExiste($connexion, 'candidatures')) {
            $offreId = (int) ($_POST['offre_id'] ?? 0);
            if ($offreId > 0) {
                $stCheck = $connexion->prepare('SELECT id FROM candidatures WHERE candidat_id = :cid AND offre_id = :oid LIMIT 1');
                $stCheck->execute([':cid' => $candidatId, ':oid' => $offreId]);
                if ($stCheck->fetchColumn()) {
                    return ['type' => 'error', 'message' => 'Vous avez déjà postulé à cette offre.'];
                }
                $connexion->prepare(
                    'INSERT INTO candidatures (offre_id, candidat_id, statut) VALUES (:oid, :cid, "EN_ATTENTE")'
                )->execute([':oid' => $offreId, ':cid' => $candidatId]);
                return ['type' => 'success', 'message' => 'Candidature envoyée avec succès.'];
            }
        }

        if ($action === 'marquer_notification_lue' && $this->tableExiste($connexion, 'notifications')) {
            $notifId = (int) ($_POST['notification_id'] ?? 0);
            if ($notifId > 0) {
                $connexion->prepare('UPDATE notifications SET est_lue = 1 WHERE id = :id AND utilisateur_id = :uid')
                    ->execute([':id' => $notifId, ':uid' => $utilisateurId]);
            }
            return ['type' => 'success', 'message' => 'Notification marquée comme lue.'];
        }

        if ($action === 'tout_marquer_lu' && $this->tableExiste($connexion, 'notifications')) {
            $connexion->prepare('UPDATE notifications SET est_lue = 1 WHERE utilisateur_id = :uid')
                ->execute([':uid' => $utilisateurId]);
            return ['type' => 'success', 'message' => 'Toutes les notifications sont marquées comme lues.'];
        }

        if ($action === 'update_email') {
            $email = filter_var(trim((string) ($_POST['email'] ?? '')), FILTER_VALIDATE_EMAIL);
            if (!$email) {
                return ['type' => 'error', 'message' => 'Adresse e-mail invalide.'];
            }
            $stDup = $connexion->prepare('SELECT id FROM utilisateurs WHERE email = :email AND id <> :id LIMIT 1');
            $stDup->execute([':email' => $email, ':id' => $utilisateurId]);
            if ($stDup->fetchColumn()) {
                return ['type' => 'error', 'message' => 'Cette adresse e-mail est déjà utilisée.'];
            }
            $connexion->prepare('UPDATE utilisateurs SET email = :email WHERE id = :id')
                ->execute([':email' => $email, ':id' => $utilisateurId]);
            $_SESSION['email'] = $email;
            return ['type' => 'success', 'message' => 'Adresse e-mail mise à jour.'];
        }

        if ($action === 'update_password') {
            $actuel = (string) ($_POST['mot_de_passe_actuel'] ?? '');
            $nouveau = (string) ($_POST['nouveau_mot_de_passe'] ?? '');
            $confirmation = (string) ($_POST['confirmation_mot_de_passe'] ?? '');

            if (strlen($nouveau) < 8 || $nouveau !== $confirmation) {
                return ['type' => 'error', 'message' => 'Mot de passe invalide ou confirmation différente (8 caractères min.).'];
            }

            $stPass = $connexion->prepare('SELECT mot_de_passe FROM utilisateurs WHERE id = :id LIMIT 1');
            $stPass->execute([':id' => $utilisateurId]);
            $hash = (string) $stPass->fetchColumn();
            if ($hash === '' || !password_verify($actuel, $hash)) {
                return ['type' => 'error', 'message' => 'Mot de passe actuel incorrect.'];
            }

            $connexion->prepare('UPDATE utilisateurs SET mot_de_passe = :hash WHERE id = :id')
                ->execute([':hash' => password_hash($nouveau, PASSWORD_DEFAULT), ':id' => $utilisateurId]);
            return ['type' => 'success', 'message' => 'Mot de passe modifié avec succès.'];
        }

        return ['type' => 'error', 'message' => 'Action non reconnue ou profil incomplet.'];
    }

    private function enregistrerFichier(array $file, array $allowedExtMime, int $maxBytes, string $relativeDir): array
    {
        if (($file['error'] ?? UPLOAD_ERR_NO_FILE) !== UPLOAD_ERR_OK) {
            return ['ok' => false, 'message' => 'Erreur lors du téléversement du fichier.'];
        }
        if ((int) ($file['size'] ?? 0) > $maxBytes) {
            return ['ok' => false, 'message' => 'Fichier trop volumineux.'];
        }
        $ext = strtolower(pathinfo((string) ($file['name'] ?? ''), PATHINFO_EXTENSION));
        if (!array_key_exists($ext, $allowedExtMime)) {
            return ['ok' => false, 'message' => 'Format de fichier non autorisé.'];
        }

        $targetDir = __DIR__ . '/../' . trim($relativeDir, '/');
        if (!is_dir($targetDir) && !mkdir($targetDir, 0755, true) && !is_dir($targetDir)) {
            return ['ok' => false, 'message' => 'Impossible de créer le dossier de destination.'];
        }

        $nomFichier = bin2hex(random_bytes(16)) . '.' . $ext;
        $destination = $targetDir . '/' . $nomFichier;

        if (!move_uploaded_file((string) $file['tmp_name'], $destination)) {
            return ['ok' => false, 'message' => 'Échec de l\'enregistrement du fichier.'];
        }

        return ['ok' => true, 'path' => trim($relativeDir, '/') . '/' . $nomFichier];
    }

    private function calculerCompletion(array $candidat): int
    {
        $champs = [
            'nom', 'prenom', 'telephone', 'ville', 'titre_professionnel',
            'domaine', 'niveau_etude', 'biographie', 'cv_path', 'photo_path',
        ];
        $remplis = 0;
        foreach ($champs as $champ) {
            if (!empty(trim((string) ($candidat[$champ] ?? '')))) {
                $remplis++;
            }
        }
        return (int) round(($remplis / count($champs)) * 100);
    }

    private function tableExiste(PDO $connexion, string $table): bool
    {
        $stmt = $connexion->prepare(
            'SELECT COUNT(*) FROM information_schema.tables WHERE table_schema = DATABASE() AND table_name = :table'
        );
        $stmt->execute([':table' => $table]);
        return (int) $stmt->fetchColumn() > 0;
    }
}

?>