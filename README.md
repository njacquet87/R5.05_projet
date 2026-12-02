
# Projet de TP de R5.05 : 

Projet de gestion de jeux video avec

### Commande pour lancer le projet : 

à la racine

Lancer docker : 
- docker compose up -d

Ensuite : 
- composer install

Enfin, pour créer la base de données et mettre les données dedans : 
- docker compose exec web php bin/console doctrine:database:create
- docker compose exec web php bin/console doctrine:migrations:migrate
- docker compose exec web php bin/console doctrine:fixtures:load

Liens pour le Front :
- http://localhost:8000/

Liens pour PhpMyAdmin : 
- http://localhost:8080/
