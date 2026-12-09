# LOGÍSTICA INTEGRAL PERÚ
## Sistema de gestión de envíos — Docker

Entorno de desarrollo contenerizado para una aplicación web de gestión de envíos, implementado mediante Docker Compose, Apache, PHP 8.4 y MySQL 8.4.

El proyecto automatiza la construcción de una imagen personalizada, la inicialización de la base de datos, la conexión entre servicios y la persistencia de información.

---

## 1. Objetivo del proyecto

Implementar un ambiente de desarrollo reproducible utilizando Docker, separando la aplicación web y el motor de base de datos en servicios independientes.

La solución permite:

- Construir una imagen personalizada para la aplicación web.
- Ejecutar Apache y PHP 8.4.
- Gestionar información mediante MySQL 8.4.
- Inicializar automáticamente la base de datos y sus registros.
- Comunicar servicios mediante una red Docker personalizada.
- Mantener los datos mediante volúmenes persistentes.
- Modificar el código localmente mediante Bind Mount.
- Centralizar la configuración mediante variables de entorno.

## 2. Tecnologías utilizadas

| Tecnología | Función |
|---|---|
| Docker Engine | Ejecución de contenedores |
| Docker Compose | Orquestación de servicios |
| Apache | Servidor web |
| PHP 8.4 | Lógica de aplicación |
| mysqli | Conexión PHP–MySQL |
| MySQL 8.4 | Gestión de base de datos |
| Git | Control de versiones |
| GitHub | Repositorio del proyecto |

## 3. Arquitectura

La solución está compuesta por dos servicios principales:

### Servicio web

- Servicio: `web`
- Contenedor: `web-logistica`
- Imagen personalizada: `logistica-web:1.0`
- Imagen base: `php:8.4-apache`
- Extensión instalada: `mysqli`
- Puerto interno: `80`
- Puerto publicado: `8090`
- Bind Mount: `./www:/var/www/html`

### Servicio de base de datos

- Servicio: `mysql`
- Contenedor: `mysql-logistica`
- Imagen: `mysql:8.4`
- Puerto interno: `3306`
- Puerto publicado: `3308`
- Base de datos: `logistica_db`
- Usuario de aplicación: `developer`
- Volumen persistente: `logistica-data`

### Recursos Docker

| Recurso | Nombre |
|---|---|
| Red | `logistica-network` |
| Volumen | `logistica-data` |
| Imagen web | `logistica-web:1.0` |

La aplicación se comunica con MySQL utilizando el nombre del servicio `mysql` como host interno. No depende de la dirección IP dinámica del contenedor.

La disponibilidad de MySQL se controla mediante un healthcheck. El servicio web espera a que la base de datos alcance el estado `healthy` antes de iniciarse.

## 4. Estructura del proyecto

```text
proyecto-logistica/
│
├── database/
│   └── init.sql
│
├── www/
│   ├── index.html
│   └── envios.php
│
├── .dockerignore
├── .env.example
├── .gitignore
├── Dockerfile
├── compose.yaml
└── README.md
```

## 5. Requisitos previos

Antes de ejecutar el proyecto, se requiere:

- Windows 10/11 o un sistema operativo compatible.
- Docker Desktop instalado y operativo.
- Docker Engine.
- Docker Compose.
- Git.

Para verificar las instalaciones:

```powershell
docker --version
docker compose version
git --version
```

## 6. Instalación y configuración

### 6.1 Clonar el repositorio

```powershell
git clone https://github.com/brunoreyes-dev/logistica-integral-docker.git

cd logistica-integral-docker
```

### 6.2 Crear el archivo de configuración

En PowerShell:

```powershell
Copy-Item .env.example .env
```

### 6.3 Configurar las variables de entorno

Editar el archivo `.env` y establecer las credenciales correspondientes.

Variables utilizadas:

