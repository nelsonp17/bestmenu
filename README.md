# Best Menu (cracked)

## Up

### 1) Build docker images

```bash
make build
```

### 2) Run services as containers

```bash
make run
```

### 3) Get the dependencies

```bash
make deps
```

### 4) Fix permissions

```bash
make perms
```

Go to [http://localhost:8001](http://localhost:8001)


## Rama de desarrollo
```bash
git checkout development
```

## Rama de servidor
```bash
git checkout deploy
```

## Cambios en la rama development
Se usa feature "Caracteristica" cuando se haga una nueva funcionalidad de manera independiente del código principal, recuerde que cada feature se desarrolla en su propia rama lo que evita conflictos con otras caracteristicas en el desarrollo

### Crear una caracteristica
Recuerde estar siempre en la rama development
```bash
git checkout development
```

También recuerde tener siempre los ultimos cambios use git pull despues de git checkout development
```bash
git pull
```

Ahora si creamos la nueva rama con
```bash
git checkout -b feature/FUNCIONALIDAD
```

### Fucionar feature con rama development
```bash
git checkout development
git merge feature/FUNCIONALIDAD
```

### Eliminar rama feature
```bash
git branch -d feature/FUNCIONALIDAD
```


### Compartir por ngrok
```bash
php artisan ngrok --port=8001 --extra="--url=quick-kingfish-desired.ngrok-free.app"
```



### Compiar dependecias con composer y npm
```bash
docker run --rm --interactive --tty --volume $PWD:/app composer bash -c "git config --global --add safe.directory /app && composer update --no-dev --optimize-autoloader --ignore-platform-req=ext-redis --ignore-platform-req=ext-gd"


docker run --rm -v .:/var/www/html -u root -i node:lts-alpine /bin/sh -c "cd /var/www/html && npm install && npm run build"
```


### Instrucciones para correr el proyecto

Ir a .docker/postgres desde la terminal y correr
```bash
docker compose up -d
```

Esto es la base de datos del proyecto

Desde la carpeta raiz del proyecto correr
```bash
make install
```

### Desinstalar el proyecto

Ejecutar el archivo ./uninstall.sh

### Permisos al proyecto
```bash
sudo chown -R nelson:nelson /mnt/e/Proyectos/docker/FOOD/foodscan
```