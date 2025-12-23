#!/bin/sh
set -e

# Ejecuta las migraciones y optimizaciones en producción
if [ "$APP_ENV" != "local" ]; then
    echo "Ejecutando optimizaciones para producción..."
    #php artisan migrate --force
    php artisan config:clear
    php artisan view:clear
fi

# Crea el enlace simbólico de almacenamiento
php artisan storage:link

# Inicia Octane
COMMAND="php artisan octane:frankenphp --host=0.0.0.0 --port=80 --admin-port=2019"

if [ "$APP_ENV" = "local" ]; then
  echo "Iniciando Octane con recarga en caliente..."
  COMMAND="$COMMAND"
else
  echo "Iniciando Octane para producción..."
fi

exec /bin/sh -c "$COMMAND"