| Variable | Descripción |
|---|---|
| `MYSQL_ROOT_PASSWORD` | Contraseña del administrador de MySQL |
| `MYSQL_DATABASE` | Nombre de la base de datos |
| `MYSQL_USER` | Usuario de aplicación |
| `MYSQL_PASSWORD` | Contraseña del usuario de aplicación |
| `MYSQL_PORT` | Puerto MySQL publicado en el host |
| `WEB_PORT` | Puerto web publicado en el host |

Los valores de `.env.example` son referenciales y deben reemplazarse antes de utilizar el entorno.

**Seguridad:** el archivo `.env` contiene información privada y está excluido del repositorio mediante `.gitignore`. No debe publicarse en GitHub.

## 7. Construcción y ejecución

Desde la raíz del proyecto:

```powershell
docker compose config --quiet
```

Validar la configuración antes de iniciar los servicios.

Construir la imagen personalizada e iniciar los contenedores:

```powershell
docker compose up -d --build
```

Consultar el estado:

```powershell
docker compose ps
```

Consultar los registros:

```powershell
docker compose logs
```

Consultar los registros de MySQL:

```powershell
docker compose logs mysql
```

## 8. Acceso a la aplicación

Una vez que los servicios estén activos:

| Recurso | Dirección |
|---|---|
| Página principal | http://localhost:8090 |
| Consulta de envíos | http://localhost:8090/envios.php |

La aplicación PHP consulta los registros almacenados en MySQL mediante la extensión `mysqli`.

## 9. Inicialización de la base de datos

El archivo:

`database/init.sql`

se monta dentro del directorio de inicialización automática de MySQL:

`/docker-entrypoint-initdb.d/01-init.sql`

Cuando MySQL inicializa un directorio de datos vacío:

1. Crea la base de datos configurada.
2. Crea el usuario de aplicación.
3. Ejecuta el script SQL.
4. Crea la tabla `envios`.
5. Inserta diez registros iniciales.

La tabla contiene los siguientes campos:

| Campo | Descripción |
|---|---|
| `id` | Identificador autoincremental |
| `codigo` | Código único del envío |
| `cliente` | Nombre del cliente |
| `origen` | Ciudad de origen |
| `destino` | Ciudad de destino |
| `peso` | Peso del envío |
| `costo` | Costo del servicio |
| `estado` | Estado del envío |
| `fecha_envio` | Fecha del envío |

Se utiliza codificación `utf8mb4` para permitir el almacenamiento y visualización correcta de caracteres especiales.

**Importante:** los scripts de `/docker-entrypoint-initdb.d/` se ejecutan durante la inicialización de una base de datos nueva. Modificar `init.sql` no vuelve a ejecutar automáticamente el script si el volumen ya contiene datos.

## 10. Persistencia de datos

El proyecto utiliza dos mecanismos de almacenamiento:

### Bind Mount

```yaml
./www:/var/www/html
```

Permite reflejar directamente en el contenedor los cambios realizados en los archivos locales de la aplicación.

### Volumen nombrado

```yaml
logistica-data:/var/lib/mysql
```

Conserva los archivos de la base de datos independientemente del ciclo de vida de los contenedores.

### Diferencia entre comandos

Detener y eliminar contenedores y redes:

```powershell
docker compose down
```

Este comando conserva el volumen nombrado.

Eliminar también los volúmenes asociados:

```powershell
docker compose down -v
```

**Advertencia:** el segundo comando elimina el volumen de datos del proyecto. Su ejecución puede ocasionar la pérdida definitiva de la información almacenada.

## 11. Comandos de administración

Consultar contenedores:

```powershell
docker compose ps
```

Consultar imágenes:

```powershell
docker images
```

Consultar volúmenes:

```powershell
docker volume ls
```

Consultar redes:

```powershell
docker network ls
```

Reconstruir la imagen web:

```powershell
docker compose build web
```

Reiniciar los servicios:

```powershell
docker compose restart
```

