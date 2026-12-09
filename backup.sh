#!/bin/bash

PROJECT_DIR="$HOME/projets/docker-web-stack"
BACKUP_DIR="$PROJECT_DIR/backups"
DATE=$(date +"%Y-%m-%d_%H-%M-%S")

mkdir -p "$BACKUP_DIR"

cd "$PROJECT_DIR" || exit 1

if sudo docker exec web_mysql sh -c \
'exec mysqldump -u root -p"$MYSQL_ROOT_PASSWORD" docker_app' \
> "$BACKUP_DIR/docker_app_$DATE.sql"; then

    echo "[$DATE] Sauvegarde réussie"

else
    echo "[$DATE] Erreur de sauvegarde"
    rm -f "$BACKUP_DIR/docker_app_$DATE.sql"
    exit 1
fi

# Conserver uniquement les 7 sauvegardes les plus récentes
find "$BACKUP_DIR" -maxdepth 1 -type f \
-name 'docker_app_*.sql' -printf '%T@ %p\n' |
sort -rn |
tail -n +8 |
cut -d' ' -f2- |
while IFS= read -r file; do
    rm -f -- "$file"
    echo "Ancienne sauvegarde supprimée : $file"
done
