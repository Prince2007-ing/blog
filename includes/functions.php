<?php
// Fonction pour vérifier si l'utilisateur est connecté
function isLoggedIn() {
    return isset($_SESSION['user_id']);
}

// Fonction pour vérifier si l'utilisateur est administrateur
function isAdmin() {
    return isset($_SESSION['user_id']) && $_SESSION['is_admin'];
}

// Fonction pour limiter le texte à un certain nombre de mots
function limitWords($text, $limit = 120) {
    $words = str_word_count($text, 1);
    if (count($words) > $limit) {
        return implode(' ', array_slice($words, 0, $limit)) . '...';
    }
    return $text;
}

// Fonction pour formater la date
function formatDate($date) {
    return date('d/m/Y', strtotime($date));
}

// Fonction pour obtenir le nom de la catégorie par son ID
function getCategoryName($category_id) {
    global $pdo;
    try {
        $stmt = $pdo->prepare("SELECT name FROM categories WHERE id = ?");
        $stmt->execute([$category_id]);
        $category = $stmt->fetch(PDO::FETCH_ASSOC);
        return $category ? $category['name'] : 'Inconnue';
    } catch(PDOException $e) {
        return 'Inconnue';
    }
}

// Fonction pour obtenir les réactions d'un article
function getArticleReactions($article_id) {
    global $pdo;
    $reactions = ['love' => 0, 'funny' => 0, 'surprised' => 0];
    
    try {
        $stmt = $pdo->prepare("SELECT type, COUNT(*) as count FROM reactions WHERE article_id = ? GROUP BY type");
        $stmt->execute([$article_id]);
        $results = $stmt->fetchAll(PDO::FETCH_ASSOC);
        
        foreach($results as $result) {
            $reactions[$result['type']] = $result['count'];
        }
    } catch(PDOException $e) {
        // En cas d'erreur, on retourne les valeurs par défaut
    }
    
    return $reactions;
}

// Fonction pour vérifier si l'utilisateur a réagi à un article
function getUserReaction($article_id, $user_id) {
    global $pdo;
    try {
        $stmt = $pdo->prepare("SELECT type FROM reactions WHERE article_id = ? AND user_id = ?");
        $stmt->execute([$article_id, $user_id]);
        $reaction = $stmt->fetch(PDO::FETCH_ASSOC);
        return $reaction ? $reaction['type'] : null;
    } catch(PDOException $e) {
        return null;
    }
}
?>