<?php
// Vérifier que session_start() n'a pas déjà été appelé
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Vérifier si l'utilisateur est connecté et est administrateur
if(!isset($_SESSION['user_id']) || !isset($_SESSION['is_admin']) || !$_SESSION['is_admin']) {
    // Stocker la page demandée pour redirection après connexion
    $_SESSION['redirect_url'] = $_SERVER['REQUEST_URI'];
    
    header("Location: login.php");
    exit();
}

// Inclure la base de données
include 'config/database.php';

try {
    // Récupérer les statistiques
    $users_count = $pdo->query("SELECT COUNT(*) FROM users")->fetchColumn();
    $articles_count = $pdo->query("SELECT COUNT(*) FROM articles")->fetchColumn();
    $comments_count = $pdo->query("SELECT COUNT(*) FROM comments")->fetchColumn();
    $messages_count = $pdo->query("SELECT COUNT(*) FROM contact_messages")->fetchColumn();
    
    // Récupérer les derniers articles
    $articles = $pdo->query("SELECT articles.*, categories.name as category_name 
                            FROM articles 
                            JOIN categories ON articles.category_id = categories.id 
                            ORDER BY created_at DESC LIMIT 5")->fetchAll(PDO::FETCH_ASSOC);
    
    // Récupérer les derniers messages de contact
    $messages = $pdo->query("SELECT * FROM contact_messages ORDER BY created_at DESC LIMIT 5")->fetchAll(PDO::FETCH_ASSOC);
} catch(PDOException $e) {
    $error_message = "Erreur: " . $e->getMessage();
}

// Maintenant inclure le header après le traitement PHP
include 'includes/header.php'; 
?>

<?php include 'includes/sidebar.php'; ?> 

        
        <!-- Main content -->
        <div class="col-md-9 col-lg-10">
            <h2 class="mb-4">Tableau de bord Administrateur</h2>
            
            <?php if(isset($error_message)): ?>
            <div class="alert alert-danger"><?php echo $error_message; ?></div>
            <?php endif; ?>
            
            <!-- Bienvenue message -->
            <div class="alert alert-success mb-4">
                <h5 class="mb-2">Bienvenue, <?php echo htmlspecialchars($_SESSION['username']); ?>!</h5>
                <p class="mb-0">Vous êtes connecté en tant qu'administrateur.</p>
            </div>
            
            <!-- Statistics cards -->
            <div class="row mb-4">
                <div class="col-md-3 mb-3">
                    <div class="card bg-success text-white text-center p-3 shadow-sm statistic-card">
                        <div class="statistic-icon mb-2">
                            <i class="fas fa-users fa-2x"></i>
                        </div>
                        <h3 class="statistic-number mb-1" data-target="<?= $users_count ?>">0</h3>
                        <p class="mb-0">Utilisateurs</p>
                    </div>
                </div>
                <div class="col-md-3 mb-3">
                    <div class="card bg-success text-white text-center p-3 shadow-sm statistic-card">
                        <div class="statistic-icon mb-2">
                            <i class="fas fa-newspaper fa-2x"></i>
                        </div>
                        <h3 class="statistic-number mb-1" data-target="<?= $articles_count ?>">0</h3>
                        <p class="mb-0">Articles</p>
                    </div>
                </div>
                <div class="col-md-3 mb-3">
                    <div class="card bg-success text-white text-center p-3 shadow-sm statistic-card">
                        <div class="statistic-icon mb-2">
                            <i class="fas fa-comments fa-2x"></i>
                        </div>
                        <h3 class="statistic-number mb-1" data-target="<?= $comments_count ?>">0</h3>
                        <p class="mb-0">Commentaires</p>
                    </div>
                </div>
                <div class="col-md-3 mb-3">
                    <div class="card bg-success text-white text-center p-3 shadow-sm statistic-card">
                        <div class="statistic-icon mb-2">
                            <i class="fas fa-envelope fa-2x"></i>
                        </div>
                        <h3 class="statistic-number mb-1" data-target="<?= $messages_count ?>">0</h3>
                        <p class="mb-0">Messages</p>
                    </div>
                </div>
            </div>
            
            <!-- Quick actions -->
            <div class="row mb-4">
                <div class="col-12">
                    <div class="card shadow-sm">
                        <div class="card-header bg-success text-white">
                            <h5 class="mb-0">Actions Rapides</h5>
                        </div>
                        <div class="card-body">
                            <div class="d-flex gap-2 flex-wrap">
                                <a href="create-article.php" class="btn btn-success">
                                    <i class="fas fa-plus me-1"></i> Nouvel Article
                                </a>
                                <a href="manage-users.php" class="btn btn-outline-success">
                                    <i class="fas fa-users me-1"></i> Gérer les Utilisateurs
                                </a>
                                <a href="contact.php" class="btn btn-outline-success">
                                    <i class="fas fa-envelope me-1"></i> Voir les Messages
                                </a>
                                <a href="categories.php" class="btn btn-outline-success">
                                    <i class="fas fa-tags me-1"></i> Gérer les Catégories
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- Recent articles -->
            <div class="row mb-4">
                <div class="col-12">
                    <div class="card shadow-sm">
                        <div class="card-header bg-success text-white">
                            <h5 class="mb-0">Articles récents</h5>
                        </div>
                        <div class="card-body">
                            <?php if(count($articles) > 0): ?>
                                <div class="table-responsive">
                                    <table class="table table-hover">
                                        <thead>
                                            <tr>
                                                <th>Titre</th>
                                                <th>Catégorie</th>
                                                <th>Date</th>
                                                <th>Actions</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <?php foreach($articles as $article): ?>
                                            <tr>
                                                <td><?= htmlspecialchars($article['title']) ?></td>
                                                <td><span class="badge bg-success"><?= htmlspecialchars($article['category_name']) ?></span></td>
                                                <td><?= date('d/m/Y', strtotime($article['created_at'])) ?></td>
                                                <td>
                                                    <a href="article.php?id=<?= $article['id'] ?>" class="btn btn-sm btn-success">Voir</a>
                                                    <a href="edit_article.php?id=<?= $article['id'] ?>" class="btn btn-sm btn-outline-success">Modifier</a>
                                                </td>
                                            </tr>
                                            <?php endforeach; ?>
                                        </tbody>
                                    </table>
                                </div>
                            <?php else: ?>
                                <p class="text-muted">Aucun article pour le moment.</p>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
            </div>

<!-- JavaScript pour les animations des statistiques -->
<script>
document.addEventListener('DOMContentLoaded', function() {
    // Animation des chiffres statistiques
    const statisticNumbers = document.querySelectorAll('.statistic-number');
    
    const animateValue = (element, start, end, duration) => {
        let startTimestamp = null;
        const step = (timestamp) => {
            if (!startTimestamp) startTimestamp = timestamp;
            const progress = Math.min((timestamp - startTimestamp) / duration, 1);
            const value = Math.floor(progress * (end - start) + start);
            element.textContent = value.toLocaleString();
            if (progress < 1) {
                window.requestAnimationFrame(step);
            }
        };
        window.requestAnimationFrame(step);
    };
    
    // Observer pour déclencher l'animation quand les éléments sont visibles
    const observer = new IntersectionObserver((entries) => {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                const target = parseInt(entry.target.getAttribute('data-target'));
                animateValue(entry.target, 0, target, 1500);
                observer.unobserve(entry.target);
            }
        });
    }, { threshold: 0.5 });
    
    statisticNumbers.forEach(number => {
        observer.observe(number);
    });
    
    // Animation d'apparition des cartes
    const cards = document.querySelectorAll('.card');
    cards.forEach((card, index) => {
        card.style.opacity = '0';
        card.style.transform = 'translateY(20px)';
        card.style.transition = 'opacity 0.5s ease, transform 0.5s ease';
        
        setTimeout(() => {
            card.style.opacity = '1';
            card.style.transform = 'translateY(0)';
        }, 100 + (index * 100));
    });
});
</script>

<style>
.statistic-card {
    transition: transform 0.3s ease, box-shadow 0.3s ease;
    border: none;
    border-radius: 10px;
}

.statistic-card:hover {
    transform: translateY(-5px);
    box-shadow: 0 10px 20px rgba(0,0,0,0.1) !important;
}

.statistic-icon {
    opacity: 0.8;
}

.table-hover tbody tr {
    transition: background-color 0.2s ease;
}

.table-hover tbody tr:hover {
    background-color: rgba(40, 167, 69, 0.1);
}

.btn-success, .btn-outline-success:hover {
    background-color: #28a745;
    border-color: #28a745;
}

.btn-outline-success {
    color: #28a745;
    border-color: #28a745;
}

.btn-outline-success:hover {
    color: #fff;
}
</style>

<?php include 'includes/footer.php'; ?>