# ==============================================================================
# DETECCIÓN AUTOMÁTICA DE ENTORNO
# ==============================================================================
# Lee el archivo .env para determinar el entorno. Si no existe o está vacío,
# se asume 'production' por seguridad.

# Detección del sistema operativo
ifeq ($(OS),Windows_NT)
    # Windows: usa el script PowerShell auxiliar
    export APP_ENV ?= $(shell powershell -ExecutionPolicy Bypass -File "$(CURDIR)\get_env_var.ps1" -varName "APP_ENV")
else
    # Linux/macOS: usa comandos de shell estándar
    export APP_ENV ?= $(shell grep -E '^APP_ENV=' .env | cut -d '=' -f2- | xargs)
endif

# Si APP_ENV sigue vacío, establece 'production' como valor por defecto
ifeq ($(APP_ENV),)
    APP_ENV = production
endif

# Imprime el entorno detectado para confirmación del usuario
$(info Entorno detectado por Makefile: $(APP_ENV))

# ==============================================================================
# DEFINICIÓN DE VARIABLES DE ENTORNO
# ==============================================================================

# Por defecto, se asumen las variables de producción
DOCKER_PROJECT_NAME := bestmenu
DOCKER_IMAGE_NAME := bestmenu:latest
DOCKER_COMPOSE_FILE := docker-compose.yml
DOCKER_APP_CONTAINER := bestmenu

# Si el entorno es 'local', se sobreescriben las variables para desarrollo
ifeq ($(APP_ENV), local)
    DOCKER_PROJECT_NAME := bestmenu-dev
    DOCKER_IMAGE_NAME := bestmenu:dev
    DOCKER_COMPOSE_FILE := docker-compose.local.yml
    DOCKER_APP_CONTAINER := bestmenu-dev
endif

# ==============================================================================
# DEFINICIÓN DE VARIABLES PARA ENTORNO MOBILE
# ==============================================================================
DOCKER_PROJECT_NAME_MOBILE := bestmenu-mobile
DOCKER_COMPOSE_FILE_MOBILE := docker-compose.mobile.yml
DOCKER_APP_CONTAINER_MOBILE := bestmenu-mobile # Nombre del contenedor de la app

# ==============================================================================
# COMANDOS PARA GESTIONAR AMBOS ENTORNOS (DEV + MOBILE)
# ==============================================================================

.PHONY: run-all down-all

run-all:
	@echo "Iniciando todos los entornos (dev y mobile)..."
	docker compose -f $(DOCKER_COMPOSE_FILE) -f $(DOCKER_COMPOSE_FILE_MOBILE) up -d --build

down-all:
	@echo "Deteniendo todos los entornos (dev y mobile)..."
	docker compose -f $(DOCKER_COMPOSE_FILE) -f $(DOCKER_COMPOSE_FILE_MOBILE) down --remove-orphans


# ==============================================================================
# COMANDOS PRINCIPALES (se adaptan al entorno dev/prod)
# ==============================================================================

.PHONY: build down run migrate seeder sh install deps perms link storage storage-clear csv ngrok

build:
	@echo "Construyendo imagen para el entorno '$(APP_ENV)'..."
	docker compose -p $(DOCKER_PROJECT_NAME) -f $(DOCKER_COMPOSE_FILE) build

down:
	@echo "Deteniendo servicios para el entorno '$(APP_ENV)'..."
	docker compose -p $(DOCKER_PROJECT_NAME) -f $(DOCKER_COMPOSE_FILE) down

run:
	@echo "Iniciando servicios para el entorno '$(APP_ENV)' en segundo plano..."
	docker compose -p $(DOCKER_PROJECT_NAME) -f $(DOCKER_COMPOSE_FILE) up -d

migrate:
	docker exec -i $(DOCKER_APP_CONTAINER) /bin/sh -c "php artisan migrate --force"

migrate-mobile:
	docker exec -i $(DOCKER_APP_CONTAINER) /bin/sh -c "php artisan migrate --path=database/migrations/Mobile --force"

seeder:
	docker exec -i $(DOCKER_APP_CONTAINER) /bin/sh -c "php artisan db:seed InstallCentralSeeder --force"

clear:
	docker exec -i $(DOCKER_APP_CONTAINER) /bin/sh -c "php artisan lighthouse:clear-cache"

sh:
	docker exec -it $(DOCKER_APP_CONTAINER) /bin/sh

# ==============================================================================
# COMANDOS PARA ENTORNO MOBILE
# ==============================================================================

.PHONY: build-mobile down-mobile run-mobile sh-mobile migrate-mobile-all migrate-on-mobile

build-mobile:
	@echo "Construyendo imagen para el entorno 'mobile'..."
	docker compose -p $(DOCKER_PROJECT_NAME_MOBILE) -f $(DOCKER_COMPOSE_FILE_MOBILE) build

down-mobile:
	@echo "Deteniendo servicios para el entorno 'mobile'..."
	docker compose -p $(DOCKER_PROJECT_NAME_MOBILE) -f $(DOCKER_COMPOSE_FILE_MOBILE) down

