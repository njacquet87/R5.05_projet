# Projet R5.05 — installation et déploiement

## Installation locale (Docker Compose)

Nous utilisons Docker pour lancer le projet. Docker permet d'avoir le même environnement de travail dans toute l'équipe (ce qui est pratique quand tout le monde n'a pas le même système d'exploitation, comme nous), alors que WampServer n'est disponible que sur Windows.

### Prérequis pour l'installation :

Avoir Docker installé et démarré.
Avoir Docker Compose installé.
Être sûr que les ports 8000, 3307 et 8080 ne sont pas utilisés par d'autres applications.
Être sûr que le fichier `.env` se trouve à la racine du projet et générer une clé secrète pour `APP_SECRET` (voir la partie sur les commandes à faire pour lancer le projet).
Être sûr que le fichier `composer.lock` se trouve à la racine du projet.
Être sûr que le dossier `public/uploads` se trouve dans le projet.

### Commandes à faire pour lancer le projet :

À la racine du projet :

```bash
docker compose down --volumes --remove-orphans
docker compose up -d
docker compose exec web php -r "echo bin2hex(random_bytes(16)) . PHP_EOL;"
docker compose exec web composer install
```

La troisième commande génère une clé aléatoire à mettre dans `APP_SECRET` dans le fichier `.env`.

Avant de lancer la création de la base de données, il faut attendre que le service lié à la base de données soit lancé. Pour vérifier s'il est lancé, vous pouvez utiliser la commande `docker compose ps`.

```bash
docker compose exec web php bin/console doctrine:database:create
docker compose exec web php bin/console doctrine:migrations:migrate
```

Pour charger les données de démonstration :

```bash
docker compose exec web php bin/console doctrine:fixtures:load
```

Application : <http://localhost:8000/> — phpMyAdmin : <http://localhost:8080/>.

## Mise en production :

1. Faire une sauvegarde du code et de la BDD :
- Sauvegarde du code en faisant un commit et un push si on utilise Git (ce qui est le cas pour nous).
- Sauvegarde de la base de données (via Docker) :

```bash
docker compose exec -T database mysqldump -u root -proot symfony_db > backup_symfony_db_$(date +%F).sql
```

2. Supprimer les éléments de débogage :
- Supprimer tous les `dump()`, `var_dump()` ou `dd()` dans le code.

3. Exécuter les tests :
```bash
docker compose exec web php bin/phpunit
```

4. Vérifier l'absence d'éventuelles failles de sécurité :
- Vérifier qu'il n'y ait aucun mot de passe en dur ni aucune donnée importante.
- Vérifier que les dépendances installées n'ont pas de failles :
```bash
docker compose exec web composer audit
```

5. Configurer les variables d'environnement et passer en production :
- Dans le fichier `.env`, mettre la valeur de `APP_ENV` à `prod`.
- Dans le fichier `.env`, mettre la valeur de `APP_DEBUG` à `0`.

6. Installer les dépendances en prod :
```bash
docker compose exec web composer install --no-dev --optimize-autoloader
```

7. Nettoyer le cache :
```bash
docker compose exec web php bin/console cache:clear --env=prod
```

8. Tester l'application une fois lancée :
- Vérifier que tout fonctionne.
- Vérifier que le profiler Symfony n'apparaît pas, par exemple.
