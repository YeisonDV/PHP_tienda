# ⚡ Guía Rápida - Tienda PHP

## 🎯 Acceso Rápido

| Módulo | URL |
|--------|-----|
| **Dashboard** | http://localhost/tienda_php/public/ |
| **Productos** | http://localhost/tienda_php/productos/list.php |
| **Categorías** | http://localhost/tienda_php/categorias/list.php |
| **Clientes** | http://localhost/tienda_php/clientes/list.php |
| **Facturas** | http://localhost/tienda_php/factura/list.php |
| **Test Conexión** | http://localhost/tienda_php/test_conexion.php |

---

## 🚀 Primeros Pasos

### 1. Verificar Conexión
```
Abre: http://localhost/tienda_php/test_conexion.php
Debería mostrar: ✓ Todo está funcionando correctamente
```

### 2. Acceder al Dashboard
```
Abre: http://localhost/tienda_php/public/index.php
Verás el menú principal con 4 opciones
```

### 3. Crear una Categoría (Opcional)
```
1. Click en "Categorías"
2. Click en "Nueva Categoría"
3. Ingresa el nombre (ej: Electrónica)
4. Click en "Guardar"
```

### 4. Ver Productos
```
1. Click en "Productos"
2. Verás una lista de 5 productos de ejemplo
3. Puedes editar, eliminar o crear nuevos
```

### 5. Ver Clientes
```
1. Click en "Clientes"
2. Verás una lista de 3 clientes de ejemplo
3. Puedes crear, editar o eliminar clientes
```

### 6. Crear una Factura (Lo Principal)
```
1. Click en "Facturas"
2. Click en "Nueva Factura"
3. Selecciona un cliente de la lista
4. Click en "Crear Factura"
5. En el siguiente paso:
   - Selecciona un producto
   - Ingresa la cantidad
   - Click en "Agregar"
6. El total se actualiza automáticamente
7. Puedes agregar más productos si lo deseas
```

---

## 💾 Base de Datos

### Datos Precargados

**Productos (5):**
- Monitor 24" Full HD - $780,000
- Teclado Mecánico - $320,000
- Mouse Gaming - $150,000
- Webcam HD - $200,000
- Hub USB - $85,000

**Clientes (3):**
- Juan Pérez (juan@email.com)
- María García (maria@email.com)
- Carlos López (carlos@email.com)

**Categorías (3):**
- Electrónica
- Periféricos
- Accesorios

---

## ⚙️ Cambiar Credenciales BD

Si tu usuario/contraseña de MySQL es diferente:

1. Abre: `config/conexion.php`
2. Modifica estas líneas:
   ```php
   $usuario = 'root';        // Tu usuario
   $contrasena = '';         // Tu contraseña
   ```
3. Guarda el archivo

---

## 🆘 Errores Comunes y Soluciones

### Error: "Error en la conexión"
```
✓ Verifica que MySQL está corriendo (XAMPP Control Panel)
✓ Verifica que la contraseña en config/conexion.php es correcta
✓ Verifica que la BD "inventario" existe
```

### Error: "No hay datos"
```
✓ Abre test_conexion.php
✓ Si muestra errores, importa inventario.sql nuevamente
✓ Usa phpMyAdmin para verificar que existen las tablas
```

### Error: "Tabla no existe"
```
✓ Abre phpMyAdmin: http://localhost/phpmyadmin
✓ Selecciona la BD "inventario"
✓ Si no existe, importa inventario.sql
```

---

## 📚 Archivos Importantes

| Archivo | Función |
|---------|---------|
| `config/conexion.php` | Conexión a MySQL - EDITAR si cambias credenciales |
| `inventario.sql` | Script de BD - Importar en phpMyAdmin si no existe BD |
| `test_conexion.php` | Verifica que todo funciona |
| `public/index.php` | Dashboard principal |

---

## ✅ Checklist de Configuración

- [ ] Apache está corriendo (XAMPP Control Panel)
- [ ] MySQL está corriendo (XAMPP Control Panel)
- [ ] La BD "inventario" existe (phpMyAdmin)
- [ ] test_conexion.php muestra todo en verde
- [ ] Puedes acceder a http://localhost/tienda_php/public/
- [ ] Ves datos en Productos, Clientes y Categorías

---

## 🎓 Aprendizaje

Para entender mejor el código:

1. **Productos/list.php** - Consulta SELECT básica
2. **Productos/create.php** - Formulario HTML
3. **Productos/store.php** - INSERT con PDO
4. **Productos/edit.php** - Buscar un registro
5. **Productos/update.php** - UPDATE con PDO
6. **Factura/view.php** - JOIN entre tablas

---

**¡Estás listo! 🎉 Comienza a usar la aplicación.**
