<?php
// Vérifier que session_start() n'a pas déjà été appelé
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Inclure les fonctions
include 'functions.php';
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Blog Culture Béninoise</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        :root {
            --primary-green: #008753;
            --primary-yellow: #FCD116;
            --primary-red: #E8112D;
            --primary-white: #FFFFFF;
        }
        
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background-color: beige ;
            opacity: 0.95;
        }
        
        .navbar {
            background: linear-gradient(90deg, var(--primary-green) 0%, var(--primary-yellow) 50%, var(--primary-red) 100%);
        }
        
        .navbar-brand, .nav-link {
            color: var(--primary-white) !important;
            font-weight: bold;
        }
        
        .btn-benin {
            background-color: var(--primary-green);
            color: white;
            border: none;
        }
        
        .btn-benin:hover {
            background-color: red;
            color: white;
        }
        
        .category-card {
            transition: transform 0.3s;
            border: none;
            box-shadow: 0 4px 6px rgba(0,0,0,0.1);
        }
        
        .category-card:hover {
            transform: translateY(-5px);
        }
        
        .article-image {
            height: 200px;
            object-fit: cover;
        }
        
        .reaction-btn {
            border: none;
            background: none;
            font-size: 1.2rem;
        }
        
        footer {
            background: linear-gradient(90deg, var(--primary-green) 0%, var(--primary-yellow) 50%, var(--primary-red) 100%);
            color: white;
        }
        
        .social-icon {
            font-size: 1.5rem;
            margin: 0 10px;
            color: white;
        }
        
        .hero-section {
            padding: 40px ;
            background-size: cover;
            height: 400px;
            position: relative;
        }
        
        .hero-overlay {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(0, 0, 0, 0.6);
            background-image: url('images/paysage_cotonou.jpeg');
            background-repeat: no-repeat;
            background-position: center center;
            background-size: cover;
            
        }
        
        .admin-sidebar {
            background-color: #343a40;
            min-height: 100vh;
            font-size: 15px;
        }
        
        .admin-sidebar .nav-link {
            color: #fff !important;
            padding: 0.8rem 1rem;
        }
        
        .admin-sidebar .nav-link:hover {
            background-color: #495057;
        }
        
        .admin-sidebar .nav-link.active {
            background-color: var(--primary-green);
        }
        
        .admin-badge {
            background-color: var(--primary-yellow);
            color: #000;
            font-size: 0.7rem;
            padding: 0.2rem 0.5rem;
            border-radius: 0.25rem;
            margin-left: 0.5rem;
        }
        .image {
            width:auto ;
            height: auto ;
            margin : auto ;
            display: flex;
            justify-content: center;
        }
    </style>
</head>
<body>
    <nav class="navbar navbar-expand-lg navbar-dark">
        <div class="container">
            <a class="navbar-brand" href="index.php">
                <i class="fas fa-flag"></i> Culture Béninoise
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav me-auto">
                    <li class="nav-item">
                        <a class="nav-link" href="index.php">Accueil</a>
                    </li>
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle" href="#" id="categoriesDropdown" role="button" data-bs-toggle="dropdown">
                            Catégories
                        </a>
                        <ul class="dropdown-menu">
                            <li><a class="dropdown-item" href="categories.php?cat=1">Gastronomie</a></li>
                            <li><a class="dropdown-item" href="categories.php?cat=2">Infrastructures</a></li>
                            <li><a class="dropdown-item" href="categories.php?cat=3">Startups et Innovations</a></li>
                            <li><a class="dropdown-item" href="categories.php?cat=4">Tourisme et Histoire</a></li>
                        </ul>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="about.php">À propos</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="contact.php">Contact</a>
                    </li>
                    <?php if(isset($_SESSION['user_id']) && isset($_SESSION['is_admin']) && $_SESSION['is_admin']): ?>
                    <li class="nav-item">
                        <a class="nav-link" href="dashboard.php">
                            <i class="fas fa-cog"></i> Administration
                        </a>
                    </li>
                    <?php endif; ?>
                </ul>
                <ul class="navbar-nav">
                    <?php if(isset($_SESSION['user_id'])): ?>
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle" href="#" id="userDropdown" role="button" data-bs-toggle="dropdown">
                            <i class="fas fa-user"></i> 
                            <?php echo htmlspecialchars($_SESSION['username']); ?>
                            
                        </a>
                        <ul class="dropdown-menu dropdown-menu-end">
                            <li><a class="dropdown-item" href="profile.php">
                                <i class="fas fa-user-circle me-2"></i>Mon profil
                            </a></li>
                            
                            <li><hr class="dropdown-divider"></li>
                            <li><a class="dropdown-item" href="logout.php">
                                <i class="fas fa-sign-out-alt me-2"></i>Déconnexion
                            </a></li>
                        </ul>
                    </li>
                    <?php else: ?>
                    <li class="nav-item">
                        <a class="nav-link" href="login.php">Connexion</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="register.php">Inscription</a>
                    </li>
                    <?php endif; ?>
                </ul>
            </div>
        </div>
    </nav>