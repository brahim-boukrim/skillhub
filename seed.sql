SET NAMES utf8mb4;
USE skillhub_db;

INSERT INTO categories (nom) VALUES
('Développement Web'),
('Design'),
('Marketing Digital'),
('Data'),
('Management');

INSERT INTO formateurs (formateur_nom, email) VALUES
('Samir Benali', 'samir.benali@skillhub.ma'),
('Leila Mansouri', 'leila.mansouri@skillhub.ma'),
('Youssef El Idrissi', 'youssef.elidrissi@skillhub.ma'),
('Nadia Chraibi', 'nadia.chraibi@skillhub.ma'),
('Omar Tazi', 'omar.tazi@skillhub.ma');

INSERT INTO formations
(intitule, descript, categorie_id, formateur_id, niveau, duree_heures, prix, date_debut, nombre_places, image_url, statut)
VALUES
('HTML5 et CSS3 : les fondamentaux',
 'Apprenez à structurer et styliser des pages web responsives avec HTML5 et CSS3.',
 1, 1, 'Débutant', 30, 1500.00, '2027-01-12', 20, 'https://picsum.photos/seed/html-css/600/400', 'Disponible'),

('PHP et MySQL avec PDO',
 'Développez une application web dynamique en PHP natif connectée à MySQL via PDO.',
 1, 1, 'Intermédiaire', 45, 2800.00, '2027-01-19', 15, 'https://picsum.photos/seed/php-pdo/600/400', 'Disponible'),

('JavaScript moderne (ES6+)',
 'Maîtrisez les concepts avancés de JavaScript : modules, asynchrone et manipulation du DOM.',
 1, 3, 'Avancé', 40, 2500.00, '2027-02-02', 12, 'https://picsum.photos/seed/js-es6/600/400', 'Complet'),

('Introduction à l''UI/UX Design',
 'Découvrez les principes de la conception d''interfaces centrées sur l''utilisateur.',
 2, 2, 'Débutant', 24, 1800.00, '2027-01-26', 18, 'https://picsum.photos/seed/ui-ux/600/400', 'Disponible'),

('Figma : prototypage avancé',
 'Créez des prototypes interactifs et des systèmes de design réutilisables avec Figma.',
 2, 2, 'Intermédiaire', 28, 2200.00, '2027-02-09', 14, 'https://picsum.photos/seed/figma/600/400', 'Disponible'),

('Identité visuelle et branding',
 'Concevez une identité de marque cohérente : logo, charte graphique et supports.',
 2, 4, 'Avancé', 35, 3000.00, '2027-03-02', 10, 'https://picsum.photos/seed/branding/600/400', 'Annulé'),

('SEO : référencement naturel',
 'Optimisez la visibilité d''un site web dans les moteurs de recherche.',
 3, 4, 'Débutant', 20, 1600.00, '2027-01-14', 25, 'https://picsum.photos/seed/seo/600/400', 'Disponible'),

('Publicité sur les réseaux sociaux',
 'Planifiez, lancez et mesurez des campagnes payantes sur Facebook, Instagram et TikTok.',
 3, 4, 'Intermédiaire', 25, 2000.00, '2027-02-16', 20, 'https://picsum.photos/seed/social-ads/600/400', 'Disponible'),

('Analyse de données avec Python',
 'Manipulez et visualisez des données avec Python, pandas et matplotlib.',
 4, 3, 'Intermédiaire', 50, 3200.00, '2027-01-21', 16, 'https://picsum.photos/seed/python-data/600/400', 'Disponible'),

('SQL pour l''analyse de données',
 'Interrogez des bases de données avec SQL : jointures, agrégations et sous-requêtes.',
 4, 1, 'Débutant', 22, 1400.00, '2027-02-04', 22, 'https://picsum.photos/seed/sql-data/600/400', 'Complet'),

('Machine Learning appliqué',
 'Construisez et évaluez des modèles de machine learning sur des cas concrets.',
 4, 3, 'Avancé', 60, 4500.00, '2027-03-09', 12, 'https://picsum.photos/seed/ml/600/400', 'Disponible'),

('Leadership et gestion d''équipe',
 'Développez vos compétences de management : communication, délégation et motivation.',
 5, 5, 'Intermédiaire', 21, 2600.00, '2027-01-28', 18, 'https://picsum.photos/seed/leadership/600/400', 'Disponible'),

('Gestion de projet Agile (Scrum)',
 'Pilotez des projets avec Scrum : rôles, cérémonies, backlog et sprints.',
 5, 5, 'Débutant', 18, 1900.00, '2027-02-11', 24, 'https://picsum.photos/seed/scrum/600/400', 'Disponible');