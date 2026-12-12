# Caso de Estudio 2

Ejecutar `CasoEstudioMN.sql` desde MySQL Workbench.

- **XAMPP.** Copiar `CasoEstudio2` a `htdocs`, iniciar Apache y abrir `http://localhost/CasoEstudio2/`. La conexión usa `127.0.0.1:3307` con `root` y contraseña vacía.
- **Compose.** Copiar `.env.example` como `.env` y ajustar las credenciales. En Docker Desktop, `host.docker.internal` apunta a la PC. Usar en `DB_PORT` el puerto de MySQL que aparece en Workbench, ya sea el del servicio instalado o el publicado por su contenedor. Ejecutar `docker compose up --build -d` y abrir `http://localhost:8080/CasoEstudio2/`.
