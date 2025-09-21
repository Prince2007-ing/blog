<?php 
// Démarrer la session AU DÉBUT
session_start();

// Inclure la base de données
include 'config/database.php';

if($_SERVER['REQUEST_METHOD'] == 'POST') {
    $username = $_POST['username'];
    $password = $_POST['password'];
    
    try {
        $stmt = $pdo->prepare("SELECT * FROM users WHERE username = ? OR email = ?");
        $stmt->execute([$username, $username]);
        $user = $stmt->fetch(PDO::FETCH_ASSOC);
        
        if($user && password_verify($password, $user['password'])) {
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['username'] = $user['username'];
            $_SESSION['is_admin'] = $user['is_admin'];
            
            // Redirection selon le type d'utilisateur
            if($user['is_admin'] == 1) {
                // Administrateur - redirection vers le dashboard
                header("Location: dashboard.php");
                exit();
            } else {
                // Utilisateur normal - redirection vers l'index avec message flash
                $_SESSION['flash_message'] = "Connexion réussie! Bienvenue " . $user['username'];
                $_SESSION['flash_type'] = "success";
                header("Location: index.php");
                exit();
            }
            
        } else {
            $error = "Nom d'utilisateur ou mot de passe incorrect.";
        }
    } catch(PDOException $e) {
        $error = "Erreur de connexion: " . $e->getMessage();
    }
}

// Maintenant inclure le header après le traitement PHP
include 'includes/header.php'; 
?>

<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-md-6">
            <div class="card shadow">
                <div class="card-header bg-success text-white text-center">
                    <h3 class="mb-0">Connexion</h3>
                </div>
                <div class="card-body">
                    <?php if(isset($error)): ?>
                    <div class="alert alert-danger"><?php echo $error; ?></div>
                    <?php endif; ?>
                    
                    <form method="POST" action="">
                        <div class="mb-3">
                            <label for="username" class="form-label">Nom d'utilisateur ou Email</label>
                            <input type="text" class="form-control" id="username" name="username" required>
                        </div>
                        <div class="mb-3">
                            <label for="password" class="form-label">Mot de passe</label>
                            <input type="password" class="form-control" id="password" name="password" required>
                        </div>
                        <div class="mb-3 form-check">
                            <input type="checkbox" class="form-check-input" id="remember">
                            <label class="form-check-label" for="remember">Se souvenir de moi</label>
                        </div>
                        <button type="submit" class="btn btn-benin w-100">Se connecter</button>
                    </form>
                    
                    <div class="text-center mt-3">
                        <a href="forgot-password.php">Mot de passe oublié?</a>
                    </div>
                    <hr>
                    <div class="text-center">
                        <p>Vous n'avez pas de compte? <a href="register.php">Inscrivez-vous ici</a></p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include 'includes/footer.php'; ?>