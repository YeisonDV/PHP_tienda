# Tienda PHP - Sistema de Gestión de Inventario

## Descripción

Sistema completo de gestión de tienda desarrollado con **PHP**, **MySQL** y **HTML/CSS**. Permite administrar productos, categorías, clientes y facturas de forma sencilla.

---

##  Características

 **CRUD Productos** - Crear, leer, editar y eliminar productos  
 **CRUD Categorías** - Gestionar categorías de productos  
 **CRUD Clientes** - Administrar información de clientes  
 **CRUD Facturas** - Sistema completo de facturación  
 **Detalle de Facturas** - Agregar y quitar productos de facturas  
 **Cálculo Automático** - Total de facturas se actualiza automáticamente  
 **Validaciones** - Control de datos obligatorios  
 **Diseño Responsivo** - Interfaz moderna y profesional  
 **Seguridad** - Protección contra inyección SQL con PDO  

---

##  Instalación y Configuración

### 1. **Requisitos Previos**
- XAMPP instalado en `C:\xampp`
- MySQL corriendo
- Apache corriendo

### 2. **Archivos de Base de Datos**

El archivo `inventario.sql` contiene:
- **Creación de la BD** `inventario`
- **Tablas necesarias** (productos, categorías, clientes, facturas, detalle_factura)
- **Datos de ejemplo** para pruebas

Importar el archivo en phpMyAdmin:

```
http://localhost/phpmyadmin
1. Click en "Importar"
2. Selecciona: c:\xampp\htdocs\tienda_php\inventario.sql
3. Click en "Enviar"
```

O desde línea de comandos:
```bash
cd c:\xampp\mysql\bin
mysql.exe -u root < c:\xampp\htdocs\tienda_php\inventario.sql
```

### 3. **Configuración de Conexión**

El archivo `config/conexion.php` está preconfigurado:
- **Host:** localhost
- **Usuario:** root
- **Contraseña:** (vacía)
- **Base de datos:** inventario

Si necesitas cambiar estas credenciales, edita `config/conexion.php`

---

##  Acceso a la Aplicación

### URL Principal
```
http://localhost/tienda_php/public/index.php
```

O simplemente:
```
http://localhost/tienda_php/public/
```

### Prueba de Conexión
Verifica que todo esté funcionando:
```
http://localhost/tienda_php/test_conexion.php
```

---

##  Estructura del Proyecto

```
tienda_php/
│
├── public/
│   ├── index.php              → Dashboard principal
│   └── productos.php          → Redirecciona a productos
│
├── config/
│   └── conexion.php           → Configuración de BD
│
├── productos/
│   ├── list.php               → Listar productos
│   ├── create.php             → Formulario crear
│   ├── store.php              → Guardar en BD
│   ├── edit.php               → Formulario editar
│   ├── update.php             → Actualizar en BD
│   └── delete.php             → Eliminar de BD
│
├── categorias/
│   ├── list.php, create.php, store.php, edit.php, update.php, delete.php
│
├── clientes/
│   ├── list.php, create.php, store.php, edit.php, update.php, delete.php
│
├── factura/
│   ├── list.php               → Listar facturas
│   ├── create.php             → Seleccionar cliente
│   ├── store.php              → Crear factura
│   ├── view.php               → Ver detalles y agregar productos
│   └── delete.php             → Eliminar factura
│
├── detalle_factura/
│   ├── store.php              → Agregar producto a factura
│   └── delete.php             → Quitar producto de factura
│
├── inventario.sql             → Script de BD
└── test_conexion.php          → Página de pruebas
```

---

##  Funcionalidades Principales

### 1. **Productos**
- Listar todos los productos
- Crear nuevo producto
- Editar información del producto
- Eliminar producto

### 2. **Categorías**
- Organizar productos en categorías
- Crear, editar y eliminar categorías

### 3. **Clientes**
- Gestionar datos de clientes
- Email único por cliente
- Información de contacto

### 4. **Facturas**
- Crear factura para un cliente
- Agregar múltiples productos a una factura
- El total se calcula automáticamente
- Ver detalle completo de cada factura
- Eliminar facturas

---

##  Flujo de Uso - Crear una Factura

### Paso 1: Acceder a Facturas
```
Dashboard → Facturas
```

### Paso 2: Crear Nueva Factura

Click en "Nueva Factura"
Seleccionar cliente
Click en "Crear Factura"


### Paso 3: Agregar Productos

En la página de detalle:
1. Selecciona un producto
2. Ingresa la cantidad
3. Click en "Agregar"


### Paso 4: Ver Total

El total se actualiza automáticamente
Puedes agregar o quitar productos según necesites




##  Seguridad

- **PDO Prepared Statements** - Previene inyección SQL
- **htmlspecialchars()** - Escapa caracteres especiales en la salida
- **Validaciones de datos** - Control de campos obligatorios
- **Manejo de errores** - Try-catch en todas las operaciones



##  Solución de Problemas

### "Base de datos no existe"

→ Importa el archivo inventario.sql
→ Verifica que MySQL está corriendo


### "Error de conexión"
```
→ Revisa que las credenciales en config/conexion.php sean correctas
→ Verifica que MySQL está activo en XAMPP Control Panel
```

### "Tabla no existe"
```
→ Importa nuevamente el archivo inventario.sql
→ Asegúrate que no hay errores de importación
```

### "El form no guarda datos"
```
→ Verifica los permisos de la BD
→ Revisa la consola del navegador (F12) por errores
→ Accede a test_conexion.php para verificar la conexión
```

---

##  Tecnologías Utilizadas

- **Backend:** PHP 8.2
- **Base de Datos:** MySQL
- **Frontend:** HTML5, CSS3
- **Patrón:** MVC (Model-View-Controller básico)
- **ORM:** PDO (PHP Data Objects)

---

##  Autor

Desarrollado como proyecto educativo para gestión de tienda.

---

##  Licencia

Libre para uso educativo y comercial.

---

##  Próximas Mejoras

- [ ] Sistema de login y autenticación
- [ ] Búsqueda de productos
- [ ] Filtros avanzados
- [ ] Exportar facturas a PDF
- [ ] Reportes de ventas
- [ ] Gestión de inventario
- [ ] Carrito de compras
- [ ] Sistema de pagos

---

**¡Listo para usar!** 
