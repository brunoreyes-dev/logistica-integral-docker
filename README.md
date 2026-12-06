# LOGISTICA INTEGRAL PERU
## Sistema de gestion de envios con Docker

### Descripcion
Ambiente de desarrollo reproducible para la gestion de envios mediante Docker.

### Tecnologias
- Docker Engine
- Docker Compose
- Apache
- PHP 8.4
- mysqli
- MySQL 8.4
- Git y GitHub

### Arquitectura
- Servicio web: web-logistica
- Base de datos: mysql-logistica
- Imagen personalizada: logistica-web:1.0
- Red: logistica-network
- Volumen persistente: logistica-data
- Bind Mount: ./www:/var/www/html
- Puerto web: 8090
- Puerto MySQL: 3308

### Instalacion
1. Clonar el repositorio.
2. Copiar .env.example a .env.
3. Configurar las credenciales.
4. Ejecutar docker compose up -d --build.

### Acceso
- Inicio: http://localhost:8090
- Envios: http://localhost:8090/envios.php

### Base de datos
El archivo database/init.sql inicializa la tabla envios y sus diez registros cuando MySQL utiliza un volumen vacio.

### Persistencia
El volumen logistica-data conserva los datos al recrear contenedores. docker compose down conserva el volumen; docker compose down -v lo elimina.

### Pruebas realizadas
- Imagen personalizada construida.
- Extension mysqli comprobada.
- MySQL Healthy.
- Diez registros iniciales verificados.
- Aplicacion PHP conectada a MySQL.
- Bind Mount comprobado.
- Registro ENV011 conservado despues de recrear contenedores.

### Seguridad
El archivo .env contiene credenciales privadas y debe permanecer fuera de GitHub. Utilizar .env.example como plantilla.

### Estructura
Dockerfile, compose.yaml, database/init.sql, www/index.html, www/envios.php, .env.example, .gitignore y .dockerignore.

### Datos academicos
Curso: Herramientas de Desarrollo.
Empresa: Logistica Integral Peru.
Evaluacion: Implementacion y automatizacion de ambientes de desarrollo mediante Docker.
