# 📚 Bibliothèque: Library Management App
 
A web application built with **Laravel** to manage a library: books, categories, members, and loans (*emprunts*).
 
> Personal learning project: built from scratch to practice Laravel (MVC, Eloquent, CRUD, relationships, authentication, REST API).
 
---
 
## ✨ Features
 
- **Categories**: full CRUD
- **Books**: full CRUD, cover image upload, category selection
- **Members**: full CRUD, search by name / first name / email, pagination
- **Loans (Emprunts)**
  - Borrow a book (stock check: no loan if all copies are out)
  - Return a book (sets the real return date)
  - List of overdue loans
  - Loan history per member
- **Authentication**: only the librarian (admin) can access the app
- **REST API** for books (Laravel Resources + Sanctum)
 
---
 
## 🧰 Tech Stack
 
| Layer | Technology |
|---|---|
| Backend | Laravel 13, PHP 8.3+ |
| Database | MySQL / MariaDB |
| Frontend | Blade + Bootstrap 5 |
| ORM | Eloquent |
| API Auth | Laravel Sanctum |
 
---
 
## 🗄️ Database Schema
 
```
categories ──< livres ──< emprunts >── membres
```
 
**categories**: `id`, `nom` (unique), timestamps
 
**livres**: `id`, `titre`, `auteur`, `isbn` (unique), `annee_publication` (nullable), `quantite`, `couverture` (nullable), `categorie_id` (FK), timestamps
 
**membres**: `id`, `nom`, `prenom`, `email` (unique), `telephone` (nullable), timestamps
 
**emprunts**: `id`, `livre_id` (FK), `membre_id` (FK), `date_emprunt`, `date_retour_prevue`, `date_retour_reelle` (nullable), timestamps
 
### Relationships
 
| Model | Relationships |
|---|---|
| `Categorie` | `hasMany(Livre)` |
| `Livre` | `belongsTo(Categorie)`, `hasMany(Emprunt)` |
| `Membre` | `hasMany(Emprunt)` |
| `Emprunt` | `belongsTo(Livre)`, `belongsTo(Membre)` |
 
---
 
## 📏 Business Rules
 
1. A book cannot be borrowed if all its copies are already out (unreturned loans ≥ `quantite`).
2. `date_emprunt` is set automatically to today; `date_retour_prevue` = today + 14 days.
3. The **Return** button fills `date_retour_reelle` with today's date.
4. A loan is **overdue** when `date_retour_prevue` has passed and `date_retour_reelle` is `NULL`.
 
---
 
## 🚀 Installation
 
### Requirements
 
- PHP 8.3+
- Composer
- MySQL or MariaDB
 
### Steps
 
```bash
# 1. Create the project (or clone it)
composer create-project laravel/laravel bibliotheque
cd bibliotheque
 
# 2. Configure the database in .env
#    DB_CONNECTION=mysql
#    DB_HOST=127.0.0.1
#    DB_PORT=3306
#    DB_DATABASE=bibliotheque
#    DB_USERNAME=root
#    DB_PASSWORD=
 
# 3. Run migrations and seeders
php artisan migrate --seed
 
# 4. Link the storage folder (for cover images)
php artisan storage:link
 
# 5. Start the development server
php artisan serve
```
 
Open <http://127.0.0.1:8000>.
 
---
 
## 🧱 Useful Artisan Commands
 
```bash
php artisan make:model Livre -m                       # model + migration
php artisan make:controller LivreController --resource --model=Livre
php artisan make:seeder CategorieSeeder
php artisan migrate                                   # run migrations
php artisan migrate:rollback                          # undo last batch
php artisan migrate:fresh --seed                      # reset DB + seed
php artisan route:list                                # list routes
php artisan tinker                                    # interactive shell
```
 
---
 
## 📁 Project Structure
 
```
bibliotheque/
├── app/
│   ├── Http/Controllers/    # CategorieController, LivreController, MembreController, EmpruntController
│   └── Models/              # Categorie, Livre, Membre, Emprunt
├── database/
│   ├── migrations/
│   └── seeders/
├── resources/views/
│   ├── layouts/app.blade.php
│   ├── categories/ livres/ membres/ emprunts/
├── routes/
│   ├── web.php
│   └── api.php
└── .env
```
 
---
 
## 🗺️ Roadmap
 
- [ ] **Phase 1**: Migrations, Models, `$fillable`, Seeders
- [ ] **Phase 2**: CRUD Categories
- [ ] **Phase 3**: CRUD Books (cover upload + category `<select>`)
- [ ] **Phase 4**: CRUD Members + search + pagination
- [ ] **Phase 5**: Loans logic (stock check, return, overdue list, history)
- [ ] **Phase 6**: Authentication, middleware, policies
- [ ] **Phase 7**: REST API with Resources + Sanctum
- [ ] **Phase 8**: Feature tests
 
---
 
## 🔒 Security Notes
 
- Never commit the `.env` file.
- Every form includes `@csrf`.
- All input is validated server-side.
- Mass assignment is restricted with `$fillable`.
- Authorization is enforced server-side (hiding a button is not security).
 
---
 
## 📝 License
 
Personal educational project.
 