Detener y eliminar los contenedores:

```powershell
docker compose down
```

## 12. Validaciones técnicas realizadas

Durante las pruebas del proyecto se verificaron los siguientes aspectos:

- Construcción de la imagen personalizada `logistica-web:1.0`.
- Instalación y disponibilidad de la extensión `mysqli`.
- Ejecución de MySQL 8.4.
- Estado `healthy` del servicio de base de datos.
- Creación automática de `logistica_db`.
- Ejecución de `database/init.sql` desde un volumen vacío.
- Creación automática de la tabla `envios`.
- Inserción automática de diez registros.
- Visualización correcta de caracteres UTF-8.
- Respuesta HTTP 200 de la página principal y del módulo de envíos.
- Comunicación entre PHP y MySQL.
- Verificación del almacenamiento mediante Bind Mount.
- Conservación de un registro adicional después de eliminar y recrear el contenedor sin eliminar el volumen.
- Exclusión del archivo `.env` del control de versiones.

## 13. Solución de problemas

### MySQL no alcanza el estado healthy

Consultar:

```powershell
docker compose logs mysql
```

Verificar las variables de entorno y la disponibilidad del servicio.

### La aplicación no puede conectarse a MySQL

Comprobar que ambos servicios estén activos y que la variable `DB_HOST` tenga el valor `mysql`.

### No aparecen los diez registros iniciales

Verificar si el volumen ya contenía datos. El script `init.sql` solamente se ejecuta automáticamente durante la inicialización de una base de datos nueva.

### Los cambios locales no aparecen en la aplicación

Verificar que el Bind Mount `./www:/var/www/html` esté correctamente configurado.

## 14. Seguridad y configuración

- Las credenciales se administran mediante variables de entorno.
- `.env` está excluido de Git.
- `.env.example` proporciona una plantilla de configuración.
- `.dockerignore` evita incorporar archivos innecesarios al contexto de construcción.
- La aplicación no muestra públicamente detalles internos de errores de conexión o consulta.
- Los errores de PHP se registran en el servidor.

## 15. Integración continua con GitHub Actions

El repositorio incluye un workflow en `.github/workflows/docker-ci.yml` que automatiza una validación de integración continua.

Se ejecuta cuando se realiza un `push` a `main` o se abre/actualiza un Pull Request dirigido a `main`.

El workflow:
1. Obtiene el código del repositorio.
2. Crea un archivo local `.env` a partir de `.env.example` en el runner temporal.
3. Valida la configuración con `docker compose config --quiet`.
4. Construye la imagen web e inicia los servicios mediante `docker compose up -d --build`.
5. Espera a que MySQL alcance el estado `healthy`.
6. Comprueba HTTP 200 en la página principal y en `envios.php`.
7. Verifica que la inicialización automática haya insertado diez registros.
8. Detiene los servicios y elimina el volumen temporal del runner de CI.

Para consultar el resultado, ingresar a la pestaña **Actions** del repositorio y abrir la ejecución denominada **Docker CI**. Una ejecución exitosa (verde) confirma que la construcción y las comprobaciones automatizadas finalizaron correctamente.

El workflow utiliza únicamente valores de demostración de `.env.example`. No requiere publicar el archivo local `.env` ni configurar secretos personales.

## 16. Repositorio

**GitHub:**
https://github.com/brunoreyes-dev/logistica-integral-docker

El repositorio contiene los archivos de construcción, configuración, inicialización de base de datos y aplicación web necesarios para reproducir el entorno.

## 17. Información académica

- **Curso:** Herramientas de Desarrollo.
- **Proyecto:** Implementación y automatización de ambientes de desarrollo mediante Docker.
- **Organización simulada:** Logística Integral Perú.
- **Tecnologías principales:** Docker, Docker Compose, Apache, PHP y MySQL.

---

**Logística Integral Perú**
*Entorno de desarrollo contenerizado, automatizado y reproducible.*