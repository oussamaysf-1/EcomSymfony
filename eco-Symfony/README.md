# EHEI 2025/2026 — TPs Symfony

Projet réalisé à partir des énoncés du dépôt [ehei2026_TPs/TP](https://github.com/issamkhadiri1989/ehei2026_TPs/tree/main/TP).

## Prérequis

- PHP 8.2+
- Composer
- Extension PHP `openssl` (recommandé)

## Installation

```bash
composer install
php -S localhost:8000 -t public
```

Puis ouvrir [http://localhost:8000](http://localhost:8000).

## Contenu réalisé

### TP 1 — Site vitrine e-learning

- Template principal `templates/layout.html.twig` (header, footer, Bootstrap United)
- Page d'accueil `/` avec aperçu des cours
- Catalogue `/catalog/all` et détail `/catalog/{slug}`
- Page de connexion `/security`
- DTOs `Course`, `Author`, `Category`
- Template partiel `_jumborton.html.twig`
- Cours similaires via `render(controller(...))`

### TP 2 — Services et autowiring

- `DefaultCourseHandler` : récupération des cours (SRP, hors contrôleur)
- `DefaultCourseFactory` + `AbstractCourseFactory` (Factory pattern)
- `SimilarCourseProviderInterface` implémentée par le handler
- Injection par autowiring dans `CatalogController`

### TP 3 — Formulaires (page produit)

- Route `/product` : page casque avec formulaire Symfony
- `AddToCartType` : quantité (1–10) et couleur
- Soumission POST vers `/cart` (dump des données pour test)

### TP 4 — Formulaires sur le site cours

- `AddToWishlistType` sur la fiche cours (CSRF)
- `SubscribeType` + `SubscribeController::showForm` dans le footer (toutes les pages)
- Route `/subscribe` pour traiter l'inscription newsletter

## Routes principales

| URL | Description |
|-----|-------------|
| `/` | Accueil |
| `/catalog/all` | Liste des cours |
| `/catalog/{slug}` | Détail d'un cours |
| `/security` | Connexion |
| `/product` | Démo formulaire produit (TP3) |
| `/subscribe` | Traitement newsletter |

## Remise

Créer un dépôt GitHub personnel, pousser ce projet, puis envoyer le lien à `khadiri.issam@hotmail.com` avec le sujet : `VotreNom / TP X - EHEI 2025/2026`.
