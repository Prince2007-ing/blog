<?php
// Vérifier que session_start() n'a pas déjà été appelé
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Vérifier si l'utilisateur est connecté
if(!isset($_SESSION['user_id'])) {
    header("Location: ../login.php");
    exit();
}

// Inclure la base de données
include 'config/database.php';

// Récupérer les informations de l'utilisateur
try {
    $stmt = $pdo->prepare("SELECT * FROM users WHERE id = ?");
    $stmt->execute([$_SESSION['user_id']]);
    $user = $stmt->fetch(PDO::FETCH_ASSOC);
    
    if(!$user) {
        die("Utilisateur non trouvé.");
    }
} catch(PDOException $e) {
    die("Erreur: " . $e->getMessage());
}

// Traitement du formulaire de mise à jour du profil
if($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['update_profile'])) {
    $username = $_POST['username'];
    $email = $_POST['email'];
    
    // Gestion de l'upload de la photo de profil
    $profile_picture = $user['profile_picture']; // Conserver l'image existante par défaut
    
    if(isset($_FILES['profile_picture']) && $_FILES['profile_picture']['error'] == 0) {
        $allowed_extensions = ['jpg', 'jpeg', 'png', 'gif'];
        $file_extension = strtolower(pathinfo($_FILES['profile_picture']['name'], PATHINFO_EXTENSION));
        
        if(in_array($file_extension, $allowed_extensions)) {
            $upload_dir = '../uploads/profiles/';
            if(!is_dir($upload_dir)) {
                mkdir($upload_dir, 0777, true);
            }
            
            // Supprimer l'ancienne photo si elle existe et n'est pas l'image par défaut
            if($user['profile_picture'] && $user['profile_picture'] != 'default.jpg' && file_exists($upload_dir . $user['profile_picture'])) {
                unlink($upload_dir . $user['profile_picture']);
            }
            
            $image_name = 'profile_' . $_SESSION['user_id'] . '' . time() . '.' . $file_extension;
            $image_path = $upload_dir . $image_name;
            
            if(move_uploaded_file($_FILES['profile_picture']['tmp_name'], $image_path)) {
                // Enregistrer seulement le nom du fichier dans la base de données
                $profile_picture = $image_name;
            } else {
                $error = "Erreur lors du téléchargement de l'image.";
            }
        } else {
            $error = "Format de fichier non autorisé. Utilisez JPG, JPEG, PNG ou GIF.";
        }
    }
    
    // Case à cocher pour supprimer la photo de profil
    if(isset($_POST['remove_profile_picture'])) {
        if($user['profile_picture'] && $user['profile_picture'] != 'default.jpg' && file_exists('../uploads/profiles/' . $user['profile_picture'])) {
            unlink('../uploads/profiles/' . $user['profile_picture']);
        }
        $profile_picture = 'default.jpg';
    }
    
    if(!isset($error)) {
        try {
            // Vérifier si le nom d'utilisateur ou l'email existe déjà (sauf pour l'utilisateur actuel)
            $stmt = $pdo->prepare("SELECT id FROM users WHERE (username = ? OR email = ?) AND id != ?");
            $stmt->execute([$username, $email, $_SESSION['user_id']]);
            
            if($stmt->rowCount() > 0) {
                $error = "Ce nom d'utilisateur ou email est déjà utilisé.";
            } else {
                $stmt = $pdo->prepare("UPDATE users SET username = ?, email = ?, profile_picture = ? WHERE id = ?");
                $stmt->execute([$username, $email, $profile_picture, $_SESSION['user_id']]);
                
                // Mettre à jour la session
                $_SESSION['username'] = $username;
                
                $success = "Profil mis à jour avec succès!";
                
                // Recharger les données de l'utilisateur
                $stmt = $pdo->prepare("SELECT * FROM users WHERE id = ?");
                $stmt->execute([$_SESSION['user_id']]);
                $user = $stmt->fetch(PDO::FETCH_ASSOC);
            }
        } catch(PDOException $e) {
            $error = "Erreur: " . $e->getMessage();
        }
    }
}

// Traitement du formulaire de changement de mot de passe
if($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['change_password'])) {
    $current_password = $_POST['current_password'];
    $new_password = $_POST['new_password'];
    $confirm_password = $_POST['confirm_password'];
    
    if($new_password !== $confirm_password) {
        $password_error = "Les nouveaux mots de passe ne correspondent pas.";
    } else {
        // Vérifier le mot de passe actuel
        if(password_verify($current_password, $user['password'])) {
            $hashed_password = password_hash($new_password, PASSWORD_DEFAULT);
            
            try {
                $stmt = $pdo->prepare("UPDATE users SET password = ? WHERE id = ?");
                $stmt->execute([$hashed_password, $_SESSION['user_id']]);
                
                $password_success = "Mot de passe changé avec succès!";
            } catch(PDOException $e) {
                $password_error = "Erreur: " . $e->getMessage();
            }
        } else {
            $password_error = "Mot de passe actuel incorrect.";
        }
    }
}

