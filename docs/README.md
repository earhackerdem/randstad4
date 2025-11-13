# 📚 Documentación del API de Tareas

Esta carpeta contiene la documentación y archivos de configuración para trabajar con el API de Tareas.

## 📦 Archivos Disponibles

### 1. Task_API_Collection.postman_collection.json
Colección completa de Postman con todos los endpoints del API de Tareas.

**Contenido:**
- ✅ 9 endpoints CRUD completos
- ✅ 6 ejemplos de errores de validación
- ✅ Documentación detallada en cada request
- ✅ Ejemplos de respuestas exitosas y errores

### 2. Task_API_Environment.postman_environment.json
Archivo de ambiente para Postman configurado para desarrollo local.

**Variables incluidas:**
- `base_url`: http://localhost:8000/api
- `app_url`: http://localhost:8000

## 🚀 Cómo Importar en Postman

### Método 1: Importar Collection y Environment

1. Abre Postman
2. Click en **Import** (botón superior izquierdo)
3. Arrastra o selecciona ambos archivos:
   - `Task_API_Collection.postman_collection.json`
   - `Task_API_Environment.postman_environment.json`
4. Click en **Import**
5. Selecciona el environment "Task API - Local" en el dropdown superior derecho

### Método 2: Importar por URL (si está en repositorio)

```bash
# En Postman -> Import -> Link
https://raw.githubusercontent.com/[tu-usuario]/randstad4/[branch]/docs/Task_API_Collection.postman_collection.json
```

## 📋 Endpoints Disponibles

### Tasks CRUD

| Método | Endpoint | Descripción |
|--------|----------|-------------|
| GET | `/api/tasks` | Listar todas las tareas |
| POST | `/api/tasks` | Crear nueva tarea |
| GET | `/api/tasks/{id}` | Obtener tarea por ID |
| PUT | `/api/tasks/{id}` | Actualizar tarea |
| DELETE | `/api/tasks/{id}` | Eliminar tarea |

### Estructura de Task

```json
{
  "id": 1,
  "title": "Título de la tarea",
  "description": "Descripción opcional",
  "status": "pendiente",
  "created_at": "2024-01-01T10:00:00.000000Z",
  "updated_at": "2024-01-01T10:00:00.000000Z"
}
```

### Validaciones

#### Crear Tarea (POST)
- ✅ **title**: Requerido, string, máximo 255 caracteres
- ✅ **description**: Opcional, string
- ✅ **status**: Opcional, enum (pendiente, en progreso, completada) - Default: pendiente

#### Actualizar Tarea (PUT)
- ✅ **title**: Opcional, string, máximo 255 caracteres
- ✅ **description**: Opcional, string
- ✅ **status**: Opcional, enum (pendiente, en progreso, completada)

## 🧪 Pruebas con Postman

### Test 1: Crear una tarea
```json
POST /api/tasks
{
  "title": "Mi primera tarea",
  "description": "Descripción de prueba",
  "status": "pendiente"
}
```

**Respuesta esperada: 201 Created**

### Test 2: Listar todas las tareas
```
GET /api/tasks
```

**Respuesta esperada: 200 OK**

### Test 3: Obtener tarea específica
```
GET /api/tasks/1
```

**Respuesta esperada: 200 OK**

### Test 4: Actualizar tarea
```json
PUT /api/tasks/1
{
  "status": "completada"
}
```

**Respuesta esperada: 200 OK**

### Test 5: Eliminar tarea
```
DELETE /api/tasks/1
```

**Respuesta esperada: 200 OK**

## 🔍 Ejemplos de Errores

La colección incluye ejemplos de todos los errores posibles:

1. **Error 422 - Validación:**
   - Título vacío
   - Título muy largo (>255)
   - Status inválido

2. **Error 404 - No encontrado:**
   - GET de tarea inexistente
   - UPDATE de tarea inexistente
   - DELETE de tarea inexistente

## 🛠️ Configuración para Otros Ambientes

Si necesitas usar el API en otros ambientes (staging, production), puedes:

1. Duplicar el archivo de environment
2. Modificar las variables según tu ambiente:

```json
{
  "key": "base_url",
  "value": "https://api.tudominio.com/api",
  "enabled": true
}
```

## 📖 Recursos Adicionales

- [Documentación de Postman](https://learning.postman.com/docs/getting-started/introduction/)
- [Laravel API Resources](https://laravel.com/docs/12.x/eloquent-resources)
- [Laravel Validation](https://laravel.com/docs/12.x/validation)

## 🤝 Contribuir

Si encuentras algún error en la documentación o colección de Postman:

1. Abre un issue en el repositorio
2. Propón cambios en un Pull Request
3. Actualiza la colección con los nuevos endpoints

---

**Última actualización:** 2024
**Versión del API:** 1.0.0
**Autor:** Randstad4 Team

