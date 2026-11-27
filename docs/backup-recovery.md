# Database Backup and Recovery

## Backup

Create an encrypted/off-host copy of `backups/` through your deployment platform after each dump. The local folder is deliberately ignored by Git.

Run an on-demand PostgreSQL backup:

```bash
docker compose --profile maintenance run --rm database-backup
```

The command creates a custom-format PostgreSQL dump in `backups/`. Schedule the same command from the host or deployment platform at least daily, then retain copies according to the approved data-retention policy.

## Recovery drill

Run this only against a disposable environment. It replaces the target database.

1. Start the application stack and locate the selected dump in `backups/`.
2. Stop public web traffic or use a disposable database instance.
3. Drop and recreate the target database, then restore the dump:

```bash
docker compose exec database sh -c 'export PGPASSWORD="$POSTGRES_PASSWORD"; dropdb --if-exists --username="$POSTGRES_USER" "$POSTGRES_DB"; createdb --username="$POSTGRES_USER" "$POSTGRES_DB"'
docker compose exec database sh -c 'export PGPASSWORD="$POSTGRES_PASSWORD"; pg_restore --username="$POSTGRES_USER" --dbname="$POSTGRES_DB" --clean --if-exists /backups/REPLACE_WITH_BACKUP.dump'
```

4. Run migrations, then verify data and application health:

```bash
docker compose exec app php artisan migrate --force
docker compose exec app php artisan directory:launch-readiness
docker compose ps
```

Record the drill date, restore duration, selected backup, and verification result. Do not perform these destructive recovery commands against production without an approved maintenance window and a fresh backup.
