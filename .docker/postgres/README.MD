# Crear Backups

docker exec -it postgres-server pg_dump -U postgres -d DATABASE > ./backups/postgres/backup_$(date +%Y%m%d_%H%M%S).sql
docker exec -it postgres-server pg_dump -U postgres -d db > ./backups/postgres/backup_1.sql