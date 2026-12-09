# Docker Web Stack

## Présentation

Projet DevOps de déploiement d'une application web PHP avec une architecture conteneurisée utilisant Docker et Docker Compose.

L'application communique avec une base de données MySQL à travers un réseau Docker privé.

## Architecture

- **Nginx** : serveur web et reverse proxy.
- **PHP-FPM 8.3** : exécution du code PHP.
- **MySQL 8.4** : stockage des données.
- **Docker Compose** : orchestration des services.
- **Docker Volume** : persistance des données MySQL.
- **Bash + Cron** : automatisation des sauvegardes SQL.

## Technologies

- Debian 13
- Docker Engine
- Docker Compose
- PHP 8.3
- Nginx
- MySQL 8.4
- Bash
- Cron
- Git / GitHub

## Fonctionnalités

- Déploiement multi-conteneurs.
- Communication entre services via un réseau Docker.
- Connexion PHP à MySQL avec PDO.
- Initialisation automatique de la base de données.
- Persistance des données avec un volume Docker.
- Sauvegarde et restauration avec mysqldump.
- Automatisation quotidienne des sauvegardes.
- Rotation des sauvegardes : conservation des 7 dernières.

## Installation

Cloner le dépôt :

```bash
git clone <URL_DU_DEPOT>
cd docker-web-stack
```

Créer le fichier d'environnement :

```bash
cp .env.example .env
vi .env
```

Configurer les variables MySQL dans `.env`.

Démarrer les services :

```bash
sudo docker compose up -d --build
```

Accéder à l'application :

```text
http://localhost:8080
```

## Gestion

Afficher les conteneurs :

```bash
sudo docker compose ps
```

Consulter les logs :

```bash
sudo docker compose logs -f
```

Arrêter les services sans supprimer les données :

```bash
sudo docker compose down
```

## Sauvegarde

Exécuter manuellement :

```bash
./backup.sh
```

Les sauvegardes sont enregistrées dans `backups/`.

## Restauration

```bash
sudo docker exec -i web_mysql sh -c 'exec mysql -u root -p"$MYSQL_ROOT_PASSWORD" docker_app' < backups/nom_du_fichier.sql
```

## Sécurité

- Identifiants stockés dans `.env`.
- Fichier `.env` exclu de Git.
- Sauvegardes SQL exclues de Git.
- MySQL accessible uniquement sur le réseau Docker interne.
- Nginx publié sur le port 8080.

## Auteur

Projet personnel réalisé dans le cadre de mon apprentissage DevOps et de l'administration des systèmes Linux.
