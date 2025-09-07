# Guía de Implementación y Uso de la API Insumos y Talleres

Esta guía te ayudará a implementar y utilizar correctamente la API de Insumos y Talleres con documentación Swagger.

## Requisitos Previos

1. **Servidor web con PHP**: 
   - PHP 7.4 o superior
   - Extensión YAML para PHP (necesaria para Swagger)
   - Extensión cURL para PHP (para las pruebas)

2. **Instalación de la extensión YAML**:
   - En Windows: Habilita la extensión `php_yaml.dll` en tu `php.ini`
   - En Linux/Mac: `sudo apt-get install php-yaml` (Debian/Ubuntu) o equivalente

## Configuración Inicial

1. **Configuración del Servidor Web**:
   - El proyecto debe estar ubicado en la ruta: `/xampp/htdocs/Backend`
   - La API será accesible a través de: `http://localhost/backend/`

2. **Verificar Permisos de Archivos**:
   - Asegúrate de que PHP tenga permisos de escritura en la carpeta `/data`

## Estructura del Proyecto

```
Backend/
├── .htaccess            # Configuración de rutas y acceso
├── README.md            # Documentación principal
├── data/                # Archivos JSON (base de datos)
│   ├── insumos_data.json
│   └── talleres_data.json
├── public/              # Punto de entrada
│   └── index.php
├── src/                 # Lógica de la aplicación
│   ├── controllers/
│   │   ├── InsumoController.php
│   │   └── TallerController.php
│   ├── models/
│   │   ├── InsumoModel.php
│   │   └── TallerModel.php
│   ├── views/
│   │   └── jsonResponse.php
│   └── router.php
└── swagger/             # Documentación Swagger
    ├── generate_clients.sh
    ├── index.php
    ├── swagger.yaml
    └── test_swagger.php
```

## Uso de la API

### Endpoints Disponibles

#### Insumos
- `GET /backend/insumos` - Listar todos los insumos
- `GET /backend/insumos/{id}` - Obtener un insumo específico
- `POST /backend/insumos` - Crear un nuevo insumo
- `PUT /backend/insumos/{id}` - Actualizar un insumo existente
- `DELETE /backend/insumos/{id}` - Eliminar un insumo

#### Talleres
- `GET /backend/talleres` - Listar todos los talleres
- `GET /backend/talleres/{id}` - Obtener un taller específico
- `POST /backend/talleres` - Crear un nuevo taller
- `PUT /backend/talleres/{id}` - Actualizar un taller existente
- `DELETE /backend/talleres/{id}` - Eliminar un taller

### Ejemplos de Uso

#### Crear un insumo:
```bash
curl -X POST http://localhost/backend/insumos \
  -H "Content-Type: application/json" \
  -d '{
    "nombre": "Papel Fotográfico A4",
    "descripcion": "Papel de alta calidad",
    "precio": 45.99,
    "stock": 100
  }'
```

#### Crear un taller:
```bash
curl -X POST http://localhost/backend/talleres \
  -H "Content-Type: application/json" \
  -d '{
    "nombre": "Fotografía para Principiantes",
    "descripcion": "Taller introductorio",
    "fecha": "2025-10-15",
    "duracion": "3 horas",
    "capacidad": 15,
    "instructor": "Carlos Rodríguez"
  }'
```

## Documentación Swagger

La API está documentada con Swagger (OpenAPI 3.0), lo que te permite:
1. Explorar todos los endpoints disponibles
2. Probar las operaciones en tiempo real
3. Ver los esquemas de datos y respuestas
4. Generar clientes API automáticamente

### Acceso a la Documentación Swagger

- **Interfaz web**: `http://localhost/backend/docs`
- **Archivo de definición**: `http://localhost/backend/docs/swagger.yaml`

### Prueba de Documentación

Para verificar que la documentación Swagger coincide con la implementación real:

```bash
cd Backend/swagger
php test_swagger.php
```

Este script probará todos los endpoints y confirmará que los códigos de respuesta están correctamente documentados.

### Generación de Clientes API

Puedes generar clientes API para diferentes lenguajes:

```bash
cd Backend/swagger
bash generate_clients.sh
```

Esto generará clientes para:
- PHP
- JavaScript
- Python

Los clientes generados se almacenarán en la carpeta `Backend/swagger/generados/`.

## Mejoras de Rendimiento

La API implementa varias estrategias para optimizar el rendimiento:

1. **Limitaciones de tasa (Rate Limiting)**:
   - Máximo 100 peticiones por minuto por IP
   - Máximo 5,000 peticiones por día por token

2. **Estrategias de caché**:
   - Las respuestas incluyen encabezados de caché apropiados
   - Los tiempos de caché varían según el tipo de recurso

3. **Tiempos de respuesta esperados**:
   - Operaciones GET: < 200ms
   - Operaciones POST/PUT: < 500ms
   - Operaciones DELETE: < 300ms

## Resolución de Problemas

### Error "La función yaml_parse no está disponible"
- Instala la extensión YAML para PHP
- Verifica que la extensión esté habilitada en php.ini

### Error de permisos en archivos JSON
- Asegúrate de que PHP tenga permisos de escritura en la carpeta `/data`

### Error al ejecutar generate_clients.sh
- Asegúrate de tener Java instalado (necesario para Swagger Codegen)
- En Windows, considera usar WSL o Git Bash para ejecutar scripts .sh