// Inclure le header après le traitement PHP
include 'includes/header.php'; 
?>

<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card shadow">
                <div class="card-header bg-success text-white text-center">
                    <h3 class="mb-0">Mon profil</h3>
                </div>
                <div class="card-body">
                    <?php if(isset($error)): ?>
                    <div class="alert alert-danger"><?php echo $error; ?></div>
                    <?php endif; ?>
                    
                    <?php if(isset($success)): ?>
                    <div class="alert alert-success"><?php echo $success; ?></div>
                    <?php endif; ?>
                    
                    <div class="text-center mb-4">
                        <!-- Photo de profil -->
                        <div class="position-relative d-inline-block">
                            <?php if($user['profile_picture']): ?>
                                <img src="../uploads/profiles/<?= $user['profile_picture'] ?>" class="rounded-circle" alt="Photo de profil" style="width: 150px; height: 150px; object-fit: cover;">
                            <?php else: ?>
                                <img src="https://placehold.co/150x150/008753/FFFFFF?text=<?= strtoupper(substr($user['username'], 0, 1)) ?>" class="rounded-circle" alt="Photo de profil">
                            <?php endif; ?>
                            <div class="position-absolute bottom-0 end-0 bg-primary rounded-circle p-2">
                                <i class="fas fa-camera text-white"></i>
                            </div>
                        </div>
                        <h4 class="mt-3"><?= $user['username'] ?></h4>
                        <p class="text-muted">Membre depuis <?= date('d/m/Y', strtotime($user['created_at'])) ?></p>
                    </div>
                    
                    <form method="POST" action="" enctype="multipart/form-data">
                        <input type="hidden" name="update_profile" value="1">
                        
                        <div class="mb-3">
                            <label for="username" class="form-label">Nom d'utilisateur</label>
                            <input type="text" class="form-control" id="username" name="username" value="<?= htmlspecialchars($user['username']) ?>" required>
                        </div>
                        
                        <div class="mb-3">
                            <label for="email" class="form-label">Email</label>
                            <input type="email" class="form-control" id="email" name="email" value="<?= htmlspecialchars($user['email']) ?>" required>
                        </div>
                        
                        <div class="mb-3">
                            <label class="form-label">Photo de profil</label>
                            <?php if($user['profile_picture'] && $user['profile_picture'] != 'default.jpg'): ?>
                            <div class="mb-2">
                                <div class="form-check">
                                    <input class="form-check-input" type="checkbox" id="remove_profile_picture" name="remove_profile_picture">
                                    <label class="form-check-label" for="remove_profile_picture">Supprimer la photo de profil actuelle</label>
                                </div>
                            </div>
                            <?php endif; ?>
                            
                            <div class="mb-2">
                                <label for="profile_picture" class="form-label">Changer la photo de profil</label>
                                <input type="file" class="form-control" id="profile_picture" name="profile_picture" accept="image/*">
                                <div class="form-text">Formats acceptés: JPG, JPEG, PNG, GIF. Taille max: 2MB</div>
                            </div>
                        </div>
                        
                        <button type="submit" class="btn btn-benin w-100">Mettre à jour le profil</button>
                    </form>
                    
                    <hr>
                    
                    <h4 class="mt-4">Changer le mot de passe</h4>
                    
                    <?php if(isset($password_error)): ?>
                    <div class="alert alert-danger"><?php echo $password_error; ?></div>
                    <?php endif; ?>
                    
                    <?php if(isset($password_success)): ?>
                    <div class="alert alert-success"><?php echo $password_success; ?></div>
                    <?php endif; ?>
                    
                    <form method="POST" action="">
                        <input type="hidden" name="change_password" value="1">
                        <div class="mb-3">
                            <label for="current_password" class="form-label">Mot de passe actuel</label>
                            <input type="password" class="form-control" id="current_password" name="current_password" required>
                        </div>
                        <div class="mb-3">
                            <label for="new_password" class="form-label">Nouveau mot de passe</label>
                            <input type="password" class="form-control" id="new_password" name="new_password" required>
                        </div>
                        <div class="mb-3">
                            <label for="confirm_password" class="form-label">Confirmer le nouveau mot de passe</label>
                            <input type="password" class="form-control" id="confirm_password" name="confirm_password" required>
                        </div>
                        <button type="submit" class="btn btn-benin w-100">Changer le mot de passe</button>
                    </form>
                </div>
            </div>
            
            <div class="text-center mt-3">
                <a href="dashboard.php" class="btn btn-outline-secondary">Retour au tableau de bord</a>
            </div>
        </div>
    </div>
</div>

<?php include 'includes/footer.php'; ?>