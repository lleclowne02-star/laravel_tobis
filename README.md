# LimaBus

Prototype universitaire de transport régional au départ d’Essaouira, réalisé avec Laravel 13, MySQL, Blade et Bootstrap 5. Les horaires, les tarifs et les images de destination servent à la démonstration.

## Lancer le projet

1. Démarrez MySQL ou MariaDB dans XAMPP et créez une base vide nommée `limabus` si elle n’existe pas.
2. Dans `.env`, vérifiez `APP_ENV=local`, `DB_CONNECTION=mysql`, `DB_DATABASE=limabus` et les identifiants de votre serveur. Sur une nouvelle copie du projet, exécutez `composer install`, copiez `.env.example` vers `.env`, puis lancez `php artisan key:generate`.
3. Depuis le dossier contenant `artisan`, exécutez les commandes suivantes.

```sh
php artisan migrate
php artisan db:seed
php artisan serve
```

Ouvrez l’adresse affichée par Artisan. Bootstrap, les images et le JavaScript sont servis depuis le dossier `public`.

## Essayer la démonstration

Le premier seeding crée les comptes `client@limabus.test` et `admin@limabus.test`. La commande affiche une fois un mot de passe aléatoire pour chacun. Les seedings suivants conservent les comptes et complètent le programme des quinze prochains jours.

- **Visiteur** — consultez `/horaires`, filtrez les départs, puis cliquez sur **Réserver** pour vous connecter.
- **Client** — choisissez le nombre de places, confirmez la réservation, puis simulez le paiement pour obtenir un billet. Une réservation en attente peut être annulée pour libérer ses places.
- **Administrateur** — ouvrez `/admin/dashboard` pour gérer les bus, les trajets et les départs ou consulter les réservations.

Le paiement utilise uniquement des données de démonstration. La vérification par e-mail et le QR code disposent chacun d’un emplacement prévu pour une prochaine version.

## Se repérer dans le code

Les routes se trouvent dans `routes/web.php`, les contrôleurs dans `app/Http/Controllers` et les relations entre les tables dans `app/Models`. Les vues Blade se trouvent dans `resources/views`. Les deux middleware de rôle sont déclarés dans `bootstrap/app.php`.

La commande `php artisan test` vérifie notamment la séparation des rôles, le nombre de places, la confidentialité des réservations et la confirmation du paiement simulé. Les tests utilisent une base SQLite en mémoire.
