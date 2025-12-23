FROM bestmenu:dev

# Instala Supervisor
RUN apk add --update supervisor \
    && rm -rf /var/cache/apk/*

# Copia la configuración de Supervisor
# Crea este archivo en tu host: ./docker-configs/supervisor/supervisord.conf
COPY .docker/supervisor/supervisord.conf /etc/supervisor/conf.d/supervisord.conf

# El comando principal de este contenedor es Supervisor
CMD ["/usr/bin/supervisord", "-n", "-c", "/etc/supervisor/conf.d/supervisord.conf"]