run-mobile:
	@echo "Iniciando servicios para el entorno 'mobile' en segundo plano..."
	docker compose -p $(DOCKER_PROJECT_NAME_MOBILE) -f $(DOCKER_COMPOSE_FILE_MOBILE) up -d

sh-mobile:
	docker exec -it $(DOCKER_PROJECT_NAME_MOBILE) /bin/sh

migrate-mobile-all:
	docker exec -i $(DOCKER_APP_CONTAINER_MOBILE) /bin/sh -c "php artisan migrate --force"

migrate-on-mobile:
	docker exec -i $(DOCKER_APP_CONTAINER_MOBILE) /bin/sh -c "php artisan migrate --path=database/migrations/Mobile --force"

# ==============================================================================
# COMANDOS DE UTILIDAD
# ==============================================================================

deps:
	docker run --rm --interactive --tty --volume $(CURDIR):/app composer bash -c "git config --global --add safe.directory /app && composer update --optimize-autoloader --ignore-platform-req=ext-redis --ignore-platform-req=ext-gd"
#	docker run --rm --interactive --tty --volume $(CURDIR):/app composer bash -c "git config --global --add safe.directory /app && composer update --no-dev --optimize-autoloader --ignore-platform-req=ext-redis --ignore-platform-req=ext-gd"
	docker run --rm -v .:/var/www/html -u root -i node:lts-alpine /bin/sh -c "cd /var/www/html && npm install && npm run build"

perms:
	docker exec -it $(DOCKER_APP_CONTAINER) /bin/sh -c "chown -R www-data:www-data /var/www/html/storage"
	docker exec -it $(DOCKER_APP_CONTAINER) /bin/sh -c "chown -R www-data:www-data /var/www/html/bootstrap/cache"
perms-777:
	docker exec -it $(DOCKER_APP_CONTAINER) /bin/sh -c "chmod -R 777 /var/www/html/storage"
	docker exec -it $(DOCKER_APP_CONTAINER) /bin/sh -c "chmod -R 777 /var/www/html/bootstrap/cache"

perms-mobile:
	docker exec -it $(DOCKER_APP_CONTAINER_MOBILE) /bin/sh -c "chown -R www-data:www-data /var/www/html/storage"
	docker exec -it $(DOCKER_APP_CONTAINER_MOBILE) /bin/sh -c "chown -R www-data:www-data /var/www/html/bootstrap/cache"
perms-777-mobile:
	docker exec -it $(DOCKER_APP_CONTAINER_MOBILE) /bin/sh -c "chmod -R 777 /var/www/html/storage"
	docker exec -it $(DOCKER_APP_CONTAINER_MOBILE) /bin/sh -c "chmod -R 777 /var/www/html/bootstrap/cache"
# chmod -R 777 /var/www/html/storage
# chmod -R 777 /var/www/html/bootstrap/cache

link:
	docker exec -i $(DOCKER_APP_CONTAINER) /bin/sh -c "php artisan storage:link"
link-mobile:
	docker exec -i $(DOCKER_APP_CONTAINER_MOBILE) /bin/sh -c "php artisan storage:link"

storage:
	docker exec -i $(DOCKER_APP_CONTAINER) /bin/sh -c "php artisan project:rebuild --reset --build"

storage-mobile:
	docker exec -i $(DOCKER_APP_CONTAINER_MOBILE) /bin/sh -c "php artisan project:rebuild --reset --build"

storage-clear:
	docker exec -i $(DOCKER_APP_CONTAINER) /bin/sh -c "php artisan project:rebuild --reset --build --clear-bucket"

storage-clear-mobile:
	docker exec -i $(DOCKER_APP_CONTAINER_MOBILE) /bin/sh -c "php artisan project:rebuild --reset --build --clear-bucket"

csv:
	docker exec -i $(DOCKER_APP_CONTAINER) /bin/sh -c "php artisan import:csv"

csv-mobile:
	docker exec -i $(DOCKER_APP_CONTAINER_MOBILE) /bin/sh -c "php artisan import:csv"

ngrok:
	php artisan ngrok --port=8001 --extra="--url=quick-kingfish-desired.ngrok-free.app"

ngrok-orangel:
	php artisan ngrok --port=8001 --extra="--url=centrally-dear-raccoon.ngrok-free.app"

uninstall:
	-@make run
	-@make storage-clear
	-@echo "Iniciando desinstalación y limpieza completa..."
	-@make down
	-@echo "Limpiando recursos de Docker (imágenes, caché, volúmenes)..."
	-docker image prune -a -f
	-docker builder prune -a -f
	-docker volume prune -a -f


uninstall-mobile:
	-@make run-mobile
	-@make storage-clear-mobile
	-@echo "Iniciando desinstalación y limpieza completa..."
	-@make down-mobile
	-@echo "Limpiando recursos de Docker (imágenes, caché, volúmenes)..."
	-docker image prune -a -f
	-docker builder prune -a -f
	-docker volume prune -a -f


install-mobile:
	@make deps
	@make build-mobile
	@make run-mobile
	@make migrate-mobile-all
	@make link-mobile
	@make csv-mobile
	@make storage-mobile
	@make migrate-on-mobile

install:
	@make deps
	@make build
	@make run
	@make migrate
	@make link
	@make csv
	@make storage
	@make migrate-mobile
