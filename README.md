# API RESTful Insumos y Talleres

API RESTful desarrollada en PHP siguiendo el patrón MVC para gestionar insumos/productos y talleres.

## Estructura del Proyecto

- `public/` — Punto de entrada (`index.php`)
- `src/` — Lógica de la aplicación (controladores, modelos, vistas, router)
- `data/` — Archivos JSON con la información persistente
- `swagger/` — Documentación de la API con Swagger/OpenAPI

## Endpoints y Métodos

### Insumos/Productos
- `GET /insumos` — Listar todos los insumos disponibles
- `GET /insumos/{id}` — Obtener insumo por ID
- `POST /insumos` — Crear insumo (campos: `nombre`, `descripcion`, `precio`, `stock`)
- `PUT /insumos/{id}` — Actualizar insumo
- `DELETE /insumos/{id}` — Eliminar insumo

### Talleres
- `GET /talleres` — Listar todos los talleres disponibles
- `GET /talleres/{id}` — Obtener taller por ID
- `POST /talleres` — Crear taller (campos: `nombre`, `descripcion`, `fecha`, `duracion`, `capacidad`, `instructor`)
- `PUT /talleres/{id}` — Actualizar taller
- `DELETE /talleres/{id}` — Eliminar taller

## Documentación de la API (Swagger)
La API está documentada con Swagger (OpenAPI). Puedes acceder a la documentación en los siguientes endpoints:

- `/backend/docs` — Interfaz Swagger UI
- `/backend/docs/swagger.yaml` — Archivo de especificación Swagger

### Características de la documentación
- **Descripción completa**: Todos los endpoints, parámetros, solicitudes y respuestas están documentados.
- **Ejemplos**: Incluye ejemplos de solicitudes y respuestas para cada operación.
- **Códigos de estado**: Documenta todos los posibles códigos de respuesta HTTP.
- **Información de rendimiento**: Incluye datos sobre limitaciones de tasa, estrategias de caché y tiempos de respuesta esperados.
- **Generación de clientes**: Se incluye un script para generar clientes API para PHP, JavaScript y Python.

## Ejemplo de uso

- Crear un insumo:
  ```
  POST /insumos
  {
    "nombre": "Papel Fotográfico A4",
    "descripcion": "Papel fotográfico de alta calidad",
    "precio": 45.99,
    "stock": 100
  }
  ```

- Crear un taller:
  ```
  POST /talleres
  {
    "nombre": "Fotografía para Principiantes",
    "descripcion": "Taller introductorio a la fotografía digital",
    "fecha": "2025-10-15",
    "duracion": "3 horas",
    "capacidad": 15,
    "instructor": "Carlos Rodríguez"
  }
  ```

## Uso de Swagger
Para acceder a la documentación completa de la API y probarla interactivamente:

1. Accede a `/backend/docs` en tu navegador
2. Explora los diferentes endpoints de Insumos y Talleres
3. Prueba las operaciones directamente desde la interfaz de Swagger
4. Consulta los ejemplos de datos y respuestas para cada operación

## Herramientas para desarrollo y pruebas
- **Test de Swagger**: Ejecuta `php swagger/test_swagger.php` para verificar la documentación

---

Desarrollado para la Evaluación Sumativa U3 - Desarrollo Backend · 2025
