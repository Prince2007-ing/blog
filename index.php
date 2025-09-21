<?php include 'includes/header.php'; ?>
<?php include 'config/database.php'; ?>

<div class="hero-section d-flex align-items-center">
    <div class="hero-overlay"></div>
    <div class="container text-white position-relative">
        <div class="row" class="hero">
            <div class="col-lg-8 mx-auto text-center" class= "hero-content">
                <h1 class="display-4 fw-bold">Découvrez la richesse de la culture béninoise</h1>
                <p class="lead" class = "haut">Notre blog vous invite à explorer la diversité culturelle, gastronomique et historique du Bénin, joyau de l'Afrique de l'Ouest.</p>
                <a href="#categories" class="btn btn-warning btn-lg mt-3">Explorer</a>
            </div>
        </div>
    </div>
</div>

<div class="container py-5">
    <div class="row mb-5" id="categories">
        <div class="col-12 text-center">
            <h2 class="fw-bold mb-4">Nos Catégories</h2>
            <p class="lead mb-4">Découvrez la richesse du Bénin à travers nos différentes thématiques</p>
        </div>
        
        <div class="col-md-3 mb-4">
            <div class="card category-card h-100 text-center">
                <div class="card-body">
                    <i class="fas fa-utensils fa-3x text-success mb-3"></i>
                    <h5 class="card-title">Gastronomie</h5>
                    <p class="card-text">Découvrez la richesse culinaire du Bénin</p>
                    <a href="categories.php?cat=1" class="btn btn-benin">Explorer</a>
                </div>
            </div>
        </div>
        
        <div class="col-md-3 mb-4">
            <div class="card category-card h-100 text-center">
                <div class="card-body">
                    <i class="fas fa-building fa-3x text-warning mb-3"></i>
                    <h5 class="card-title">Infrastructures</h5>
                    <p class="card-text">Les réalisations et projets d'infrastructures</p>
                    <a href="categories.php?cat=2" class="btn btn-benin">Explorer</a>
                </div>
            </div>
        </div>
        
        <div class="col-md-3 mb-4">
            <div class="card category-card h-100 text-center">
                <div class="card-body">
                    <i class="fas fa-lightbulb fa-3x text-info mb-3"></i>
                    <h5 class="card-title">Startups et Innovations</h5>
                    <p class="card-text">L'écosystème des startups et innovations</p>
                    <a href="categories.php?cat=3" class="btn btn-benin">Explorer</a>
                </div>
            </div>
        </div>
        
        <div class="col-md-3 mb-4">
            <div class="card category-card h-100 text-center">
                <div class="card-body">
                    <i class="fas fa-monument fa-3x text-danger mb-3"></i>
                    <h5 class="card-title">Tourisme et Histoire</h5>
                    <p class="card-text">Sites touristiques et histoire du Bénin</p>
                    <a href="categories.php?cat=4" class="btn btn-benin">Explorer</a>
                </div>
            </div>
        </div>
    </div>
    
    <div class="row">
        <div class="col-12 text-center mb-5">
            <h2 class="fw-bold">Articles récents</h2>
        </div>
        
        <?php
        try {
            $stmt = $pdo->query("SELECT articles.*, categories.name as category_name, users.username 
                                FROM articles 
                                JOIN categories ON articles.category_id = categories.id 
                                JOIN users ON articles.author_id = users.id 
                                ORDER BY created_at DESC LIMIT 6");
            $articles = $stmt->fetchAll(PDO::FETCH_ASSOC);
            
            foreach($articles as $article):
                $content = strip_tags($article['content']);
                if(strlen($content) > 120) {
                    $content = substr($content, 0, 120) . '...';
                }
        ?>
        <div class="col-md-4 mb-4">
            <div class="card h-100">
                <?php if($article['image']): ?>
                <img src="uploads/<?= $article['image'] ?>" class="card-img-top article-image" alt="<?= $article['title'] ?>">
                <?php else: ?>
                <img src="https://placehold.co/600x400/008753/FFFFFF?text=<?= urlencode($article['title']) ?>" class="card-img-top article-image" alt="<?= $article['title'] ?>">
                <?php endif; ?>
                <div class="card-body">
                    <span class="badge bg-success mb-2"><?= $article['category_name'] ?></span>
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
    
    <div class="row mt-5">
        <div class="col-12 text-center">
            <h2 class="fw-bold mb-4">Galerie</h2>
            <p class="lead mb-4">Quelques images illustrant la richesse culturelle du Bénin</p>
            
            <section class="portfolio-section-photos">
            <h2>Le Bénin revélé</h2>
            <div class="grid-infrastructure">
                <a href="images/infrastructure_0.jpg" class="lien-conteneur-photo">
                    <img src="images/infrastructure_0.jpg" alt="image cuisinier noir">
                    <div class="photo-hover">Voir la photo</div>
                </a>
                <a href="images/infrastructure_1.jpeg" class="lien-conteneur-photo">
                    <img src="images/food_4.jpeg" alt="akassa">
                    <div class="photo-hover">Voir la photo</div>
                </a>
                <a href="images/infrastructure_2.jpeg" class="lien-conteneur-photo">
                    <img src="images/infrastructure_2.jpeg" alt="amiwô"> 
                    <div class="photo-hover">Voir la photo</div>
                </a>
                <a href="images/infrastructure_3.jpeg" class="lien-conteneur-photo">
                    <img src="images/infrastructure_3.jpeg" alt="amiwô"> 
                    <div class="photo-hover">Voir la photo</div>
                </a>
                <a href="images/infrastructure_4.JPG" class="lien-conteneur-photo">
                    <img src="images/infrastructure_4.JPG" alt="amiwô"> 
                    <div class="photo-hover">Voir la photo</div>
                </a>
                <a href="images/infrastructure_5.jpg" class="lien-conteneur-photo">
                    <img src="images/infrastructure_5.jpg" alt="amiwô"> 
                    <div class="photo-hover">Voir la photo</div>
                </a>
                <a href="images/infrastructure_6.jpg" class="lien-conteneur-photo">
                    <img src="images/infrastructure_6.jpg" alt="amiwô"> 
                    <div class="photo-hover">Voir la photo</div>
                </a>
                <a href="images/infrastructure_7.jpg" class="lien-conteneur-photo">
                    <img src="images/infrastructure_7.jpg" alt="amiwô"> 
                    <div class="photo-hover">Voir la photo</div>
                </a>
                <a href="images/infrastructure_8.jpg" class="lien-conteneur-photo">
                    <img src="images/infrastructure_8.jpg" alt="amiwô"> 
                    <div class="photo-hover">Voir la photo</div>
                </a>
                                <a href="images/infrastructure_9.jpg" class="lien-conteneur-photo">
                    <img src="images/infrastructure_9.jpg" alt="amiwô"> 
                    <div class="photo-hover">Voir la photo</div>
                </a>
                                <a href="images/infrastructure_10.jpg" class="lien-conteneur-photo">
                    <img src="images/infrastructure_10.jpg" alt="amiwô"> 
                    <div class="photo-hover">Voir la photo</div>
                </a>
                <a href="images/infrastructure_11.jpg" class="lien-conteneur-photo">
                    <img src="images/infrastructure_11.jpg" alt="amiwô"> 
                    <div class="photo-hover">Voir la photo</div>
                </a>
                 <a href="images/infrastructure_12.jpg" class="lien-conteneur-photo">
                    <img src="images/infrastructure_12.jpg" alt="amiwô"> 
                    <div class="photo-hover">Voir la photo</div>
                </a>
                 <a href="images/infrastructure_13.jpg" class="lien-conteneur-photo">
                    <img src="images/infrastructure_13.jpg" alt="amiwô"> 
                    <div class="photo-hover">Voir la photo</div>
                </a>
                                                <a href="images/infrastructure_14.jpg" class="lien-conteneur-photo">
                    <img src="images/infrastructure_14.jpg" alt="amiwô"> 
                    <div class="photo-hover">Voir la photo</div>
                </a>
                                                <a href="images/infrastructure_15.jpg" class="lien-conteneur-photo">
                    <img src="images/infrastructure_15.jpg" alt="amiwô"> 
                    <div class="photo-hover">Voir la photo</div>
                </a>
                                                <a href="images/infrastructure_10.jpg" class="lien-conteneur-photo">
                    <img src="images/infrastructure_10.jpg" alt="amiwô"> 
                    <div class="photo-hover">Voir la photo</div>
                </a>
                                                <a href="images/infrastructure_7.jpg" class="lien-conteneur-photo">
                    <img src="images/infrastructure_7.jpg" alt="amiwô"> 
                    <div class="photo-hover">Voir la photo</div>
                </a>
                                                <a href="images/infrastructure_18.jpg" class="lien-conteneur-photo">
                    <img src="images/infrastructure_18.jpg" alt="amiwô"> 
                    <div class="photo-hover">Voir la photo</div>
                </a>

                                                <a href="images/infrastructure_20.jpg" class="lien-conteneur-photo">
                    <img src="images/infrastructure_20.jpg" alt="amiwô"> 
                    <div class="photo-hover">Voir la photo</div>
                </a>
                                                <a href="images/infrastructure_21.jpg" class="lien-conteneur-photo">
                    <img src="images/infrastructure_21.jpg" alt="amiwô"> 
                    <div class="photo-hover">Voir la photo</div>
                </a>
                                                <a href="images/infrastructure_11.jpg" class="lien-conteneur-photo">
                    <img src="images/infrastructure_21.jpg" alt="amiwô"> 
                    <div class="photo-hover">Voir la photo</div>
                </a>
                                                <a href="images/infrastructure_20.jpg" class="lien-conteneur-photo">
                    <img src="images/infrastructure_15.jpg" alt="amiwô"> 
                    <div class="photo-hover">Voir la photo</div>
                </a>
                                                <a href="images/infrastructure_19.jpg" class="lien-conteneur-photo">
                    <img src="images/infrastructure_9.jpg" alt="amiwô"> 
                    <div class="photo-hover">Voir la photo</div>
                </a>

            </div>

        </section>
           
        </div>
    </div>
</div>

<?php
} catch(PDOException $e) {
    echo "Erreur: " . $e->getMessage();
}
?>

<?php include 'includes/footer.php'; ?>
<style>
    /* Grille pour les infrastructures */
.grid-infrastructure {
  display: grid;
  grid-template-columns: repeat(auto-fill, minmax(250px, 1fr));
  gap: 15px;
}
/* Conteneur photo */
.lien-conteneur-photo {
  position: relative;
  overflow: hidden;
  border-radius: 8px;
  display: block;
}

.lien-conteneur-photo img {
  width: 100%;
  height: 100%;
  object-fit: cover; /* occupe tout l’espace */
  display: block;
  transition: transform 0.5s ease;
}

/* Effet zoom au hover */
.lien-conteneur-photo:hover img {
  transform: scale(1.1);
}

.haut  {
    color: black;
    
}
.hero-content {
  background: rgba(0,0,0,0.55);
  padding: 40px 20px;
  border-radius: 10px;
  color: #fff;
  text-align: center;
  max-width: 800px;
}

.hero-content h1 {
  font-size: 3em;
  margin-bottom: 20px;
}

.hero-content p {
  font-size: 1.3em;
  margin-bottom: 25px;
}
/* Texte au survol */
.photo-hover {
  position: absolute;
  top: 0;
  left: 0;
  right: 0;
  bottom: 0;
  display: flex;
  justify-content: center;
  align-items: center;
  font-size: 1.3em;
  color: #fff;
  background-color: rgba(0, 0, 0, 0.6);
  opacity: 0;
  transition: opacity 0.4s ease;
}

/* Apparition progressive */
.lien-conteneur-photo:hover .photo-hover {
  opacity: 1;
}
</style>
<script>
document.addEventListener('DOMContentLoaded', function() {
    // Créer les éléments de la modale
    const modal = document.createElement('div');
    modal.className = 'modal';
    modal.style.cssText = `
        position: fixed;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        background-color: rgba(0, 0, 0, 0.9);
        display: flex;
        justify-content: center;
        align-items: center;
        opacity: 0;
        visibility: hidden;
        transition: opacity 0.3s ease, visibility 0.3s ease;
        z-index: 1000;
    `;

    const modalContent = document.createElement('div');
    modalContent.className = 'modal-content';
    modalContent.style.cssText = `
        position: relative;
        max-width: 90%;
        max-height: 90%;
    `;

    const modalImg = document.createElement('img');
    modalImg.className = 'modal-img';
    modalImg.style.cssText = `
        width: 100%;
        height: auto;
        max-height: 80vh;
        object-fit: contain;
    `;

    const closeBtn = document.createElement('span');
    closeBtn.className = 'modal-close';
    closeBtn.innerHTML = '&times;';
    closeBtn.style.cssText = `
        position: absolute;
        top: -40px;
        right: 0;
        color: white;
        font-size: 35px;
        font-weight: bold;
        cursor: pointer;
        transition: color 0.3s ease;
    `;

    // Assembler la modale
    modalContent.appendChild(modalImg);
    modalContent.appendChild(closeBtn);
    modal.appendChild(modalContent);
    document.body.appendChild(modal);

    // Ajouter un style pour le survol du bouton de fermeture
    closeBtn.addEventListener('mouseover', function() {
        this.style.color = '#ff5252';
    });
    
    closeBtn.addEventListener('mouseout', function() {
        this.style.color = 'white';
    });

    // Fonction pour ouvrir la modale
    function openModal(imgSrc, altText) {
        modalImg.src = imgSrc;
        modalImg.alt = altText;
        modal.style.opacity = '1';
        modal.style.visibility = 'visible';
        document.body.style.overflow = 'hidden'; // Empêcher le défilement
    }

    // Fonction pour fermer la modale
    function closeModal() {
        modal.style.opacity = '0';
        modal.style.visibility = 'hidden';
        setTimeout(() => {
            document.body.style.overflow = ''; // Rétablir le défilement
        }, 300);
    }

    // Ajouter les écouteurs d'événements aux images
    const imageLinks = document.querySelectorAll('.lien-conteneur-photo');
    imageLinks.forEach(link => {
        link.addEventListener('click', function(e) {
            e.preventDefault();
            const img = this.querySelector('img');
            openModal(this.href, img.alt);
        });
    });

    // Fermer la modale en cliquant sur la croix
    closeBtn.addEventListener('click', closeModal);

    // Fermer la modale en cliquant à l'extérieur de l'image
    modal.addEventListener('click', function(e) {
        if (e.target === modal) {
            closeModal();
        }
    });

    // Fermer la modale avec la touche Échap
    document.addEventListener('keydown', function(e) {
        if (e.key === 'Escape' && modal.style.visibility === 'visible') {
            closeModal();
        }
    });
});
</script>