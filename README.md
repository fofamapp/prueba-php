# Prueba PHP: API de Tareas con Frontend y Docker

Este proyecto es una aplicación CRUD de tareas desarrollada en PHP (API REST), MySQL y un frontend en HTML, CSS y JavaScript. Todo el entorno se orquesta con Docker y Traefik para facilitar el desarrollo y despliegue local.

## Herramientas y tecnologías usadas

- **PHP 8.2** (con Apache): Backend/API REST.
- **MySQL 8**: Base de datos relacional.
- **phpMyAdmin**: Administración visual de la base de datos.
- **Nginx**: Servidor para el frontend estático.
- **Traefik**: Proxy reverso y enrutador de dominios locales (no necesitas editar tu archivo hosts).
- **Docker & Docker Compose**: Orquestación de contenedores.
- **HTML, CSS, JavaScript**: Frontend simple y responsivo.
- **Bootstrap & SweetAlert2**: Estilos y alertas modernas en el frontend.

## Instalación y ejecución

1. **Clona el repositorio**

```sh
git clone <url-del-repo>
cd prueba-php
```

2. **Levanta los servicios con Docker Compose**

```sh
docker-compose up -d
```

Esto iniciará todos los servicios necesarios: Traefik, Nginx (frontend), PHP (backend), MySQL y phpMyAdmin.

3. **Accede a la aplicación**

- **Frontend:** [http://app.localhost](http://app.localhost)
- **API (para pruebas):** [http://api.localhost/api.php](http://api.localhost/api.php)
- **phpMyAdmin:** [http://phpmyadmin.localhost](http://phpmyadmin.localhost)


## Estructura del proyecto

```
prueba-php/
├── backend/           # Código PHP (API REST, conexión, CORS)
├── frontend/          # HTML, CSS y JS del cliente
├── tareas.sql         # Script de base de datos inicial
├── docker-compose.yml # Orquestación de servicios
├── README.md          # Este archivo
└── respuestas.md      # Respuestas a preguntas teóricas
```

## Endpoints principales de la API

- `GET /api.php` — Lista todas las tareas
- `GET /api.php?id=ID` — Obtiene una tarea por ID
- `POST /api.php` — Crea una nueva tarea (campos: `titulo`, `descripcion`)
- `DELETE /api.php?id=ID` — Elimina una tarea por ID

## Notas y recomendaciones

- El frontend y el backend están separados y se comunican por HTTP usando fetch/AJAX.
- El backend implementa CORS para permitir peticiones desde el frontend.
- Puedes modificar el archivo `tareas.sql` para cambiar los datos iniciales.
- Si cambias el código fuente, puedes reiniciar los servicios con:

```sh
docker-compose restart
```

- Para detener y eliminar los contenedores:

```sh
docker-compose down
```

## Preguntas frecuentes

- **¿Por qué usar Traefik?**
  - Permite simular entornos reales con subdominios y facilita el desarrollo local con múltiples servicios. No necesitas modificar tu archivo hosts, Traefik se encarga del enrutamiento.
- **¿Cómo accedo a la base de datos?**
  - Usa phpMyAdmin en [http://phpmyadmin.localhost](http://phpmyadmin.localhost) con los datos de acceso indicados.
- **¿Puedo usar la API desde Postman o cURL?**
  - Sí, puedes probar los endpoints directamente.