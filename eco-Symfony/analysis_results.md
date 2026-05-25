# 📋 Analyse des TPs Symfony — EHEI 2026

## 📖 Vue d'ensemble du dépôt

Le repo [issamkhadiri1989/ehei2026_TPs](https://github.com/issamkhadiri1989/ehei2026_TPs/tree/main/TP) contient **4 énoncés de TP** progressifs portant sur **Symfony**, dans le contexte d'un site **e-learning** (vitrine de cours en ligne).

Votre workspace est un **projet Symfony** existant situé dans `Nouveau dossier (6)`.

---

## 🗂️ Structure des 4 TPs

| TP | Fichier | Thème principal |
|----|---------|-----------------|
| TP 001 | `Enonce001.md` | Site statique — Templates Twig, Routing, DTOs |
| TP 002 | `Enonce002.md` | Services, Autowiring, Factory Pattern, SOLID |
| TP 003 | `Ennonce003.md` | Formulaires HTML → Symfony Form Types |
| TP 004 | `Ennonce004.md` | Formulaires avancés — Wishlist, Newsletter, CSRF |

---

## 📝 TP 001 — Site statique e-learning

### Objectif
Concevoir un site vitrine e-learning avec Symfony et Twig, utilisant Bootstrap (thème United de Bootswatch).

### Travail demandé

#### 1. Template principale `templates/layout.html.twig`
- Hérite de `base.html.twig`
- Contient : **navbar** (logo, liens Accueil/Catalogue/Profile), **contenu** (block `content`), **footer** (liens, newsletter)
- Utilise `{{ asset(...) }}` pour les ressources
- Menu Profile conditionnel : `{% if app.user is not null %}`

#### 2. Contrôleur `src/Controller/PageController.php`
- Route `/page` (ou `/` pour la racine)
- Rend `page/index.html.twig`

#### 3. Template page d'accueil `templates/page/index.html.twig`
- Hérite de `layout.html.twig`
- Affiche 4 cartes de cours (simulées avec `{% for item in 0..3 %}`)
- Bouton "Voir tous les cours"

#### 4. Lier les pages — Routing Twig
- Utilisation de `path()` (relatif) et `url()` (absolu) 
- Créer `src/Controller/SecurityController.php` avec route `/security`
- Template `templates/security/index.html.twig` — formulaire de connexion

#### 5. Page détails d'un cours
- **DTOs** dans `src/DTO/` :
  - `Course.php` (name, price, synopsis, description, author, category)
  - `Author.php` (name)
  - `Category.php` (name)
- **Contrôleur** `src/Controller/CatalogController.php` :
  - Route préfixe `/catalog` avec nom `app_catalog_`
  - Action `show(string $slug)` → route `/catalog/{slug}`
  - Action `all()` → route `/catalog/all` (priority: 1)
  - Actions privées `loadCourse()`, `findAll()`, `findSimilarCourses()`
- **Templates** :
  - `templates/catalog/show.html.twig` — détails d'un cours avec jumbotron
  - `templates/catalog/index.html.twig` — catalogue complet
  - `templates/partials/_jumborton.html.twig` — composant jumbotron réutilisable
  - `templates/catalog/similar_courses.html.twig` — cours similaires
- **Appel contrôleur depuis Twig** : `{{ render(controller('App\\Controller\\CatalogController::similarCourses')) }}`

---

## 📝 TP 002 — Services et Autowiring

### Objectif
Se familiariser avec les services, le Service Container, l'injection de dépendances et l'autowiring.

### Concepts clés
- **Service** = objet qui accomplit une tâche précise
- **Service Container** = responsable de l'instanciation et de l'injection
- **Injection de dépendances** = fournir les objets via `__construct()`
- **Autowiring** = Symfony devine automatiquement quelle instance injecter

### Travail demandé

#### 1. Comprendre l'autowiring
- Expérimenter avec `autowire: false` dans `config/services.yaml`
- Comprendre les tags `controller.service_arguments`
- Injection manuelle de `Twig\Environment`

#### 2. Corriger le code — Refactoring SOLID
- Extraire les fonctions `findAll()`, `loadCourse()`, `findSimilarCourses()` du contrôleur
- Créer le service `src/Course/Handler/DefaultCourseHandler.php`
  - `fetchAllCourses(): array`
  - `getCourseBySlug(string $slug): Course|null`
  - `findSimilarCourses(int $limit): array`

#### 3. Factory Design Pattern
- Créer `src/Course/Factory/AbstractCourseFactory.php` (classe abstraite)
- Créer `src/Course/Factory/DefaultCourseFactory.php` (implémentation)
- Modifier `DefaultCourseHandler` pour utiliser la factory via injection

#### 4. Interface — SimilarCourseProviderInterface
- Créer `src/Course/Handler/SimilarCourseProviderInterface.php`
- Faire implémenter cette interface par `DefaultCourseHandler`
- Méthode `getSimilarCourses(Course $course, int $limit): array`

#### 5. Refactorer `CatalogController`
- Injecter `DefaultCourseHandler` via le constructeur avec `private readonly`
- Utiliser `$this->courseHandler->` pour toutes les opérations

---

## 📝 TP 003 — Formulaires HTML en Symfony

### Objectif
Construire une page produit avec formulaire en Symfony.

### Travail demandé

#### Étape 1 — Code HTML de la page produit
- Importer Bootstrap 5.3
- Page produit avec : image, titre, prix, description, spécifications
- Formulaire : champ quantité (number), sélection couleur (select), bouton "Add to Cart"

#### Étape 2 — Transformation en Symfony
- Transformer le HTML en formulaire Symfony avec Form Types
- Personnalisation via Twig

#### Étape 3 — Rendu
- Rendre le travail avant la date limite
- Créer un repo GitHub avec fichier `readme.md`
- Envoyer le lien par mail à `khadiri.issam@hotmail.com`

---

## 📝 TP 004 — Formulaires avancés

### Objectif
Intégrer les formulaires dans le site vitrine de cours.

### Exercice 1 — Wishlist
- Créer `src/Form/Type/AddToWishlistType.php`
  - Protection CSRF configurée
  - Token ID: `add_to_wishlist`
- Modifier `templates/catalog/show.html.twig`
  - Ajouter le formulaire avec `{{ form_start(form) }}` et `{{ form_end(form) }}`
  - Bouton "Add to wish list"

### Exercice 2 — Formulaire de souscription Newsletter
- Créer `src/Form/Type/SubscribeType.php`
  - Champ email (`EmailType`)
  - Protection CSRF configurée
- Créer `src/Controller/SubscribeController.php`
  - Méthode `showForm()` — construit et affiche le formulaire
  - Route `/subscribe` — méthode `proceed(Request $request)` pour traiter la soumission
- Template `templates/subscribe/index.html.twig`
  - Affichage personnalisé avec `form_label()`, `form_widget()`, `form_errors()`
  - Action dirigée vers la route `app_subscribe`
- Modifier `templates/layout.html.twig`
  - Remplacer le formulaire HTML statique de newsletter par :
    ```twig
    {{ render(controller('App\\Controller\\SubscribeController::showForm')) }}
    ```

---

## 🔍 Analyse de votre projet actuel

Votre projet Symfony existant contient déjà la structure suivante :

### Structure `src/`
```
src/
├── Controller/        ← Contrôleurs existants
├── Course/            ← Service handler (TP 002)
├── DTO/               ← Data Transfer Objects (TP 001)
├── Entity/            ← Entités Doctrine
├── Form/              ← Form Types (TP 003/004)
├── Kernel.php
├── Repository/        ← Repositories Doctrine
└── Security/          ← Sécurité
```

> [!IMPORTANT]
> Votre projet semble déjà avoir implémenté une grande partie des TPs (les dossiers `Course/`, `DTO/`, `Form/`, `Security/` existent). L'analyse détaillée du sous-agent en cours permettra de vérifier exactement ce qui a été fait et ce qui manque.

---

## ✅ Résumé — Que demandent les TPs ?

| Composant | TP | Statut dans votre projet |
|-----------|-----|--------------------------|
| `templates/layout.html.twig` | TP 001 | 🔍 À vérifier |
| `templates/page/index.html.twig` | TP 001 | 🔍 À vérifier |
| `src/Controller/PageController.php` | TP 001 | 🔍 À vérifier |
| `src/Controller/SecurityController.php` | TP 001 | 🔍 À vérifier |
| `src/DTO/Course.php` | TP 001 | ✅ Dossier existe |
| `src/DTO/Author.php` | TP 001 | ✅ Dossier existe |
| `src/DTO/Category.php` | TP 001 | ✅ Dossier existe |
| `src/Controller/CatalogController.php` | TP 001/002 | 🔍 À vérifier |
| `templates/catalog/show.html.twig` | TP 001 | 🔍 À vérifier |
| `templates/catalog/index.html.twig` | TP 001 | 🔍 À vérifier |
| `templates/partials/_jumborton.html.twig` | TP 001 | 🔍 À vérifier |
| `templates/catalog/similar_courses.html.twig` | TP 001 | 🔍 À vérifier |
| `src/Course/Handler/DefaultCourseHandler.php` | TP 002 | ✅ Dossier existe |
| `src/Course/Factory/AbstractCourseFactory.php` | TP 002 | 🔍 À vérifier |
| `src/Course/Factory/DefaultCourseFactory.php` | TP 002 | 🔍 À vérifier |
| `src/Course/Handler/SimilarCourseProviderInterface.php` | TP 002 | 🔍 À vérifier |
| `src/Form/Type/AddToWishlistType.php` | TP 004 | ✅ Dossier Form existe |
| `src/Form/Type/SubscribeType.php` | TP 004 | 🔍 À vérifier |
| `src/Controller/SubscribeController.php` | TP 004 | 🔍 À vérifier |
| `templates/subscribe/index.html.twig` | TP 004 | 🔍 À vérifier |

---

## ❓ Questions pour vous

> [!IMPORTANT]
> 1. **Quel TP voulez-vous que je vous aide à compléter ?** (TP 001, 002, 003, 004, ou tous ?)
> 2. **Voulez-vous que je vérifie les fichiers existants** dans votre projet et corrige ce qui manque ?
> 3. **Avez-vous une base de données configurée** (Docker/compose.yaml) ou travaillez-vous uniquement avec des données simulées (DTOs) ?
