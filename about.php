<?php include 'includes/header.php'; ?>

<div class="container py-5">
    <div class="row mb-5">
        <div class="col-12 text-center">
            <h1 class="fw-bold">À propos de nous</h1>
            <p class="lead">Découvrez l'équipe derrière ce blog dédié à la promotion de la culture béninoise</p>
        </div>
    </div>
    
    <div class="row mb-5">
        <div class="col-lg-6 mx-auto text-center">
            <h2 class="fw-bold mb-4">Notre mission</h2>
            <p class="fs-5">Notre blog a pour objectif de promouvoir et valoriser la riche culture béninoise à travers le monde. Nous souhaitons partager les trésors gastronomiques, historiques, touristiques et innovants de notre beau pays.</p>
        </div>
    </div>
    
    <div class="row mb-4">
        <div class="col-12 text-center">
            <h2 class="fw-bold mb-5">Notre équipe</h2>
        </div>
        
        <div class="col-md-4 mb-4">
            <div class="card text-center h-100">
                <a href="images/Prince.jpg" class="lien-conteneur-photo">
                    <img src="images/Prince.jpg" class="card-img-top rounded-circle mx-auto mt-4" alt="Développeur 1" style="width: 200px; height: 200px; object-fit: cover;">
                    <div class="photo-hover"></div>
                </a>
                
                <div class="card-body">
                    <h5 class="card-title">DJOMAMOU Prince Bignon</h5>
                    <p class="card-text">Elève-Ingénieur en mathématiques et modélisation. Développeur backend et data-scientist, passionné par la culture béninoise et les technologies web.</p>
                    <div class="d-flex justify-content-center">
                        <a href="#" class="btn btn-sm btn-outline-primary me-2"><i class="fab fa-linkedin"></i></a>
                        <a href="#" class="btn btn-sm btn-outline-info me-2"><i class="fab fa-facebook"></i></a>
                        <a href="#" class="btn btn-sm btn-outline-dark"><i class="fab fa-github"></i></a>
                    </div>
                </div>
            </div>
        </div>
        
        <div class="col-md-4 mb-4">
            <div class="card text-center h-100">
                <a href="images/Danny_Ing.jpg" class="lien-conteneur-photo">
                    <img src="images/Danny_Ing.jpg" class="card-img-top rounded-circle mx-auto mt-4" alt="Développeur 2" style="width: 200px; height: 200px; object-fit: cover;">
                    <div class="photo-hover"></div>
                </a>
                
                <div class="card-body">
                    <h5 class="card-title">BOCO Daniel Tchégnon</h5>
                    <p class="card-text">Elève-Ingénieur en mathématiques et modélisation. Développeur frontend et data-analyst, passionné de l'IA ; amoureux du patrimoine culturel béninois.</p>
                    <div class="d-flex justify-content-center">
                        <a href="www.linkedin.com/in/daniel-boco" class="btn btn-sm btn-outline-primary me-2"><i class="fab fa-linkedin"></i></a>
                        <a href="#" class="btn btn-sm btn-outline-info me-2"><i class="fab fa-facebook"></i></a>
                        <a href="#" class="btn btn-sm btn-outline-dark"><i class="fab fa-github"></i></a>
                    </div>
                </div>
            </div>
        </div>
        
        <div class="col-md-4 mb-4">
            <div class="card text-center h-100">
                <a href="images/Geoffroy.jpg" class="lien-conteneur-photo">
                     <img src="images/Geoffroy.jpg" class="card-img-top rounded-circle mx-auto mt-4" alt="Développeur 3" style="width: 200px; height: 200px; object-fit: cover;">
                     <div class="photo-hover"></div>
                </a>
               
                <div class="card-body">
                    <h5 class="card-title">NOUGNITO Géoffroy</h5>
                    <p class="card-text">Elève-Ingénieur en énergies et procédés. Expert en base de données et en programmation arduino, interressé par le développement web ,féru d'histoire béninoise</p>
                    <div class="d-flex justify-content-center">
                        <a href="#" class="btn btn-sm btn-outline-primary me-2"><i class="fab fa-linkedin"></i></a>
                        <a href="#" class="btn btn-sm btn-outline-info me-2"><i class="fab fa-facebook"></i></a>
                        <a href="#" class="btn btn-sm btn-outline-dark"><i class="fab fa-github"></i></a>
                    </div>
                </div>
            </div>
        </div>
        </div>
        <div class="row col-lg-8 mx-auto">
            <div class="card text-center h-100">
                <a href="images/Logo_1.png" class="lien-conteneur-photo">
                    <img src="images/Logo_1.png" class="card-img-top rounded-circle mx-auto mt-4" alt="Développeur 1" style="width: 200px; height: 200px; object-fit: cover;">
                    <div class="photo-hover"></div>
                </a>
                
                <div class="card-body", class = "bouge">
                    <h5 class="card-title">ZEKPA Darius</h5>
                    <p class="card-text"> Développeur full-stack, web et mobile à COSIT Bénin, passionné par les solutions innovantes.</p>
                    <div class="d-flex justify-content-center">
                        <a href="#" class="btn btn-sm btn-outline-primary me-2"><i class="fab fa-linkedin"></i></a>
                        <a href="#" class="btn btn-sm btn-outline-info me-2"><i class="fab fa-facebook"></i></a>
                        <a href="#" class="btn btn-sm btn-outline-dark"><i class="fab fa-github"></i></a>
                    </div>
                </div>
            </div>
        </div>
    <br><br>
        <div class="row">
          <div class="col-lg-8 mx-auto">
            <div class="card bg-light">
                <div class="card-body text-center">
                    <h3 class="card-title mb-3">Notre engagement</h3>
                    <p class="card-text fs-5">Nous nous engageons à présenter un contenu authentique, diversifié et de qualité qui reflète la richesse de la culture béninoise. Notre objectif est de créer une plateforme où chaque béninois et ami du Bénin peut découvrir, apprendre et partager.</p>
                    <a href="contact.php" class="btn btn-benin btn-lg mt-3">Nous contacter</a>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include 'includes/footer.php'; ?>

<style>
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
opacity:1;
}
.bouge {
    display: flex ;
    flex-direction: row;
    justify-content: center;
}
</style>