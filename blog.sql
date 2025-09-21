-- Création de la base de données
CREATE DATABASE IF NOT EXISTS blog;
USE blog;

-- Table des utilisateurs
CREATE TABLE users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) NOT NULL UNIQUE,
    email VARCHAR(100) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    profile_picture VARCHAR(255) DEFAULT 'default.jpg',
    is_admin BOOLEAN DEFAULT FALSE,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Table des catégories
CREATE TABLE categories (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(50) NOT NULL UNIQUE,
    description TEXT
);

-- Insertion des catégories
INSERT INTO categories (name, description) VALUES
('Gastronomie', 'Découvrez la richesse culinaire du Bénin'),
('Infrastructures', 'Les réalisations et projets d''infrastructures au Bénin'),
('Startups et Innovations', 'L''écosystème des startups et innovations béninoises'),
('Tourisme et Histoire', 'Sites touristiques et histoire du Bénin');

-- Table des articles
CREATE TABLE articles (
    id INT AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(255) NOT NULL,
    content TEXT NOT NULL,
    image VARCHAR(255),
    category_id INT,
    author_id INT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (category_id) REFERENCES categories(id),
    FOREIGN KEY (author_id) REFERENCES users(id)
);

-- Table des commentaires
CREATE TABLE comments (
    id INT AUTO_INCREMENT PRIMARY KEY,
    article_id INT,
    user_id INT,
    content TEXT NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (article_id) REFERENCES articles(id),
    FOREIGN KEY (user_id) REFERENCES users(id)
);

-- Table des réactions
CREATE TABLE reactions (
    id INT AUTO_INCREMENT PRIMARY KEY,
    article_id INT,
    user_id INT,
    type ENUM('love', 'funny', 'surprised') NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (article_id) REFERENCES articles(id),
    FOREIGN KEY (user_id) REFERENCES users(id),
    UNIQUE KEY unique_reaction (article_id, user_id)
);

-- Table des messages de contact
CREATE TABLE contact_messages (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(100) NOT NULL,
    subject VARCHAR(255) NOT NULL,
    message TEXT NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Insertion d'utilisateurs par défaut
-- Mot de passe pour admin: admin123
-- Mot de passe pour user1: user1123
-- Mot de passe pour user2: user2123
INSERT INTO users (username, email, password, is_admin) VALUES
('admin', 'admin@beninculture.com', '$2y$10$r3B7XU5Wkf6VQ1ZzY8JQe.FcK9LmNpQs1WbR2sT3UvWxYzA1B2C3D', TRUE),
('user1', 'user1@beninculture.com', '$2y$10$XcZ7Vp9WqRt2YsT1UvWxYzA1B2C3D4E5F6G7H8I9J0K1L2M3N4O5P', FALSE),
('user2', 'user2@beninculture.com', '$2y$10$AbCdEfGhIjKlMnOpQrStUvWxYzA1B2C3D4E5F6G7H8I9J0K1L2M3N4', FALSE);

-- Insertion d'articles d'exemple
INSERT INTO articles (title, content, image, category_id, author_id) VALUES
('Le délicieux Akassa béninois', 'Le Akassa est un plat traditionnel béninois à base de maïs fermenté. Préparé avec soin, il accompagne généralement des sauces à base de poisson ou de viande. Un véritable délice pour les papilles! La préparation demande du temps et de la patience, mais le résultat en vaut vraiment la peine. Les saveurs uniques de ce plat en font une spécialité culinaire appréciée dans tout le pays et au-delà des frontières.', 'akassa.jpg', 1, 1),
('Nouveau stade de l''amitié à Cotonou', 'Le Bénin s''est doté d''un nouveau stade ultramoderne d''une capacité de 50 000 places. Cette infrastructure sportive de classe internationale accueillera les plus grands événements sportifs de la sous-région. Le stade comprend des équipements dernier cri, des loges VIP, et répond aux normes internationales les plus exigeantes. Ce projet s''inscrit dans la vision de développement des infrastructures sportives du pays.', 'stade_cotonou.jpg', 2, 1),
('La startup BéninTech révolutionne l''agriculture', 'BéninTech a développé une application qui connecte directement les agriculteurs aux acheteurs, éliminant les intermédiaires et augmentant les profits des producteurs. Une innovation qui change la vie des agriculteurs béninois! La plateforme permet également aux agriculteurs d''accéder à des prévisions météorologiques, des conseils agricoles et des informations sur les prix du marché en temps réel.', 'benintech.jpg', 3, 1),
('Visite du Palais Royal d''Abomey', 'Le Palais Royal d''Abomey, classé au patrimoine mondial de l''UNESCO, offre un voyage fascinant dans l''histoire du Royaume du Dahomey. Découvrez les trésors historiques de cette merveille architecturale. Les visiteurs peuvent admirer les bas-reliefs racontant l''histoire du royaume, les tombes royales et les objets ayant appartenu aux différents rois qui se sont succédé.', 'palais_abomey.jpg', 4, 1),
('Le marché de Dantokpa: cœur économique de Cotonou', 'Avec ses 20 hectares, le marché Dantokpa est le plus grand marché d''Afrique de l''Ouest. On y trouve absolument de tout: des produits alimentaires, des vêtements, des articles de maison, des produits artisanaux et bien plus encore. Une visite à Dantokpa est une expérience sensorielle unique, avec ses couleurs, ses odeurs et son animation caractéristique.', 'marche_dantokpa.jpg', 1, 1),
('Le pont de la Sémé: ouvrage d''art stratégique', 'Le pont de la Sémé, reliant le Bénin au Nigeria, est un ouvrage d''art moderne qui facilite les échanges commerciaux entre les deux pays. Long de 1,5 km, ce pont a considérablement réduit le temps de traversée et boosté l''économie frontalière. Il représente une avancée majeure dans les infrastructures de transport de la sous-région.', 'pont_seme.jpg', 2, 1);