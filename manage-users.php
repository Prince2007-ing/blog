<?php
// Démarrer la session au tout début
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Vérifier si l'utilisateur est connecté et est administrateur
if(!isset($_SESSION['user_id']) || !$_SESSION['is_admin']) {
    header("Location: login.php");
    exit();
}

// Inclure la base de données
include 'config/database.php';

// Récupérer tous les utilisateurs
try {
    $users = $pdo->query("SELECT * FROM users ORDER BY created_at DESC")->fetchAll(PDO::FETCH_ASSOC);
} catch(PDOException $e) {
    die("Erreur: " . $e->getMessage());
}

// Gérer la promotion/démotion d'utilisateur
if(isset($_GET['toggle_admin']) && isset($_GET['user_id'])) {
    $user_id = intval($_GET['user_id']);
    
    // Empêcher l'auto-modification
    if($user_id != $_SESSION['user_id']) {
        try {
            // Récupérer le statut actuel de l'utilisateur
            $stmt = $pdo->prepare("SELECT is_admin FROM users WHERE id = ?");
            $stmt->execute([$user_id]);
            $current_status = $stmt->fetch(PDO::FETCH_ASSOC);
            
            if($current_status) {
                $new_status = $current_status['is_admin'] ? 0 : 1;
                
                // Mettre à jour le statut
                $stmt = $pdo->prepare("UPDATE users SET is_admin = ? WHERE id = ?");
                $stmt->execute([$new_status, $user_id]);
                
                $action = $new_status ? "promu" : "rétrogradé";
                $success = "Utilisateur $action avec succès!";
                
                header("Location: manage-users.php?success=" . urlencode($success));
                exit();
            }
        } catch(PDOException $e) {
            $error = "Erreur: " . $e->getMessage();
        }
    } else {
        $error = "Vous ne pouvez pas modifier votre propre statut administrateur.";
    }
}

// Gérer la suppression d'utilisateur
if(isset($_GET['delete']) && isset($_GET['user_id'])) {
    $user_id = intval($_GET['user_id']);
    
    // Empêcher l'auto-suppression
    if($user_id != $_SESSION['user_id']) {
        try {
            $stmt = $pdo->prepare("DELETE FROM users WHERE id = ?");
            $stmt->execute([$user_id]);
            
            $success = "Utilisateur supprimé avec succès!";
            header("Location: manage-users.php?success=" . urlencode($success));
            exit();
        } catch(PDOException $e) {
            $error = "Erreur: " . $e->getMessage();
        }
    } else {
        $error = "Vous ne pouvez pas supprimer votre propre compte.";
    }
}

// Afficher les messages de succès ou d'erreur
if(isset($_GET['success'])) {
    $success = $_GET['success'];
}

// Maintenant inclure le header après le traitement PHP
include 'includes/header.php'; 
?>
<?php include 'includes/sidebar.php' ;?>
<div class="col-md-9 col-lg-10">
    <div class="row">
        <div class="col-12">
            <div class="card shadow">
                <div class="card-header bg-success text-white text-center">
                    <h3 class="mb-0">Gestion des utilisateurs</h3>
                </div>
                <div class="card-body">
                    <?php if(isset($error)): ?>
                    <div class="alert alert-danger"><?php echo $error; ?></div>
                    <?php endif; ?>
                    
                    <?php if(isset($success)): ?>
                    <div class="alert alert-success"><?php echo $success; ?></div>
                    <?php endif; ?>
                    
                    <div class="table-responsive">
                        <table class="table table-striped">
                            <thead>
                                <tr>
                                    <th>ID</th>
                                    <th>Nom d'utilisateur</th>
                                    <th>Email</th>
                                    <th>Administrateur</th>
                                    <th>Date d'inscription</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach($users as $user): ?>
                                <tr>
                                    <td><?= $user['id'] ?></td>
                                    <td><?= htmlspecialchars($user['username']) ?></td>
                                    <td><?= htmlspecialchars($user['email']) ?></td>
                                    <td>
                                        <?php if($user['is_admin']): ?>
                                        <span class="badge bg-success">Oui</span>
                                        <?php else: ?>
                                        <span class="badge bg-secondary">Non</span>
                                        <?php endif; ?>
                                    </td>
                                    <td><?= date('d/m/Y', strtotime($user['created_at'])) ?></td>
                                    <td>
                                        <?php if($user['id'] != $_SESSION['user_id']): ?>
                                        <a href="manage-users.php?toggle_admin=true&user_id=<?= $user['id'] ?>" 
                                           class="btn btn-sm <?= $user['is_admin'] ? 'btn-warning' : 'btn-info' ?>"
                                           onclick="return confirm('<?= $user['is_admin'] ? 'Rétrograder cet administrateur en utilisateur normal?' : 'Promouvoir cet utilisateur en administrateur?' ?>')">
                                            <?= $user['is_admin'] ? 'Rétrograder' : 'Promouvoir' ?>
                                        </a>
                                        
                                        <a href="manage-users.php?delete=true&user_id=<?= $user['id'] ?>" 
                                           class="btn btn-sm btn-danger" 
                                           onclick="return confirm('Êtes-vous sûr de vouloir supprimer cet utilisateur?')">
                                            Supprimer
                                        </a>
                                        <?php else: ?>
                                        <span class="text-muted">Votre compte</span>
                                        <?php endif; ?>
                                    </td>
                                </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
            
            <div class="text-center mt-3">
                <a href="dashboard.php" class="btn btn-outline-secondary">Retour au tableau de bord</a>
            </div>
        </div>
    </div>
</div>

<?php include 'includes/footer.php'; ?>