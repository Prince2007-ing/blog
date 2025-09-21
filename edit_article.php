<?php
include 'includes/header.php';
include 'config/database.php';
// Vérifier que session_start() n'a pas déjà été appelé
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Vérifier si l'utilisateur est connecté et est administrateur
if(!isset($_SESSION['user_id']) || !$_SESSION['is_admin']) {
    header("Location: login.php");
    exit();
}

$article_id = isset($_GET['id']) ? intval($_GET['id']) : 0;

// Récupérer les catégories
try {
    $categories = $pdo->query("SELECT * FROM categories")->fetchAll(PDO::FETCH_ASSOC);
    
    // Récupérer l'article à modifier
    $stmt = $pdo->prepare("SELECT * FROM articles WHERE id = ?");
    $stmt->execute([$article_id]);
    $article = $stmt->fetch(PDO::FETCH_ASSOC);
    
    if(!$article) {
        die("Article non trouvé.");
    }
} catch(PDOException $e) {
    die("Erreur: " . $e->getMessage());
}

// Traitement du formulaire
if($_SERVER['REQUEST_METHOD'] == 'POST') {
    $title = $_POST['title'];
    $content = $_POST['content'];
    $category_id = $_POST['category_id'];
    
    // Gestion de l'upload d'image
    $image_path = $article['image']; // Conserver l'image existante par défaut
    
    if(isset($_FILES['image']) && $_FILES['image']['error'] == 0) {
        $allowed_extensions = ['jpg', 'jpeg', 'png', 'gif'];
        $file_extension = strtolower(pathinfo($_FILES['image']['name'], PATHINFO_EXTENSION));
        
        if(in_array($file_extension, $allowed_extensions)) {
            $upload_dir = 'uploads/';
            if(!is_dir($upload_dir)) {
                mkdir($upload_dir, 0777, true);
            }
            
            // Supprimer l'ancienne image si elle existe
            if($article['image'] && file_exists($upload_dir . $article['image'])) {
                unlink($upload_dir . $article['image']);
            }
            
            $image_name = uniqid() . '_' . time() . '.' . $file_extension;
            $image_path = $upload_dir . $image_name;
            
            if(move_uploaded_file($_FILES['image']['tmp_name'], $image_path)) {
                // Enregistrer seulement le nom du fichier dans la base de données
                $image_path = $image_name;
            } else {
                $error = "Erreur lors du téléchargement de l'image.";
            }
        } else {
            $error = "Format de fichier non autorisé. Utilisez JPG, JPEG, PNG ou GIF.";
        }
    }
    
    // Case à cocher pour supprimer l'image
    if(isset($_POST['remove_image'])) {
        if($article['image'] && file_exists('uploads/' . $article['image'])) {
            unlink('uploads/' . $article['image']);
        }
        $image_path = null;
    }
    
    if(!isset($error)) {
        try {
            $stmt = $pdo->prepare("UPDATE articles SET title = ?, content = ?, image = ?, category_id = ?, updated_at = NOW() WHERE id = ?");
            $stmt->execute([$title, $content, $image_path, $category_id, $article_id]);
            
            $success = "Article modifié avec succès!";
            
            // Recharger les données de l'article
            $stmt = $pdo->prepare("SELECT * FROM articles WHERE id = ?");
            $stmt->execute([$article_id]);
            $article = $stmt->fetch(PDO::FETCH_ASSOC);
        } catch(PDOException $e) {
            $error = "Erreur: " . $e->getMessage();
        }
    }
}
?>
<?php include 'includes/sidebar.php' ;?> 

<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card shadow">
                <div class="card-header bg-warning text-dark text-center">
                    <h3 class="mb-0">Modifier l'article</h3>
                </div>
                <div class="card-body">
                    <?php if(isset($error)): ?>
                    <div class="alert alert-danger"><?php echo $error; ?></div>
                    <?php endif; ?>
                    
                    <?php if(isset($success)): ?>
                    <div class="alert alert-success"><?php echo $success; ?></div>
                    <?php endif; ?>
                    
                    <form method="POST" action="" enctype="multipart/form-data">
                        <div class="mb-3">
                            <label for="title" class="form-label">Titre de l'article</label>
                            <input type="text" class="form-control" id="title" name="title" value="<?= htmlspecialchars($article['title']) ?>" required>
                        </div>
                        
                        <div class="mb-3">
                            <label for="content" class="form-label">Contenu</label>
                            <textarea class="form-control" id="content" name="content" rows="10" required><?= htmlspecialchars($article['content']) ?></textarea>
                        </div>
                        
                        <div class="mb-3">
                            <label for="category_id" class="form-label">Catégorie</label>
                            <select class="form-select" id="category_id" name="category_id" required>
                                <?php foreach($categories as $category): ?>
                                <option value="<?= $category['id'] ?>" <?= $category['id'] == $article['category_id'] ? 'selected' : '' ?>>
                                    <?= $category['name'] ?>
                                </option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        
                        <div class="mb-3">
                            <label class="form-label">Image actuelle</label>
                            <?php if($article['image']): ?>
                            <div>
                                <img src="uploads/<?= $article['image'] ?>" alt="Image actuelle" class="img-thumbnail mb-2" style="max-height: 200px;">
                                <div class="form-check">
                                    <input class="form-check-input" type="checkbox" id="remove_image" name="remove_image">
                                    <label class="form-check-label" for="remove_image">Supprimer cette image</label>
                                </div>
                            </div>
                            <?php else: ?>
                            <p class="text-muted">Aucune image</p>
                            <?php endif; ?>
                        </div>
                        
                        <div class="mb-3">
                            <label for="image" class="form-label">Nouvelle image</label>
                            <input type="file" class="form-control" id="image" name="image" accept="image/*">
                            <div class="form-text">Laissez vide pour conserver l'image actuelle. Formats acceptés: JPG, JPEG, PNG, GIF. Taille max: 2MB</div>
                        </div>
                        
                        <button type="submit" class="btn btn-benin w-100">Modifier l'article</button>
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