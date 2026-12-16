# Caso de Estudio 2

## XAMPP

1. Ejecutar `CasoEstudioMN.sql` en el servidor MySQL local (por ejemplo, desde MySQL Workbench).
2. Copiar la carpeta `CasoEstudio2` a `htdocs` e iniciar Apache.
3. Abrir `http://localhost/CasoEstudio2/`.

La conexión usa `127.0.0.1:3307`, usuario `root` y contraseña vacía, igual que en clase. Si el servidor local usa otros datos, se cambian en `Model/ConfigModel.php`.

## Docker

No requiere MySQL instalado: Compose levanta la aplicación y la base, y carga `CasoEstudioMN.sql` la primera vez.

```
docker compose up --build -d
```

Abrir `http://localhost:8080/CasoEstudio2/`.

- Para cambiar puertos o la contraseña, copiar `.env.example` como `.env`.
- `docker compose down` detiene todo y conserva los datos.
- `docker compose down -v` borra la base; el siguiente arranque la crea de nuevo.
