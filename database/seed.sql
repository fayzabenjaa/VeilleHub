INSERT INTO formateurs (nom, prnom, email) values
('fayza', 'benjaa', 'fayzabenjaa@gmail.com'),
('douae', 'aghmir', 'douaeaghmir@gmail.com'),
('hafsa', 'boukniter', 'hafsaboukniter@gmail.com');


INSERT INTO apprenants (nom_prenom, email) VALUES
('Salma Errak', 'salmaerrak@gmail.com'),
('Ilyas Rostom', 'ilyasrostom@gmail.com'),
('Sara Amrani', 'saraamrani@gmail.com'),
('Youssef Alaoui', 'youssefalaoui@gmail.com'),
('Nour El Idrissi', 'noureld@gmail.com'),
('Adam Benali', 'adambenali@gmail.com'),
('Lina Berrada', 'linaberrada@gmail.com'),
('Mehdi Tazi', 'mehditazi@gmail.com'),
('Aya Mansouri', 'ayamansouri@gmail.com'),
('Omar Fassi', 'omarfassi@gmail.com'),
('Imane Chraibi', 'imanechraibi@gmail.com'),
('Hamza Naciri', 'hamzanaciri@gmail.com');


INSERT INTO sujets (titre, categorie, difficulte, description, formateur_id) VALUES
('SQL : CREATE TABLE et contraintes', 'bdd', 1, 'Créer une table avec ses contraintes et ses clés étrangères.', 2),
('SQL : CRUD', 'bdd', 1, 'Manipuler les données avec INSERT, SELECT, UPDATE et DELETE.', 3),
('SQL : Jointures', 'bdd', 2, 'Utiliser INNER JOIN et LEFT JOIN pour relier plusieurs tables.', 2),
('SQL : GROUP BY et HAVING', 'bdd', 2, 'Regrouper les données et filtrer les résultats avec des fonctions agrégées.', 3),
('JavaScript : DOM', 'front', 2, 'Manipuler les éléments HTML avec JavaScript.', 1),
('JavaScript : Events', 'front', 2, 'Gérer les événements click, submit et input.', 1),
('PHP : PDO', 'back', 2, 'Connecter PHP à MySQL et exécuter des requêtes avec PDO.', 1),
('HTTP et HTTPS', 'outils', 1, 'Comprendre les requêtes HTTP, les réponses et le chiffrement HTTPS.', 3),
('PHP : GET et POST', 'back', 2, 'Récupérer et traiter les données envoyées par un formulaire.', 2),
('Méthode Agile et Scrum', 'soft_skills', 2, 'Comprendre les principes Agile, les rôles Scrum, les sprints et les cérémonies.', 2);


INSERT INTO presentations
(apprenant_id, sujet_id, date_presentation, note, feedback)
VALUES
(3, 1, '2026-12-15', 16.50, 'Très bonne maîtrise des contraintes SQL.'),
(4, 2, '2026-12-17', 14.00, 'Bonne compréhension du CRUD.'),
(5, 3, '2026-12-20', 17.00, 'Très bonne utilisation des jointures.'),
(6, 4, '2026-12-16', 15.50, 'Bonne maîtrise de GROUP BY et HAVING.'),
(7, 5, '2026-11-15', 18.00, 'Excellente manipulation du DOM.'),
(8, 6, '2026-11-10', 13.50, 'Bonne gestion des événements JavaScript.'),
(9, 8, '2026-12-25', 16.00, 'Bonne compréhension de HTTP et HTTPS.'),
(10, 10, '2026-11-28', 12.50, 'Compréhension de PHP GET et POST.'),
(11, 1, '2026-12-16', 15.00, 'Bon travail sur les contraintes SQL.'),
(12, 2, '2026-12-18', NULL, 'Présentation non encore évaluée.'),
(13, 3, '2026-12-20', NULL, 'En attente de notation.'),
(3, 4, '2026-12-17', 17.50, 'Très bonne analyse des données.'),
(4, 5, '2026-11-17', 14.50, 'Bonne manipulation des éléments HTML.'),
(5, 6, '2026-11-18', NULL, 'Présentation en attente d evaluation.'),
(6, 8, '2026-11-18', 16.00, 'Bonne compréhension des protocoles web.');
