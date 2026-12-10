# 📚 Gestion de Bibliothèque (Library Management System)

Une application web développée avec **Laravel** permettant de gérer une bibliothèque : enregistrement des livres par catégories, gestion des membres et suivi complet des emprunts et des retours.

---

## 💡 Concept du Projet

L'objectif est de concevoir un système de gestion complet permettant à un administrateur de :
* Organiser les livres par catégories (Roman, Sciences, Histoire, etc.).
* Gérer le catalogue des livres (quantités disponibles, couvertures, ISBN).
* Enregistrer et rechercher les membres de la bibliothèque.
* Suivre les emprunts en temps réel (qui a emprunté quel livre, quand, et la date de retour).

---

## 🗄️ Architecture de la Base de Données

```text
categories ──< livres ──< emprunts >── membres
```

### 1. Table `categories`
| Colonne | Type | Contraintes |
| :--- | :--- | :--- |
| `id` | `BIGINT` | Clé primaire (PK), Auto-increment |
| `nom` | `VARCHAR` | Unique, Requis |

### 2. Table `livres`
| Colonne | Type | Contraintes |
| :--- | :--- | :--- |
| `id` | `BIGINT` | Clé primaire (PK), Auto-increment |
| `titre` | `VARCHAR` | Requis |
| `auteur` | `VARCHAR` | Requis |
| `isbn` | `VARCHAR` | Unique, Requis |
| `annee_publication` | `INTEGER` | Nullable (Optionnel) |
| `quantite` | `INTEGER` | Nombre d'exemplaires disponibles |
| `couverture` | `VARCHAR` | Nullable (Chemin de l'image) |
| `categorie_id` | `BIGINT` | Clé étrangère (FK) $\rightarrow$ `categories.id` |

### 3. Table `membres`
| Colonne | Type | Contraintes |
| :--- | :--- | :--- |
| `id` | `BIGINT` | Clé primaire (PK), Auto-increment |
| `nom` | `VARCHAR` | Requis |
| `prenom` | `VARCHAR` | Requis |
| `email` | `VARCHAR` | Unique, Requis |
| `telephone` | `VARCHAR` | Nullable (Optionnel) |

### 4. Table `emprunts`
| Colonne | Type | Contraintes |
| :--- | :--- | :--- |
| `id` | `BIGINT` | Clé primaire (PK), Auto-increment |
| `livre_id` | `BIGINT` | Clé étrangère (FK) $\rightarrow$ `livres.id` |
| `membre_id` | `BIGINT` | Clé étrangère (FK) $\rightarrow$ `membres.id` |
| `date_emprunt` | `DATE` | Requis |
| `date_retour_prevue` | `DATE` | Requis |
| `date_retour_reelle` | `DATE` | Nullable (`NULL` = livre non encore retourné) |

---

## 🔗 Relations Eloquent (Models)

> **Règle d'or :** Le modèle qui possède la clé étrangère (`xxx_id`) utilise `belongsTo`.

| Model | Relations |
| :--- | :--- |
| **`Categorie`** | `hasMany(Livre::class)` |
| **`Livre`** | `belongsTo(Categorie::class)` + `hasMany(Emprunt::class)` |
| **`Membre`** | `hasMany(Emprunt::class)` |
| **`Emprunt`** | `belongsTo(Livre::class)` + `belongsTo(Membre::class)` |

---

## 🚀 Feuille de Route (Étapes de Développement)

- [ ] **Étape 1 : Base de données & Modèles**
  - Création des Migrations, Models, configuration de `$fillable` et Seeders.
- [ ] **Étape 2 : CRUD des Catégories**
  - Gestion simple des catégories (Ajout, Affichage, Modification, Suppression).
- [ ] **Étape 3 : CRUD des Livres**
  - Gestion complète des livres avec upload de l'image de couverture et sélection de la catégorie (`<select>`).
- [ ] **Étape 4 : CRUD des Membres & Recherche**
  - Gestion des adhérents avec barre de recherche dynamique (par nom, prénom ou email).
- [ ] **Étape 5 : Logique des Emprunts**
  - Enregistrement d'un emprunt (vérification de la disponibilité et décrémentation du stock).
  - Gestion des retours (mise à jour de `date_retour_reelle` et incrémentation du stock).
- [ ] **Étape 6 : Authentification**
  - Sécurisation de l'application (accès réservé uniquement à l'administrateur/bibliothécaire).
- [ ] **Étape 7 : API REST**
  - Création d'endpoints API pour exposer la liste et les détails des livres au format JSON.

---

## 🛠️ Installation Locale

1. **Cloner le projet :**
   ```bash
   git clone https://github.com/votre-utilisateur/gestion-bibliotheque.git
   cd gestion-bibliotheque
   ```

2. **Installer les dépendances :**
   ```bash
   composer install
   npm install && npm run build
   ```

3. **Configurer l'environnement :**
   ```bash
   cp .env.example .env
   php artisan key:generate
   ```
   *(Configurez vos accès à la base de données dans le fichier `.env`)*

4. **Exécuter les migrations et les seeders :**
   ```bash
   php artisan migrate --seed
   ```

5. **Créer le lien symbolique pour les images de couverture :**
   ```bash
   php artisan storage:link
   ```

6. **Lancer le serveur :**
   ```bash
   php artisan serve
   ```