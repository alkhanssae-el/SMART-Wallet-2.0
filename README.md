# SMART Wallet

## Présentation du projet

SMART Wallet est une application web de gestion des finances personnelles. Elle permet aux utilisateurs de suivre leurs revenus et leurs dépenses, de gérer leurs catégories et de consulter leur situation financière à travers un tableau de bord.

Chaque utilisateur dispose de son propre compte et peut gérer ses transactions personnelles.

## Fonctionnalités

### 1. Authentification
- Création d'un compte utilisateur.
- Connexion et déconnexion.
- Hachage sécurisé des mots de passe.
- Gestion des sessions utilisateur.

### 2. Gestion des revenus
- Ajouter un revenu.
- Modifier un revenu existant.
- Supprimer un revenu.
- Consulter la liste des revenus.

### 3. Gestion des dépenses
- Ajouter une dépense.
- Modifier une dépense existante.
- Supprimer une dépense.
- Consulter la liste des dépenses.

### 4. Gestion des catégories
- Consulter les catégories disponibles.
- Créer des catégories personnalisées.
- Modifier et supprimer ses propres catégories.

### 5. Tableau de bord
- Afficher le total des revenus.
- Afficher le total des dépenses.
- Calculer le solde actuel.
- Consulter les revenus et les dépenses du mois en cours.

### 6. Recherche et filtrage
- Rechercher des transactions par description.
- Filtrer les transactions par catégorie.
- Filtrer par date ou par période.
- Trier les transactions par montant ou par date.

## Technologies utilisées

- **HTML5** : structure des pages web.
- **CSS3** : mise en forme et design.
- **PHP** : développement côté serveur.
- **MySQL** : gestion de la base de données.
- **PDO** : connexion à la base de données et requêtes préparées.
- **Docker** : environnement de développement.

## Structure du projet

```text
SMART Wallet/
│
├── assets/
│   └── style.css
│
├── config/
│   └── db.php
│
├── docs/
│   ├── erd.pdf
│   └── use-case.pdf
│
├── includes/
│   ├── auth.php
│   ├── footer.php
│   └── header.php
│
├── sql/
│   ├── database.sql
│   └── data.sql
│
├── categories.php
├── dashboard.php
├── expenses.php
├── incomes.php
├── login.php
├── logout.php
├── register.php
├── transaction_delete.php
├── transaction_form.php
├── .gitignore
└── README.md
```

## Installation et lancement

1. Installer Docker Desktop et le démarrer.
2. Lancer l'environnement Docker du projet.
3. Créer la base de données en exécutant le fichier `sql/database.sql`.
4. Insérer les catégories initiales avec `sql/data.sql`.
5. Vérifier que les paramètres de connexion dans `config/db.php` correspondent à la configuration MySQL.
6. Ouvrir l'application dans un navigateur :

   **http://localhost:8080**

7. Créer un compte pour commencer à utiliser l'application.

*Remarque : les étapes d'importation SQL concernent une nouvelle installation. Il ne faut pas réexécuter ces fichiers sur une base de données déjà créée et contenant des données.*

## Documentation

Le dossier `docs/` contient les documents de conception du projet :

- `erd.pdf` : diagramme entité-association de la base de données.
- `use-case.pdf` : diagramme des cas d'utilisation.