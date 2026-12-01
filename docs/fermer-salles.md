# FermerSalles — fermeture d'une salle

Documentation de la fonctionnalité, des décisions et de l'avancement TDD.

## Stories

- En tant qu'administrateur, je veux fermer une salle en indiquant un motif (travaux, panne, inondation…), pour qu'aucun cours n'y soit programmé.
- En tant qu'administrateur, je veux voir la liste des salles fermées.
- En tant que professeur ou étudiant, je ne peux pas fermer ni rouvrir une salle.
- En tant que professeur, je ne peux pas programmer ni déplacer un cours dans une salle fermée.

## Décisions

- **Nom demandé** : modèle `FermerSalles`, table `fermer_salles`.
- **Fermeture indéfinie** jusqu'à réouverture (pas de date de début/fin).
- **Une seule fermeture active par salle** (`room` unique — pas encore ajouté).
- **Motif** en texte libre, obligatoire, 255 caractères maximum.
- **Administrateur uniquement** via le gate `manage-fermer-salles` et le middleware `can:manage-fermer-salles`.
- **Cours existants** : la fermeture reste possible ; les cours restent visibles et seront signalés par un badge. Le professeur doit les déplacer.
- **Blocage** : toute création ou modification de cours dans une salle fermée est refusée, avec le motif dans le message.
- Les cours n'ont pas de date : la fermeture est donc globale jusqu'à réouverture, pas limitée à une semaine.

## Modèle de données

Table `fermer_salles` :

| Colonne | Type | Contrainte |
| --- | --- | --- |
| `id` | bigint | clé primaire |
| `room` | string | obligatoire |
| `reason` | string | obligatoire |
| `created_by` | foreignId nullable | auteur de la fermeture |
| `created_at`, `updated_at` | timestamps | |

Modèle `App\Models\FermerSalles` :

- `$table = 'fermer_salles'`
- `#[Fillable(['room', 'reason', 'created_by'])]`
- à venir : cast `room` vers `App\Enums\Room`, relation `creator()`, méthode `closedRooms()`, contrainte unique sur `room`.

## Routes

| Méthode | URL | Nom | Rôle |
| --- | --- | --- | --- |
| GET | `/admin/fermer-salles` | `admin.fermer-salles` | page admin (index provisoire) |
| POST | `/admin/fermer-salles` | `admin.fermer-salles.store` | fermer une salle |
| DELETE | `/admin/fermer-salles/{fermerSalle}` | `admin.fermer-salles.destroy` | rouvrir une salle |

Middlewares en place : `auth`, `verified`, puis `can:manage-fermer-salles` sur tout le groupe.

## Tests TDD — un comportement par test

Fichier admin : `tests/Feature/Admin/FermerSallesTest.php`  
Fichier cours : `tests/Feature/CoursFermerSallesTest.php`

- [x] un administrateur peut fermer une salle
- [x] un professeur ou un étudiant ne peut pas fermer une salle (dataset)
- [ ] un invité est redirigé vers la page de connexion
- [ ] un administrateur voit la liste des salles fermées
- [ ] la salle est obligatoire
- [ ] la salle doit être une salle connue
- [ ] le motif est obligatoire
- [ ] le motif ne peut pas dépasser 255 caractères
- [ ] une salle ne peut pas être fermée deux fois
- [x] un administrateur peut rouvrir une salle
- [x] un professeur ou un étudiant ne peut pas rouvrir une salle (dataset)
- [x] un professeur ne peut pas programmer un cours dans une salle fermée
- [ ] un professeur peut programmer un cours dans une salle ouverte
- [x] un professeur ne peut pas déplacer un cours vers une salle fermée
- [ ] rouvrir une salle permet à nouveau d'y programmer un cours
- [ ] un administrateur peut fermer une salle déjà utilisée sans supprimer ses cours
- [ ] un cours déjà dans une salle fermée ne peut pas être enregistré tel quel
- [ ] le formulaire de cours indique les salles fermées
- [ ] le calendrier signale un cours dont la salle est fermée

Le test de déplacement est vert immédiatement : c'est un test de non-régression, car la règle de `CourseRequest::after()` couvre déjà la création et la modification.

## État actuel

- **74 tests**, 248 assertions, tout passe.
- Migration : colonnes `room`, `reason`, `created_by`.
- Modèle : table explicite + `fillable`.
- Gate `manage-fermer-salles` et middleware `can:manage-fermer-salles` en place.
- Contrôleur `Admin\FermerSallesController` : `index` provisoire, `store`, `destroy`.
- `CourseRequest::after()` refuse une salle fermée avec le motif dans le message.
- Tests admin et cours écrits pour les comportements cochés ci-dessus.

Pas encore fait :

- vue de la liste des salles fermées (`index` renvoie une réponse vide) ;
- lien de navigation admin ;
- validation (`room` obligatoire/connue/unique, `motif` obligatoire/max) ;
- contrainte unique, cast `Room`, relation `creator()`, `closedRooms()` ;
- affichage dans le formulaire de cours et le calendrier.

## Commandes

```powershell
# Tests ciblés
php artisan test --filter="un professeur ou un étudiant ne peut pas fermer une salle"
php artisan test --filter="un administrateur peut rouvrir une salle"
php artisan test --filter="un professeur ou un étudiant ne peut pas rouvrir une salle"

# Suite complète
php artisan test

# Formatage
php vendor/bin/pint --dirty

# Analyse statique (la limite mémoire locale de 128M est trop basse)
php vendor/bin/phpstan analyse --memory-limit=512M

# Créer la table en local
php artisan migrate
```

## Fichiers

Créés / utilisés :

- `app/Models/FermerSalles.php`
- `database/migrations/2026_12_01_144628_create_fermer_salles_table.php`
- `database/factories/FermerSallesFactory.php` (stub)
- `app/Http/Controllers/Admin/FermerSallesController.php`
- `app/Http/Requests/CourseRequest.php`
- `app/Providers/AppServiceProvider.php`
- `routes/web.php`
- `tests/Feature/Admin/FermerSallesTest.php`
- `tests/Feature/CoursFermerSallesTest.php`

Prévus ensuite :

- `resources/views/admin/fermer-salles.blade.php`
- `resources/views/partials/navigation.blade.php`
- `resources/views/courses/form.blade.php`
- `resources/views/calendar.blade.php`
- validation de la fermeture
- contrainte unique sur `room`

## Prochaine étape

Deux candidats réellement rouges :

1. **« un administrateur voit la liste des salles fermées »** → `index()` renvoie actuellement une réponse vide.
2. **« la salle est obligatoire »** (ou `motif` obligatoire) → aucune validation n'existe encore sur `store`.

Le test « rouvrir une salle permet à nouveau d'y programmer un cours » risque de passer directement : ce sera un test de non-régression.
