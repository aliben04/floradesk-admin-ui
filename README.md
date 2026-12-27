# FloraDesk

Application web d'administration en PHP et MySQL permettant de suivre un catalogue de plantes, leur niveau de stock et les commandes clients depuis une interface de gestion.

---

## 1. Fonctionnalités implémentées

### Tableau de bord (`index.php`)
- Affichage de 4 indicateurs calculés depuis la base de données :
  - **Total références** : nombre total de plantes enregistrées.
  - **Unités en stock** : somme des stocks de toutes les plantes.
  - **Valeur du stock** : somme de `stock × prix_vente` (en MAD).
  - **Chiffre d'affaires** : total des lignes de commande dont le statut est `'Livrée'` (en MAD).
- Tableau **Alertes de stock** listant les plantes dont le stock est inférieur ou égal à `5`.
- Tableau **Commandes récentes** affichant les 5 dernières commandes avec un lien vers leur page de détail.

### Gestion des plantes (`plantes.php`)
- Liste des plantes avec photo, nom, catégorie, prix de vente (MAD), stock, seuil d'alerte, badge de statut (`Stock bas` si `stock <= 5`, sinon `En stock`) et actions.
- Recherche par nom (`?search=...`) et filtrage par catégorie (`?cat=...`) via un formulaire `GET`.
- Accès direct à l'ajout (`formulaire-plante.php`), à la modification (`formulaire-plante.php?id=<id>`) et à la suppression (`src/supprimer-plante.php` avec boîte de confirmation JavaScript).

### Ajout et modification d'une plante (`formulaire-plante.php`)
- Formulaire unique servant à la création ou à la mise à jour d'une plante (lorsque le paramètre `id` est présent dans l'URL).
- Liste déroulante des catégories chargée depuis la table `categories`.
- Validation côté serveur (`validatePlante` dans `src/plante.php`) :
  - nom obligatoire et unique ;
  - prix de vente numérique strictement supérieur à `0` ;
  - stock entier positif ou nul ;
  - seuil d'alerte entier positif ou nul ;
  - catégorie existante en base.
- Redirection vers `plantes.php?success=Ajouter` ou `plantes.php?success=Modifier` après enregistrement.

### Suppression d'une plante (`src/supprimer-plante.php`)
- Réception d'une requête `POST` contenant l'identifiant `id` de la plante, suppression en base via `supprimerPlante()` et redirection.

### Commandes (`commandes.php`) et détail (`commande-detail.php`)
- Liste de l'ensemble des commandes triées par date puis identifiant décroissants, avec référence (`CMD-<id>`), nom du client, date, nombre d'articles, montant total (MAD), statut et lien **Voir détails**.
- Fiche détaillée d'une commande (`commande-detail.php?id=<id>`) affichant le statut, les lignes de commande (plante, quantité, prix unitaire, sous-total), le bloc **Total général** et les informations du client (nom, e-mail, ville, date de commande).

### Éléments présents dans l'interface ou la base mais non implémentés
- Les liens de la barre latérale **Catégories**, **Fournisseurs**, **Clients** et **Settings** pointent vers `#`.
- Le champ de recherche global et le bouton de notifications présents dans l'en-tête ne sont pas raccordés à une logique serveur ou JavaScript.
- La pagination dans `plantes.php` est commentée.
- Les tables `fournisseur` et `plante_fournisseur` existent dans le schéma SQL mais ne sont pas utilisées dans les pages PHP actuelles.
- La fonction `getAllCAtegory()` dans `src/categorie.php` n'est pas appelée par les pages de l'application.

---

## 2. Technologies utilisées

- **PHP** avec l'extension **PDO** (requêtes préparées, syntaxe heredoc, fonctions typées)
- **MySQL** (base de données relationnelle)
- **HTML5 / CSS3**
- **Tailwind CSS** :
  - Chargé via CDN (`https://cdn.tailwindcss.com/3.4.17`) dans les pages PHP.
  - Également déclaré dans `package.json` (`tailwindcss` `^4.3.5`, `@tailwindcss/cli` `^4.3.5`) avec `input.css` et `output.css` (non liés dans les pages PHP actuelles).
