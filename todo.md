# TODO — TD E-commerce FlightPHP

<!-- saleem -->
**Projet :** ecommerce  
**Framework :** FlightPHP 3  
**Architecture :** MVC  
**Base de données :** SQLite  
**Template :** Hexashop

---

# ÉTAPE 0 — Mise en place et configuration

## 0.1 Préparation du projet
- [ ] Vérifier l'arborescence du projet
- [ ] Vérifier `composer.json`
- [ ] Installer les dépendances avec `composer install`
- [ ] Générer l'autoload avec `composer dump-autoload`
- [ ] Vérifier le chargement de FlightPHP

## 0.2 Configuration
- [ ] Remplir `app/config/config.php`
- [ ] Configurer la connexion PDO SQLite
- [ ] Configurer les paramètres PDO
- [ ] Configurer le chemin des vues
- [ ] Configurer les chemins nécessaires au projet
- [ ] Remplir `app/config/routes.php`
- [ ] Organiser le chargement des routes et de la configuration dans `public/index.php`
- [ ] Configurer le démarrage de FlightPHP

## 0.3 Préparation du template
- [ ] Copier les assets Hexashop dans `public/assets/`
- [ ] Récupérer les fichiers `index.html`, `products.html` et `single-product.html`
- [ ] Identifier les parties communes du template
- [ ] Vérifier les chemins CSS, JavaScript, images et fonts
- [ ] Remplacer les chemins relatifs par des chemins absolus `/assets/...`

## 0.4 Layout public
- [ ] Remplir `app/views/layout.php`
- [ ] Remplir `app/views/partials/header.php`
- [ ] Remplir `app/views/partials/footer.php`
- [ ] Remplir `app/views/home.php`
- [ ] Séparer le header, le footer et le contenu
- [ ] Préparer le système de rendu commun des pages
- [ ] Vérifier l'intégration du template

## 0.5 Vérification
- [ ] Lancer `php -S localhost:8000 -t public`
- [ ] Vérifier l'affichage de l'accueil
- [ ] Vérifier le CSS et les images
- [ ] Vérifier les scripts JavaScript
- [ ] Vérifier la navigation

---

# ÉTAPE 1 — Base de données et catégories

## 1.1 Création de la base
- [ ] Remplir `sql/schema.sql`
- [ ] Créer la table `categorie`
- [ ] Définir les colonnes `id` et `nom`
- [ ] Définir la clé primaire
- [ ] Insérer les catégories Men's, Women's et Kid's
- [ ] Créer la base `database/shop.sqlite`
- [ ] Vérifier la création de la table et les données

Commande :

`sqlite3 database/shop.sqlite < sql/schema.sql`

## 1.2 Modèle catégorie
- [ ] Remplir `app/Models/CategorieModel.php`
- [ ] Créer la méthode de récupération de toutes les catégories
- [ ] Créer la méthode de récupération d'une catégorie par ID
- [ ] Utiliser PDO et les requêtes préparées lorsque nécessaire
- [ ] Retourner les résultats

## 1.3 Contrôleur catégorie
- [ ] Remplir `app/Controllers/CategorieController.php`
- [ ] Récupérer les catégories depuis le modèle
- [ ] Préparer les données pour les vues
- [ ] Gérer l'affichage des catégories

## 1.4 Menu dynamique
- [ ] Remplacer les catégories statiques dans `partials/header.php`
- [ ] Récupérer les catégories depuis la base
- [ ] Générer le menu avec `foreach`
- [ ] Créer les liens `/categorie/{id}`

## 1.5 Vérification
- [ ] Vérifier l'affichage des catégories
- [ ] Ajouter une quatrième catégorie directement dans SQLite
- [ ] Recharger la page
- [ ] Vérifier son apparition automatique dans le menu

---

# ÉTAPE 2 — Produits par catégorie

## 2.1 Base de données
- [ ] Ajouter la table `produit` dans `sql/schema.sql`
- [ ] Définir les colonnes :
  - `id`
  - `nom`
  - `prix`
  - `description`
  - `note`
  - `photo`
  - `categorie_id`
- [ ] Définir la clé primaire
- [ ] Définir la clé étrangère vers `categorie(id)`
- [ ] Insérer au moins 3 produits par catégorie
- [ ] Associer les images du template
- [ ] Vérifier les données

## 2.2 Modèle produit
- [ ] Remplir `app/Models/ProduitModel.php`
- [ ] Créer la méthode `parCategorie($id)`
- [ ] Récupérer les produits d'une catégorie
- [ ] Utiliser une requête préparée
- [ ] Créer la méthode de récupération de tous les produits
- [ ] Créer la méthode de récupération d'un produit par ID

