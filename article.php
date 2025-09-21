<?php
// Démarrer la session au tout début
session_start();

// Inclure la base de données
include 'config/database.php';

$article_id = isset($_GET['id']) ? intval($_GET['id']) : 0;

// Vérifier si l'article existe
if($article_id == 0) {
    header("Location: index.php");
    exit();
}

try {
    // Récupérer l'article
    $stmt = $pdo->prepare("SELECT articles.*, categories.name as category_name, users.username 
                          FROM articles 
                          JOIN categories ON articles.category_id = categories.id 
                          JOIN users ON articles.author_id = users.id 
                          WHERE articles.id = ?");
    $stmt->execute([$article_id]);
    $article = $stmt->fetch(PDO::FETCH_ASSOC);
    
    if(!$article) {
        header("Location: index.php");
        exit();
    }
    
    // Récupérer les commentaires
    $stmt = $pdo->prepare("SELECT comments.*, users.username 
                          FROM comments 
                          JOIN users ON comments.user_id = users.id 
                          WHERE article_id = ? 
                          ORDER BY created_at DESC");
    $stmt->execute([$article_id]);
    $comments = $stmt->fetchAll(PDO::FETCH_ASSOC);
    
    // Récupérer les réactions
    $stmt = $pdo->prepare("SELECT type, COUNT(*) as count 
                          FROM reactions 
                          WHERE article_id = ? 
                          GROUP BY type");
    $stmt->execute([$article_id]);
    $reactions = $stmt->fetchAll(PDO::FETCH_ASSOC);
    
    $reaction_counts = ['love' => 0, 'funny' => 0, 'surprised' => 0];
    foreach($reactions as $reaction) {
        $reaction_counts[$reaction['type']] = $reaction['count'];
    }
    
    // Récupérer la réaction de l'utilisateur connecté
    $user_reaction = null;
    if(isset($_SESSION['user_id'])) {
        $stmt = $pdo->prepare("SELECT type FROM reactions WHERE article_id = ? AND user_id = ?");
        $stmt->execute([$article_id, $_SESSION['user_id']]);
        $reaction = $stmt->fetch(PDO::FETCH_ASSOC);
        $user_reaction = $reaction ? $reaction['type'] : null;
    }
    
    // Gérer l'ajout de commentaire
    if($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['comment']) && isset($_SESSION['user_id'])) {
        $comment = trim($_POST['comment']);
        $user_id = $_SESSION['user_id'];
        
        if(!empty($comment)) {
            $stmt = $pdo->prepare("INSERT INTO comments (article_id, user_id, content) VALUES (?, ?, ?)");
            $stmt->execute([$article_id, $user_id, $comment]);
            
            // Redirection pour éviter le renvoi du formulaire
            header("Location: article.php?id=$article_id");
            exit();
        }
    }
    
    // Gérer les réactions
    if(isset($_GET['react']) && isset($_SESSION['user_id'])) {
        $reaction_type = $_GET['react'];
        $user_id = $_SESSION['user_id'];
        
        // Vérifier si l'utilisateur a déjà réagi
        $stmt = $pdo->prepare("SELECT id FROM reactions WHERE article_id = ? AND user_id = ?");
        $stmt->execute([$article_id, $user_id]);
        
        if($stmt->rowCount() > 0) {
            // Mettre à jour la réaction
            $stmt = $pdo->prepare("UPDATE reactions SET type = ? WHERE article_id = ? AND user_id = ?");
            $stmt->execute([$reaction_type, $article_id, $user_id]);
        } else {
            // Ajouter une nouvelle réaction
            $stmt = $pdo->prepare("INSERT INTO reactions (article_id, user_id, type) VALUES (?, ?, ?)");
            $stmt->execute([$article_id, $user_id, $reaction_type]);
        }
        
        // Redirection pour éviter le renvoi de la réaction
        header("Location: article.php?id=$article_id");
        exit();
    }
} catch(PDOException $e) {
    // Gérer l'erreur sans afficher les détails sensibles
    error_log("Erreur base de données: " . $e->getMessage());
    $error_message = "Une erreur s'est produite lors du chargement de l'article.";
}

// Inclure le header après le traitement PHP
include 'includes/header.php'; 
?>

<div class="container py-5">
    <nav aria-label="breadcrumb">
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="index.php">Accueil</a></li>
            <li class="breadcrumb-item"><a href="categories.php?cat=<?= $article['category_id'] ?>"><?= $article['category_name'] ?></a></li>
            <li class="breadcrumb-item active" aria-current="page"><?= $article['title'] ?></li>
        </ol>
    </nav>
    
    <article>
        <header class="mb-4">
            <h1 class="fw-bold mb-1"><?= $article['title'] ?></h1>
            <div class="text-muted fst-italic mb-2">
                Posté par <?= $article['username'] ?> le <?= date('d/m/Y', strtotime($article['created_at'])) ?>
            </div>
            <span class="badge bg-secondary mb-3"><?= $article['category_name'] ?></span>
        </header>
        
        <figure class="mb-4">
            <?php if($article['image']): ?>
            <img class='image' class="img-fluid rounded w-100" src="uploads/<?= $article['image'] ?>" alt="<?= $article['title'] ?>" />
            <?php else: ?>
            <img class="img-fluid rounded w-100" src="https://placehold.co/800x400/008753/FFFFFF?text=<?= urlencode($article['title']) ?>" alt="<?= $article['title'] ?>" />
            <?php endif; ?>
        </figure>
        
        <section class="mb-5">
            <p class="fs-5 mb-4"><?= nl2br($article['content']) ?></p>
        </section>
    </article>
    
    <!-- Section réactions style Facebook -->
    <section class="mb-5">
        <div class="card">
            <div class="card-body">
                <h5 class="card-title"><i class="fas fa-heart text-danger me-2"></i>Réactions</h5>
                
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <div class="reactions-summary">
                        <?php
                        $total_reactions = array_sum($reaction_counts);
                        if($total_reactions > 0):
                            $reaction_icons = [
                                'love' => '❤️',
                                'funny' => '😂',
                                'surprised' => '😮'
                            ];
                            $active_reactions = [];
                            foreach($reaction_counts as $type => $count) {
                                if($count > 0) {
                                    $active_reactions[] = $reaction_icons[$type] . ' ' . $count;
                                }
                            }
                        ?>
                        <span class="text-muted"><?= implode(' ', $active_reactions) ?></span>
                        <?php else: ?>
                        <span class="text-muted">Soyez le premier à réagir</span>
                        <?php endif; ?>
                    </div>
                    
                    <div class="comments-count">
                        <span class="text-muted"><i class="fas fa-comments me-1"></i><?= count($comments) ?> commentaire(s)</span>
                    </div>
                </div>
                
                <hr>
                
                <div class="reactions-buttons d-flex justify-content-around">
                    <?php if(isset($_SESSION['user_id'])): ?>
                    <!-- Bouton J'adore -->
                    <form method="GET" action="" class="text-center">
                        <input type="hidden" name="id" value="<?= $article_id ?>">
                        <input type="hidden" name="react" value="love">
                        <button type="submit" class="btn btn-link text-decoration-none p-0 d-flex flex-column align-items-center reaction-btn <?= $user_reaction == 'love' ? 'active' : '' ?>" title="J'adore">
                            <span class="fs-4 mb-1"><?= $user_reaction == 'love' ? '❤️' : '🤍' ?></span>
                            <span class="small">J'adore</span>
                        </button>
                    </form>
                    
                    <!-- Bouton Drôle -->
                    <form method="GET" action="" class="text-center">
                        <input type="hidden" name="id" value="<?= $article_id ?>">
                        <input type="hidden" name="react" value="funny">
                        <button type="submit" class="btn btn-link text-decoration-none p-0 d-flex flex-column align-items-center reaction-btn <?= $user_reaction == 'funny' ? 'active' : '' ?>" title="Drôle">
                            <span class="fs-4 mb-1">😂</span>
                            <span class="small">Drôle</span>
                        </button>
                    </form>
                    
                    <!-- Bouton Étonné -->
                    <form method="GET" action="" class="text-center">
                        <input type="hidden" name="id" value="<?= $article_id ?>">
                        <input type="hidden" name="react" value="surprised">
                        <button type="submit" class="btn btn-link text-decoration-none p-0 d-flex flex-column align-items-center reaction-btn <?= $user_reaction == 'surprised' ? 'active' : '' ?>" title="Étonné">
                            <span class="fs-4 mb-1">😮</span>
                            <span class="small">Étonné</span>
                        </button>
                    </form>
                    <?php else: ?>
                    <a href="login.php" class="btn btn-link text-decoration-none text-center d-flex flex-column align-items-center">
                        <span class="fs-4 mb-1">🤍</span>
                        <span class="small">J'adore</span>
                    </a>
                    <a href="login.php" class="btn btn-link text-decoration-none text-center d-flex flex-column align-items-center">
                        <span class="fs-4 mb-1">😂</span>
                        <span class="small">Drôle</span>
                    </a>
                    <a href="login.php" class="btn btn-link text-decoration-none text-center d-flex flex-column align-items-center">
                        <span class="fs-4 mb-1">😮</span>
                        <span class="small">Étonné</span>
                    </a>
                    <?php endif; ?>
                    
                    <button class="btn btn-link text-decoration-none text-center d-flex flex-column align-items-center comment-toggle-btn" type="button">
                        <span class="fs-4 mb-1">💬</span>
                        <span class="small">Commenter</span>
                    </button>
                    
                    <button class="btn btn-link text-decoration-none text-center d-flex flex-column align-items-center" type="button">
                        <span class="fs-4 mb-1">↗️</span>
                        <span class="small">Partager</span>
                    </button>
                </div>
            </div>
        </div>
    </section>
    
    <!-- Section commentaires -->
    <section class="mb-5">
        <div class="card bg-light">
            <div class="card-body">
                <h4 class="card-title"><i class="fas fa-comments text-primary me-2"></i>Commentaires</h4>
                
                <?php if(isset($_SESSION['user_id'])): ?>
                <form method="POST" class="mb-4 comment-form">
                    <div class="form-group">
                        <textarea class="form-control" name="comment" rows="3" placeholder="Ajouter un commentaire public..." required></textarea>
                    </div>
                    <button type="submit" class="btn btn-benin mt-2">
                        <i class="fas fa-paper-plane me-2"></i>Commenter
                    </button>
                </form>
                <?php else: ?>
                <div class="alert alert-info">
                    <i class="fas fa-info-circle me-2"></i>
                    <a href="login.php">Connectez-vous</a> pour laisser un commentaire.
                </div>
                <?php endif; ?>
                
                <?php if(count($comments) > 0): ?>
                    <?php foreach($comments as $comment): ?>
                    <div class="d-flex mb-4 comment-item">
                        <div class="flex-shrink-0 me-3">
                            <img class="rounded-circle" src="https://placehold.co/50x50/008753/FFFFFF?text=<?= substr($comment['username'], 0, 1) ?>" alt="<?= $comment['username'] ?>" width="50" height="50" />
                        </div>
                        <div class="flex-grow-1">
                            <div class="d-flex justify-content-between align-items-center mb-1">
                                <div class="fw-bold"><?= $comment['username'] ?></div>
                                <div class="text-muted small">
                                    <i class="far fa-clock me-1"></i>
                                    <?= date('d/m/Y à H:i', strtotime($comment['created_at'])) ?>
                                </div>
                            </div>
                            <div class="comment-content">
                                <?= nl2br(htmlspecialchars($comment['content'])) ?>
                            </div>
                        </div>
                    </div>
                    <?php endforeach; ?>
                <?php else: ?>
                    <p class="text-muted text-center py-3">
                        <i class="far fa-comment-dots me-2"></i>Aucun commentaire pour le moment.
                    </p>
                <?php endif; ?>
            </div>
        </div>
    </section>
</div>

<script>
// Script pour améliorer l'interactivité
document.addEventListener('DOMContentLoaded', function() {
    // Focus sur le champ de commentaire quand on clique sur "Commenter"
    const commentToggleBtn = document.querySelector('.comment-toggle-btn');
    const commentForm = document.querySelector('.comment-form');
    
    if(commentToggleBtn && commentForm) {
        commentToggleBtn.addEventListener('click', function() {
            const textarea = commentForm.querySelector('textarea');
            if(textarea) {
                textarea.focus();
                // Scroll doux vers le formulaire
                commentForm.scrollIntoView({ behavior: 'smooth', block: 'center' });
            }
        });
    }
    
    // Animation des boutons de réaction
    const reactionButtons = document.querySelectorAll('.reaction-btn');
    reactionButtons.forEach(btn => {
        btn.addEventListener('mouseenter', function() {
            this.style.transform = 'scale(1.1)';
        });
        
        btn.addEventListener('mouseleave', function() {
            this.style.transform = 'scale(1)';
        });
    });
});
</script>

<style>
/* Styles pour les réactions */
.reaction-btn {
    transition: all 0.3s ease;
    border-radius: 8px;
    padding: 8px 12px;
    min-width: 80px;
}

.reaction-btn:hover {
    background-color: #f0f2f5;
    transform: scale(1.1);
}

.reaction-btn.active {
    background-color: #e8f4fd;
}

.reaction-btn.active span:first-child {
    filter: drop-shadow(0 2px 4px rgba(0,0,0,0.2));
}

/* Styles pour les commentaires */
.comment-item {
    padding: 16px;
    border-radius: 8px;
    background-color: white;
    box-shadow: 0 1px 3px rgba(0,0,0,0.1);
    transition: box-shadow 0.3s ease;
}

.comment-item:hover {
    box-shadow: 0 2px 8px rgba(0,0,0,0.15);
}

.comment-content {
    line-height: 1.5;
    color: #333;
}

/* Espacement amélioré */
.reactions-buttons {
    gap: 8px;
}

.card-title i {
    font-size: 1.2em;
}

.btn-benin {
    display: inline-flex;
    align-items: center;
    justify-content: center;
}
</style>

<?php include 'includes/footer.php'; ?>