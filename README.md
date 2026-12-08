# Projet R5.05 — installation et déploiement

## Installation locale (Docker Compose)

Nous utilisons docker pour lancer le projet. Docker permet d'avoir le même environement de travail dans toute l'équipe (se qui est pratique quand tout le monde n'a pas le même système d'exploitation, comme nous) alors que wamp server n'est disponible que sur windows.

### Prérequis pour l'instalation :

Avoir docker et le démarrer.
Avoir docker compose de disponible.
Etre sûr que les ports 8000, 3307 et 8080 ne sont pas utilisé par d'autres applications.
Etre sûr que le fichier `.env` se trouve à la racine du projet et générer un clé secrete pour `APP_SECRET` avec la commande `docker compose exec web php -r "echo bin2hex(random_bytes(16)) . PHP_EOL;"`
Etre sûr que le fichier `composer.lock` se trouve à la racine du projet.
Etre sûr que le dossier `public/uploads` se trouve dans le projet.

### Commandes à faire pour lancer le projet :

À la racine du projet :

```bash
docker compose down --volumes --remove-orphans
docker compose up -d
docker compose exec web php -r "echo bin2hex(random_bytes(16)) . PHP_EOL;" #à mettre dans le .env pour APP_SECRET
docker compose exec web composer install
```

Avant de lancer la création de la base de données, il faut attendre que le service lié à la base de donnée soit lancé. Pour vérifier si il est lancé, vous pouvez utiliser la commande `docker compose ps`.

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
- Sauvegarde du code en faisant un commit et un push si on utilise git (se qui est le cas pour nous).
- Sauvegarde de la base de données (via docker) : 

```bash
docker compose exec -T database mysqldump -u root -proot symfony_db > backup_symfony_db_$(date +%F).sql
```

2. Supprimmer les débogage : 
- Supprimmer tous les `dump()`, `var_dump()` ou `dd()` dans le code.

3. Executer les test :
```bash
docker compose exec web php bin/phpunit
```

4. Retirez toutes éventuelles failles de sécurité : 
- Vérifiez qu'il n'y ai aucun mot de passe en dure, ou de données importantes.
- Vérifiez que les dépendances installées n'on pas de failles : 
```bash
docker compose exec web composer audit
```

5. Configurer les variables d'environnement et passer en prod :
- Dans le fichier `.env` , mettre la valeur de `APP_ENV` à `prod`.
- Dans le fichier `.env`, mettre la valeur de `APP_DEBUG` à `0`.

6. Installer les dépendances en prod :
```bash
docker compose exec web composer install --no-dev --optimize-autoloader
```

7. Nettoyer le cache :
```bash
docker compose exec web php bin/console cache:clear --env=prod
```

8. Tester l'application une fois lancée.
- Vérifier que tout fonctionne.
- Vérifier que le profiler Symfony n'apparait pas par exemple.