## 2.3 Contrôleur produit
- [ ] Remplir `app/Controllers/ProduitController.php`
- [ ] Récupérer les produits depuis `ProduitModel`
- [ ] Récupérer le nom de la catégorie
- [ ] Préparer les données pour la vue
- [ ] Gérer les catégories inexistantes

## 2.4 Vue des produits
- [ ] Remplir `app/views/produits.php`
- [ ] Reprendre la présentation de `products.html`
- [ ] Afficher les photos
- [ ] Afficher les noms
- [ ] Afficher les prix
- [ ] Afficher les étoiles selon les notes
- [ ] Afficher le nom de la catégorie comme titre
- [ ] Utiliser `foreach`
- [ ] Échapper les textes avec `htmlspecialchars()`

## 2.5 Routes et vérification
- [ ] Déclarer la route `/categorie/@id:[0-9]+`
- [ ] Relier la route au contrôleur
- [ ] Tester chaque catégorie
- [ ] Vérifier les produits affichés
- [ ] Vérifier les photos et les prix
- [ ] Tester une catégorie inexistante

---

# ÉTAPE 3 — Fiche produit

## 3.1 Modèle
- [ ] Ajouter la méthode `fiche($id)` dans `ProduitModel.php`
- [ ] Récupérer un produit par son identifiant
- [ ] Utiliser une requête préparée
- [ ] Retourner le produit ou `null`

## 3.2 Contrôleur
- [ ] Ajouter la méthode d'affichage de la fiche dans `ProduitController.php`
- [ ] Récupérer le produit demandé
- [ ] Vérifier son existence
- [ ] Utiliser `Flight::notFound()` si absent
- [ ] Transmettre les données à la vue

## 3.3 Vue fiche produit
- [ ] Remplir `app/views/fiche.php`
- [ ] Reprendre la structure de `single-product.html`
- [ ] Afficher le nom
- [ ] Afficher le prix
- [ ] Afficher les étoiles
- [ ] Afficher la description
- [ ] Afficher la photo
- [ ] Conserver les boutons de quantité
- [ ] Conserver `quantity.js`
- [ ] Vérifier le calcul dynamique du Total

## 3.4 Navigation
- [ ] Rendre les photos des produits cliquables
- [ ] Rendre les icônes œil cliquables
- [ ] Diriger vers `/produit/{id}`

## 3.5 Vérification
- [ ] Tester plusieurs fiches
- [ ] Tester un produit inexistant
- [ ] Tester les boutons de quantité
- [ ] Vérifier le calcul du Total

---

# ÉTAPE 4 — Backoffice : ajout et liste des produits

## 4.1 Layout administration
- [ ] Remplir `app/views/admin/layout.php`
- [ ] Créer un layout simple avec Bootstrap
- [ ] Préparer la navigation du backoffice
- [ ] Préparer l'affichage des messages

## 4.2 Liste des produits
- [ ] Remplir `app/views/admin/produits/liste.php`
- [ ] Ajouter la méthode nécessaire dans `ProduitModel.php`
- [ ] Ajouter la méthode correspondante dans `AdminProduitController.php`
- [ ] Créer la route GET `/admin/produits`
- [ ] Récupérer tous les produits
- [ ] Récupérer leurs catégories
- [ ] Afficher un tableau :
  - ID
  - Nom
  - Prix
  - Catégorie
- [ ] Prévoir les actions Modifier et Supprimer

## 4.3 Formulaire d'ajout
- [ ] Remplir `app/views/admin/produits/form.php`
- [ ] Créer la route GET `/admin/produits/ajout`
- [ ] Ajouter le champ nom
- [ ] Ajouter le champ prix
- [ ] Ajouter le champ description
- [ ] Ajouter le champ note
- [ ] Ajouter la sélection de catégorie
- [ ] Ajouter le champ photo
- [ ] Ajouter `enctype="multipart/form-data"`

## 4.4 Enregistrement
- [ ] Créer la route POST `/admin/produits/ajout`
- [ ] Ajouter la méthode correspondante dans `AdminProduitController.php`
- [ ] Récupérer les données du formulaire
- [ ] Récupérer le fichier avec `$_FILES`
- [ ] Générer un nom unique pour la photo
- [ ] Déplacer la photo dans `public/uploads/`
- [ ] Insérer les informations dans SQLite
- [ ] Rediriger vers `/admin/produits`

## 4.5 Vérification
- [ ] Tester l'affichage de la liste
- [ ] Ajouter un produit
- [ ] Vérifier son enregistrement dans SQLite
- [ ] Vérifier son affichage dans le backoffice
- [ ] Vérifier sa photo sur le site

---

# ÉTAPE 5 — Modification des produits

## 5.1 Accès à la modification
- [ ] Ajouter un bouton Modifier sur chaque ligne
- [ ] Transmettre l'identifiant du produit
- [ ] Créer la route GET `/admin/produits/@id/modifier`

