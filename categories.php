<?php include 'includes/header.php'; ?>
<?php include 'config/database.php'; ?>

<?php
$category_id = isset($_GET['cat']) ? intval($_GET['cat']) : 0;

// Définir les noms de catégories pour l'affichage
$category_names = [
    1 => 'Gastronomie',
    2 => 'Infrastructures', 
    3 => 'Startups et Innovations',
    4 => 'Tourisme et Histoire'
];

$category_descriptions = [
    1 => 'Découvrez la richesse culinaire du Bénin',
    2 => 'Les réalisations et projets d\'infrastructures au Bénin',
    3 => 'L\'écosystème des startups et innovations béninoises',
    4 => 'Sites touristiques et histoire du Bénin'
];

// Vérifier si la catégorie existe
if(!array_key_exists($category_id, $category_names)) {
    header("Location: index.php");
    exit();
}

try {
    // Récupérer les articles de cette catégorie
    $stmt = $pdo->prepare("SELECT articles.*, users.username 
                          FROM articles 
                          JOIN users ON articles.author_id = users.id 
                          WHERE category_id = ? 
                          ORDER BY created_at DESC");
    $stmt->execute([$category_id]);
    $articles = $stmt->fetchAll(PDO::FETCH_ASSOC);
} catch(PDOException $e) {
    echo "Erreur: " . $e->getMessage();
}
?>

<div class="container py-5">
    <div class="row mb-4">
        <div class="col-12 text-center">
            <h1 class="fw-bold"><?= $category_names[$category_id] ?></h1>
            <p class="lead"><?= $category_descriptions[$category_id] ?></p>
        </div>
    </div>
    
    <div class="row mb-4">
        <div class="col-12">
            <div class="card bg-light">
                <div class="card-body text-center">
                    <h4>Explorez nos articles sur <?= $category_names[$category_id] ?></h4>
                    <p class="mb-0">Découvrez le meilleur du Bénin à travers notre sélection d'articles</p>
                </div>
            </div>
        </div>
    </div>
    
    <?php if(count($articles) > 0): ?>
    <div class="row">
        <?php foreach($articles as $article): 
            $content = strip_tags($article['content']);
            if(strlen($content) > 120) {
                $content = substr($content, 0, 120) . '...';
            }
        ?>
        <div class="col-md-6 mb-4">
            <div class="card h-100">
                <?php if($article['image']): ?>
                <img src="uploads/<?= $article['image'] ?>" class="card-img-top article-image" alt="<?= $article['title'] ?>">
                <?php else: ?>
                <img src="https://placehold.co/600x400/008753/FFFFFF?text=<?= urlencode($article['title']) ?>" class="card-img-top article-image" alt="<?= $article['title'] ?>">
                <?php endif; ?>
                <div class="card-body">
                    <h5 class="card-title fw-bold"><?= $article['title'] ?></h5>
                    <p class="card-text"><?= $content ?></p>
                </div>
                <div class="card-footer bg-white">
                    <div class="d-flex justify-content-between align-items-center">
                        <small class="text-muted">Par <?= $article['username'] ?></small>
                        <a href="article.php?id=<?= $article['id'] ?>" class="btn btn-benin btn-sm">Lire plus</a>
                    </div>
                </div>
            </div>
        </div>
        <?php endforeach; ?>
    </div>
    <?php else: ?>
    <div class="row">
        <div class="col-12 text-center">
            <div class="card">
                <div class="card-body py-5">
                    <i class="fas fa-newspaper fa-3x text-muted mb-3"></i>
                    <h4>Aucun article dans cette catégorie pour le moment.</h4>
                    <p class="text-muted">Revenez bientôt pour découvrir du nouveau contenu!</p>
                    <?php if(isset($_SESSION['user_id']) && $_SESSION['is_admin']): ?>
                    <a href="create-article.php?category=<?= $category_id ?>" class="btn btn-benin">Créer un article</a>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
    <?php endif; ?>
    
    <!-- Section pour explorer les autres catégories -->
    <div class="row mt-5">
        <div class="col-12 text-center">
            <h3 class="fw-bold mb-4">Explorez les autres catégories</h3>
        </div>
        
        <div class="col-md-3 mb-3">
            <div class="card category-card h-100 text-center">
                <div class="card-body">
                    <i class="fas fa-utensils fa-2x text-success mb-2"></i>
                    <h5 class="card-title">Gastronomie</h5>
                    <a href="categories.php?cat=1" class="stretched-link"></a>
                </div>
            </div>
        </div>
        
        <div class="col-md-3 mb-3">
            <div class="card category-card h-100 text-center">
                <div class="card-body">
                    <i class="fas fa-building fa-2x text-warning mb-2"></i>
                    <h5 class="card-title">Infrastructures</h5>
                    <a href="categories.php?cat=2" class="stretched-link"></a>
                </div>
            </div>
        </div>
        
        <div class="col-md-3 mb-3">
            <div class="card category-card h-100 text-center">
                <div class="card-body">
                    <i class="fas fa-lightbulb fa-2x text-info mb-2"></i>
                    <h5 class="card-title">Startups et Innovations</h5>
                    <a href="categories.php?cat=3" class="stretched-link"></a>
                </div>
            </div>
        </div>
        
        <div class="col-md-3 mb-3">
            <div class="card category-card h-100 text-center">
                <div class="card-body">
                    <i class="fas fa-monument fa-2x text-danger mb-2"></i>
                    <h5 class="card-title">Tourisme et Histoire</h5>
                    <a href="categories.php?cat=4" class="stretched-link"></a>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include 'includes/footer.php'; ?>