- **Google Fonts** (`Fraunces`, `Figtree`) et **Font Awesome 7.3.1** (CDN, chargé dans `formulaire-plante.php`)
- **JavaScript** (natif, confirmation de suppression)
- **Docker / Docker Compose** (services `db` avec l'image `moyassineba/floradesk-mysql:1.0` et `phpmyadmin` avec `phpmyadmin:5.2`)

---

## 3. Structure du projet

```text
floraDesk-php/
├── config.php               # Connexion PDO à la base MySQL
├── index.php                # Tableau de bord principal
├── plantes.php              # Liste, recherche et filtrage des plantes
├── formulaire-plante.php    # Formulaire d'ajout et de modification d'une plante
├── commandes.php            # Liste de toutes les commandes
├── commande-detail.php      # Détail d'une commande et informations client
├── docker-compose.yml       # Configuration Docker (MySQL + phpMyAdmin)
├── package.json             # Dépendances npm (Tailwind CSS)
├── package-lock.json        # Verrouillage des dépendances npm
├── input.css                # Entrée Tailwind CSS (@import "tailwindcss";)
├── output.css               # CSS généré par Tailwind CSS
├── .gitignore               # Fichiers et dossiers ignorés par Git
├── docs/
│   └── erd.drawio.png       # Diagramme entité-association (ERD)
├── sql/
│   ├── schema.sql           # Définition des tables et contraintes
│   ├── data.sql             # Données de démonstration
│   └── requetes.sql         # Exemples de requêtes SQL
└── src/
    ├── categorie.php        # Accès aux catégories (getAllCAtegory)
    ├── plante.php           # Fonctions de gestion, validation et affichage des plantes
    ├── commande.php         # Récupération des commandes (getAllCommandes)
    ├── commande_details.php # Récupération d'une commande et de ses lignes
    └── supprimer-plante.php # Traitement POST de suppression d'une plante
```

---

## 4. Base de données

Le diagramme entité-association est disponible dans [`docs/erd.drawio.png`](docs/erd.drawio.png) :

![Diagramme ERD FloraDesk](docs/erd.drawio.png)

### Tables principales (définies dans `sql/schema.sql`)

| Table | Clé primaire | Colonnes principales | Contraintes / Clés étrangères |
| --- | --- | --- | --- |
| `categories` | `id` (`AUTO_INCREMENT`) | `name_` (`VARCHAR(100)`) | `name_` unique et non nul |
| `plante` | `id` (`AUTO_INCREMENT`) | `nom`, `prix_vente`, `stock` (défaut `10`), `seuil` (défaut `10`), `category_id`, `image_` | `nom` unique, `prix_vente > 0`, `stock >= 0`, `category_id` → `categories(id)` (`ON DELETE RESTRICT`) |
| `fournisseur` | `id` (`AUTO_INCREMENT`) | `nom`, `ville` (défaut `'Safi'`) | — |
| `plante_fournisseur` | (`fournisseur_id`, `plante_id`) | `prix_achat`, `fournisseur_id`, `plante_id` | `prix_achat > 0`, FK → `fournisseur(id)` et `plante(id)` (`ON DELETE CASCADE`) |
| `client` | `id` (`AUTO_INCREMENT`) | `nom`, `ville` (défaut `'Safi'`), `email` | `email` unique et non nul |
| `commande` | `id_commande` (`AUTO_INCREMENT`) | `date_commande`, `statut`, `client_id` | `client_id` → `client(id)` (`ON DELETE CASCADE`) |
| `ligne_commande` | (`id_plante`, `id_commande`) | `id_plante`, `id_commande`, `quantite`, `prix_unitaire` | `quantite > 0`, `prix_unitaire > 0`, FK → `plante(id)` et `commande(id_commande)` (`ON DELETE CASCADE`) |

### Relations entre les tables
- **`categories` (1) → (N) `plante`** : chaque plante appartient à une catégorie (`plante.category_id`). La suppression d'une catégorie contenant des plantes est bloquée (`ON DELETE RESTRICT`).
- **`plante` (N) ↔ (N) `fournisseur`** via **`plante_fournisseur`** : associe des plantes et des fournisseurs avec un prix d'achat (`prix_achat`).
- **`client` (1) → (N) `commande`** : chaque commande est rattachée à un client (`commande.client_id`).
- **`commande` (N) ↔ (N) `plante`** via **`ligne_commande`** : détaille les plantes commandées, leurs quantités et leurs prix unitaires.

### Données de démonstration (`sql/data.sql`)
Le jeu de données initial contient :
- 5 catégories, 47 plantes, 4 fournisseurs, 10 relations `plante_fournisseur`, 8 clients, 10 commandes (statuts `'En attente'`, `'Validée'`, `'Livrée'`) et 15 lignes de commande.

---

## 5. Installation et lancement en local

### Prérequis
- **PHP** avec l'extension `pdo_mysql` activée (version exacte requise : À compléter)
- **Docker** et **Docker Compose** (pour exécuter `docker-compose.yml`), ou un serveur MySQL local
- Un navigateur web
- *(Optionnel)* **Node.js** et **npm** si vous souhaitez utiliser les paquets Tailwind CSS déclarés dans `package.json`

### 1. Démarrer la base de données et phpMyAdmin
Depuis la racine du projet :

```bash
docker compose up -d
```

Services déclarés dans `docker-compose.yml` :
- **`db`** (`floradesk-db`) : MySQL exposé sur le port local `3307` (port conteneur `3306`). Le dossier du projet est monté en lecture seule dans `/projet`.
- **`phpmyadmin`** (`floradesk-pma`) : interface web accessible à l'adresse `http://localhost:8080`.

*(Les identifiants de connexion ne sont pas reproduits dans ce fichier ; consultez `docker-compose.yml` et `config.php` en local.)*

### 2. Importer la base de données
Le contenu pré-initialisé éventuel de l'image Docker `moyassineba/floradesk-mysql:1.0` n'est pas décrit dans ce dépôt (**À compléter**).

Si la base `floradesk` est vide, importez les scripts SQL dans cet ordre (par exemple via phpMyAdmin sur `http://localhost:8080`) :
1. `sql/schema.sql` (création de la structure)
2. `sql/data.sql` (insertion des données de démonstration)

Le fichier `sql/requetes.sql` regroupe des requêtes SQL d'exercice et n'a pas besoin d'être importé pour faire fonctionner l'application.

### 3. Configurer la connexion (`config.php`)
Le fichier `config.php` établit la connexion PDO vers MySQL avec les paramètres suivants :
- Hôte : `127.0.0.1`
- Port : `3307`
- Base de données : `floradesk`
- Encodage : `utf8mb4`
- Utilisateur et mot de passe : définis directement dans `config.php` (à adapter selon votre configuration locale).

### 4. Lancer le serveur PHP local
Aucun script de démarrage serveur n'est défini dans le dépôt. Pour lancer l'application avec le serveur intégré de PHP depuis la racine du projet :

```bash
php -S localhost:8000
```

Ouvrez ensuite `http://localhost:8000/index.php` dans votre navigateur.

---

## 6. Utilisation des pages principales

- **`index.php` (Dashboard)** : consulter les statistiques globales (références, unités en stock, valeur du stock, chiffre d'affaires livré), repérer les plantes en alerte de stock (`stock <= 5`) et accéder rapidement aux 5 commandes les plus récentes.
- **`plantes.php` (Plantes)** : visualiser le catalogue complet. Saisir un terme dans **Rechercher une plante…** et/ou sélectionner une catégorie puis valider le formulaire pour filtrer. Cliquer sur **Ajouter une plante** pour créer une fiche, sur l'icône **crayon** pour modifier, ou sur l'icône **corbeille** pour supprimer après confirmation.
- **`formulaire-plante.php` (Ajouter / Modifier une plante)** : remplir les champs (nom, prix de vente en MAD, quantité en stock, seuil d'alerte, catégorie, lien de l'image) et cliquer sur **Enregistrer** (ou **Annuler** pour retourner à `plantes.php`). En modification (`?id=<id>`), les champs sont pré-remplis.
- **`commandes.php` (Commandes)** : consulter la liste de toutes les commandes avec client, date, nombre d'articles, montant total et statut. Cliquer sur **Voir détails** pour ouvrir la commande correspondante.
- **`commande-detail.php?id=<id>` (Détail de la commande)** : afficher le statut, les plantes commandées (quantité, prix unitaire, sous-total), le bloc **Total général** et les coordonnées du client. Utiliser **Retour aux commandes** pour revenir à la liste.

*(Note : le logo de la barre latérale pointe vers `index.html`, fichier absent du dépôt ; utilisez le lien **Dashboard** vers `index.php`.)*

---

## 7. Auteur

ALI BEN ETTOUMI 
Apprenant en développement à YouCode Safi  
GitHub :[aliben04](https://github.com/aliben04/)