## 5.2 Formulaire prérempli
- [ ] Récupérer le produit depuis `ProduitModel`
- [ ] Réutiliser `app/views/admin/produits/form.php`
- [ ] Préremplir les champs
- [ ] Afficher la photo actuelle
- [ ] Permettre de conserver l'ancienne photo

## 5.3 Mise à jour
- [ ] Créer la route POST `/admin/produits/@id/modifier`
- [ ] Ajouter la méthode de modification dans `AdminProduitController.php`
- [ ] Récupérer les nouvelles données
- [ ] Gérer éventuellement une nouvelle photo
- [ ] Effectuer la requête SQL UPDATE
- [ ] Gérer le remplacement éventuel de l'ancienne photo
- [ ] Rediriger vers `/admin/produits`

## 5.4 Vérification
- [ ] Modifier le nom
- [ ] Modifier le prix
- [ ] Modifier la description
- [ ] Modifier la catégorie
- [ ] Tester le remplacement de photo
- [ ] Tester la conservation de l'ancienne photo
- [ ] Vérifier les modifications dans SQLite

---

# ÉTAPE 6 — Suppression et photos multiples

## 6.1 Suppression des produits
- [ ] Ajouter un bouton Supprimer dans la liste
- [ ] Ajouter une confirmation JavaScript avec `confirm()`
- [ ] Utiliser un formulaire POST
- [ ] Créer la route POST de suppression
- [ ] Ajouter la méthode correspondante dans `AdminProduitController.php`
- [ ] Récupérer l'identifiant du produit
- [ ] Récupérer les photos associées
- [ ] Supprimer les fichiers correspondants dans `public/uploads/`
- [ ] Supprimer les données associées
- [ ] Supprimer le produit de SQLite
- [ ] Rediriger vers la liste

## 6.2 Table photo_produit
- [ ] Ajouter la table `photo_produit` dans `sql/schema.sql`
- [ ] Définir les colonnes :
  - `id`
  - `produit_id`
  - `fichier`
- [ ] Définir les clés étrangères
- [ ] Vérifier les relations entre les tables

## 6.3 Modèle photo
- [ ] Remplir `app/Models/PhotoModel.php`
- [ ] Créer la méthode d'ajout d'une photo
- [ ] Créer la méthode de récupération des photos d'un produit
- [ ] Créer la méthode de suppression des photos d'un produit
- [ ] Gérer les requêtes SQL correspondantes

## 6.4 Upload multiple
- [ ] Modifier le formulaire pour accepter `photos[]`
- [ ] Ajouter l'attribut `multiple`
- [ ] Récupérer plusieurs fichiers
- [ ] Générer un nom unique pour chaque photo
- [ ] Déplacer les fichiers dans `public/uploads/`
- [ ] Enregistrer les photos dans `photo_produit`

## 6.5 Affichage multiple
- [ ] Récupérer toutes les photos d'un produit
- [ ] Modifier `app/views/fiche.php`
- [ ] Afficher toutes les photos
- [ ] Reprendre la présentation des images de `single-product.html`

## 6.6 Vérification
- [ ] Ajouter un produit avec plusieurs photos
- [ ] Vérifier l'enregistrement des photos
- [ ] Vérifier leur affichage
- [ ] Supprimer un produit
- [ ] Vérifier la suppression de ses lignes photo_produit
- [ ] Vérifier la suppression physique de ses fichiers

---

# ÉTAPE 7 — CRUD catégorie et validations

## 7.1 Gestion des catégories
- [ ] Remplir `app/views/admin/categories/liste.php`
- [ ] Remplir `app/views/admin/categories/form.php`
- [ ] Remplir `app/Controllers/AdminCategorieController.php`
- [ ] Ajouter la méthode de création dans `CategorieModel.php`
- [ ] Ajouter la méthode de modification
- [ ] Ajouter la méthode de suppression
- [ ] Créer la route GET de la liste
- [ ] Créer la route GET d'ajout
- [ ] Créer la route POST d'ajout
- [ ] Créer la route GET de modification
- [ ] Créer la route POST de modification
- [ ] Créer la route POST de suppression

## 7.2 Protection de suppression
- [ ] Vérifier si une catégorie contient des produits
- [ ] Refuser la suppression si elle contient des produits
- [ ] Afficher un message d'erreur explicite
- [ ] Autoriser la suppression si aucun produit n'y est associé

## 7.3 Validation des produits
- [ ] Vérifier que le nom est obligatoire
- [ ] Vérifier que le prix est numérique avec `is_numeric()`
- [ ] Vérifier que le prix est strictement supérieur à 0
- [ ] Vérifier que deux photos minimum sont fournies
- [ ] Appliquer les validations à l'ajout
- [ ] Appliquer les validations à la modification

