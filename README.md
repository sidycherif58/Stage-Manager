<p align="center"><a href="https://laravel.com" target="_blank"><img src="https://raw.githubusercontent.com/laravel/art/master/logo-lockup/5%20SVG/2%20CMYK/1%20Full%20Color/laravel-logolockup-cmyk-red.svg" width="400" alt="Laravel Logo"></a></p>

<p align="center">
<a href="https://github.com/laravel/framework/actions"><img src="https://github.com/laravel/framework/workflows/tests/badge.svg" alt="Build Status"></a>
<a href="https://packagist.org/packages/laravel/framework"><img src="https://img.shields.io/packagist/dt/laravel/framework" alt="Total Downloads"></a>
<a href="https://packagist.org/packages/laravel/framework"><img src="https://img.shields.io/packagist/v/laravel/framework" alt="Latest Stable Version"></a>
<a href="https://packagist.org/packages/laravel/framework"><img src="https://img.shields.io/packagist/l/laravel/framework" alt="License"></a>
</p>

## About Laravel

Laravel is a web application framework with expressive, elegant syntax. We believe development must be an enjoyable and creative experience to be truly fulfilling. Laravel takes the pain out of development by easing common tasks used in many web projects, such as:

- [Simple, fast routing engine](https://laravel.com/docs/routing).
- [Powerful dependency injection container](https://laravel.com/docs/container).
- Multiple back-ends for [session](https://laravel.com/docs/session) and [cache](https://laravel.com/docs/cache) storage.
- Expressive, intuitive [database ORM](https://laravel.com/docs/eloquent).
- Database agnostic [schema migrations](https://laravel.com/docs/migrations).
- [Robust background job processing](https://laravel.com/docs/queues).
- [Real-time event broadcasting](https://laravel.com/docs/broadcasting).

Laravel is accessible, powerful, and provides tools required for large, robust applications.

## Learning Laravel

Laravel has the most extensive and thorough [documentation](https://laravel.com/docs) and video tutorial library of all modern web application frameworks, making it a breeze to get started with the framework. You can also check out [Laravel Learn](https://laravel.com/learn), where you will be guided through building a modern Laravel application.

If you don't feel like reading, [Laracasts](https://laracasts.com) can help. Laracasts contains thousands of video tutorials on a range of topics including Laravel, modern PHP, unit testing, and JavaScript. Boost your skills by digging into our comprehensive video library.

## Laravel Sponsors

We would like to extend our thanks to the following sponsors for funding Laravel development. If you are interested in becoming a sponsor, please visit the [Laravel Partners program](https://partners.laravel.com).

### Premium Partners

- **[Vehikl](https://vehikl.com)**
- **[Tighten Co.](https://tighten.co)**
- **[Kirschbaum Development Group](https://kirschbaumdevelopment.com)**
- **[64 Robots](https://64robots.com)**
- **[Curotec](https://www.curotec.com/services/technologies/laravel)**
- **[DevSquad](https://devsquad.com/hire-laravel-developers)**
- **[Redberry](https://redberry.international/laravel-development)**
- **[Active Logic](https://activelogic.com)**

## Contributing

Thank you for considering contributing to the Laravel framework! The contribution guide can be found in the [Laravel documentation](https://laravel.com/docs/contributions).

## Code of Conduct

In order to ensure that the Laravel community is welcoming to all, please review and abide by the [Code of Conduct](https://laravel.com/docs/contributions#code-of-conduct).

## Security Vulnerabilities

If you discover a security vulnerability within Laravel, please send an e-mail to Taylor Otwell via [taylor@laravel.com](mailto:taylor@laravel.com). All security vulnerabilities will be promptly addressed.

## License

The Laravel framework is open-sourced software licensed under the [MIT license](https://opensource.org/licenses/MIT).

## Comptes de démonstration locaux

Après `php artisan db:seed`, ces comptes peuvent être utilisés uniquement en environnement local :

- Administrateur : `admin@test.com`
- Encadrant : `encadrant@test.com`
- Stagiaire : `stagiaire@test.com`
- Mot de passe commun : `password`

Le catalogue local ajoute aussi ces sept stagiaires de démonstration, chacun inscrit à un programme différent (mot de passe commun : `password`) :

- `Sidy@gmail.com` — Développement web
- `Fatou@gmail.com` — Développement mobile
- `Ibrahima@gmail.com` — Design graphique
- `Aminata@gmail.com` — UI/UX Design
- `Ousmane@gmail.com` — Marketing digital
- `Mariama@gmail.com` — Informatique et réseaux
- `Cheikh@gmail.com` — Intelligence artificielle

Les comptes stagiaires et encadrants créés ou réinitialisés depuis l’administration utilisent aussi `password`. Demandez aux utilisateurs de le modifier après leur première connexion.

Supprimez ou changez ces comptes avant toute mise en production.

`php artisan db:seed` ajoute aussi les programmes de base au catalogue admin sans créer de doublons.

## Parcours des tâches et livrables

- L’administrateur crée un programme, ses modules et les tâches depuis la fiche du programme.
- Le tableau de bord encadrant affiche ses stagiaires, leurs programmes, modules, tâches et progression calculée à partir des dernières versions validées des tâches attribuées.
- L’administrateur suit la progression de chaque inscription depuis la liste « Inscriptions »; le calcul ne prend en compte que les tâches attribuées et leur dernière version validée.
- L’affectation d’un encadrant à une inscription lui permet de créer et gérer les tâches des modules du programme concerné.
- Les tâches créées dans un module sont communes aux stagiaires inscrits à ce programme; les soumissions et la progression restent propres à chaque inscription.
- Chaque nouvelle tâche notifie les stagiaires ayant une inscription en cours au programme, avec un lien direct vers la tâche.
- Le stagiaire consulte les consignes, commence une tâche, puis soumet un ou plusieurs fichiers, des liens et/ou un commentaire. Il peut suivre le statut, les retours, les notes et l’historique des versions.
- L’encadrant consulte les livrables, télécharge les fichiers, ouvre les liens GitHub ou de déploiement, ajoute ses retours et notes, puis valide le livrable ou le refuse en demandant des corrections. Il peut saisir l’évaluation finale uniquement pour les inscriptions qui lui sont affectées.
- Les tâches ou modules déjà commencés ou associés à des livrables ne peuvent pas être supprimés afin de préserver l’historique.
- Depuis la liste des stagiaires, le lien « + Tâches » permet à l’administrateur de choisir les tâches attribuées à chaque inscription active. Les inscriptions existantes conservent leurs tâches actuelles après la migration; les tâches commencées ou soumises ne peuvent pas être retirées.

## Déploiement Stage Manager

1. Copier `.env.example` vers `.env` et renseigner `APP_URL`, MySQL, SMTP et `APP_KEY`.
2. Utiliser `APP_ENV=production`, `APP_DEBUG=false` et `QUEUE_CONNECTION=database`.
3. Exécuter `composer install --no-dev --optimize-autoloader`, `npm ci`, `npm run build` et `php artisan migrate --force`.
4. Exécuter `php artisan config:cache`, `php artisan route:cache` et `php artisan view:cache`.
5. Donner les droits d’écriture à `storage/` et `bootstrap/cache/`.
6. Configurer un worker pour `php artisan queue:work --tries=3` afin d'envoyer les notifications e-mail de manière fiable. Les notifications dans l’application sont enregistrées immédiatement et restent visibles même si aucun worker n’est actif.
7. Activer HTTPS, les sauvegardes MySQL et les sauvegardes de `storage/app/private/submissions`.