## 7.4 Gestion des erreurs
- [ ] Afficher les messages d'erreur
- [ ] Réafficher le formulaire en cas d'erreur
- [ ] Conserver les valeurs déjà saisies
- [ ] Conserver les données existantes lors d'une modification
- [ ] Ne rien enregistrer si les validations échouent
- [ ] Éviter de conserver inutilement les fichiers uploadés en cas d'échec

## 7.5 Vérification
- [ ] Tester l'ajout d'une catégorie
- [ ] Tester sa modification
- [ ] Tester sa suppression
- [ ] Tester la protection de suppression
- [ ] Tester un nom vide
- [ ] Tester un prix non numérique
- [ ] Tester un prix égal à zéro
- [ ] Tester un prix négatif
- [ ] Tester une seule photo
- [ ] Tester deux photos ou plus
- [ ] Vérifier la conservation des valeurs après une erreur

---

# ÉTAPE 8 — Authentification administrateur

## 8.1 Modèle utilisateur
- [ ] Remplir `app/Models/UserModel.php`
- [ ] Préparer la récupération d'un utilisateur
- [ ] Préparer la vérification des identifiants
- [ ] Gérer les mots de passe de manière sécurisée

## 8.2 Contrôleur d'authentification
- [ ] Remplir `app/Controllers/AuthController.php`
- [ ] Gérer l'affichage du formulaire de connexion
- [ ] Gérer la soumission du formulaire
- [ ] Vérifier les identifiants
- [ ] Démarrer une session
- [ ] Gérer la déconnexion

## 8.3 Middleware
- [ ] Remplir `app/Middlewares/AuthMiddleware.php`
- [ ] Vérifier si l'administrateur est connecté
- [ ] Bloquer l'accès aux routes admin sans connexion
- [ ] Rediriger vers la page de connexion si nécessaire
- [ ] Protéger les routes GET et POST du backoffice

## 8.4 Vue et routes
- [ ] Remplir `app/views/login.php`
- [ ] Créer la route GET de connexion
- [ ] Créer la route POST de connexion
- [ ] Créer la route de déconnexion
- [ ] Protéger les routes `/admin`

## 8.5 Vérification
- [ ] Tester une connexion valide
- [ ] Tester une connexion invalide
- [ ] Tester l'accès admin sans connexion
- [ ] Tester la déconnexion

---

# ÉTAPE 9 — Finitions et livraison

## 9.1 Qualité du code
- [ ] Utiliser des requêtes préparées
- [ ] Utiliser `htmlspecialchars()` pour les textes affichés
- [ ] Respecter l'architecture MVC
- [ ] Garder les requêtes SQL dans les Models
- [ ] Garder le traitement dans les Controllers
- [ ] Garder uniquement l'affichage dans les Views
- [ ] Utiliser le Middleware pour protéger les routes
- [ ] Éviter les répétitions de code
- [ ] Vérifier les chemins CSS, JS et images
- [ ] Vérifier les routes GET et POST
- [ ] Vérifier les uploads et suppressions de fichiers

## 9.2 Tests généraux
- [ ] Tester l'accueil
- [ ] Tester le menu dynamique
- [ ] Tester les catégories
- [ ] Tester les listes de produits
- [ ] Tester les fiches produits
- [ ] Tester le calcul des quantités
- [ ] Tester l'ajout des produits
- [ ] Tester la modification des produits
- [ ] Tester la suppression des produits
- [ ] Tester les photos multiples
- [ ] Tester le CRUD catégorie
- [ ] Tester les validations
- [ ] Tester l'authentification
- [ ] Vérifier les données SQLite
- [ ] Vérifier le fonctionnement après redémarrage

## 9.3 Livraison
- [ ] Vérifier `sql/schema.sql`
- [ ] Inclure toutes les tables et données nécessaires
- [ ] Générer une base `database/shop.sqlite` fonctionnelle
- [ ] Vérifier le projet complet
- [ ] Vérifier `composer.json`
- [ ] Vérifier le README
- [ ] Faire des commits Git réguliers
- [ ] Vérifier l'historique Git
- [ ] Push vers le dépôt distant
- [ ] Livrer le projet
- [ ] Livrer `database/shop.sqlite`
- [ ] Livrer `sql/schema.sql`

---

# RÈGLES DE PROGRESSION

- Une étape doit être terminée et testée avant de passer à la suivante.
- Chaque fonctionnalité doit fonctionner avant d'être cochée.
- Ne pas supprimer ou modifier une fonctionnalité déjà fonctionnelle sans nécessité.
- Respecter les noms et l'organisation des fichiers existants.
- Ne pas ajouter inutilement de nouveaux fichiers.
- Conserver une architecture MVC cohérente.
