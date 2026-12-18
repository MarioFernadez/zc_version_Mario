# ZonaCompras — Manual Rápido de Operación

Guía práctica y sin tecnicismos para operar **ZonaCompras** (Web y App Android) dividida por rol de usuario.

---

## 1. Rol: Comprador (Usuario Final)

### Buscar y comparar precios
1. Abrí la web o la app de **ZonaCompras**.
2. Usá la **barra de búsqueda** superior (por ejemplo: *iPhone*, *Guitarra*, *Remera*) o tocá una **categoría** rápida en la portada.
3. Si el mismo producto lo venden varias tiendas, verás cuántas opciones hay y el precio más bajo en **Guaraníes (Gs.)**.
4. Tocá cualquier producto para ver fotos, descripción y la **lista de tiendas ordenadas del precio más bajo al más alto**.
5. Tocá **WhatsApp** para escribir directo al comercio con el mensaje del producto ya armado.

### Guardar favoritos
- Tocá el ícono de **corazón** en cualquier producto para guardarlo en **Mis Favoritos** (`/favoritos` o pestaña inferior **Favoritos** en la app).
- Si iniciás sesión, tus favoritos quedan sincronizados entre tu celular y tu computadora.

### Instalar la App en Android
- Entrá a **Descargar App** (`/descargar-app`) o tocá el botón **Instalar App** en el banner superior, descargá `ZonaCompras.apk` y confirmá la instalación.

### Eliminar tu cuenta y datos personales
1. Iniciá sesión y entrá a tu **Perfil** (`/user/profile`).
2. Bajá hasta **Eliminar cuenta**, ingresá tu contraseña actual y confirmá.
3. Tu cuenta, sesión y datos asociados se eliminarán de forma definitiva.

---

## 2. Rol: Dueño de Tienda (Comercio)

### Inicio de sesión y creación de tienda
1. Ingresá en `/login` con tu correo y contraseña (o registrate en **Registrar mi tienda**).
2. Entrá a **Mi Panel** (`/store-management`) y hacé clic en **Nueva Tienda** (o elegí tu tienda existente).
3. Completá las pestañas del menú lateral:
   - **Información General:** nombre, categoría, descripción, logo y portada.
   - **Ubicación y Horarios:** zona, dirección y horario de atención.
   - **Contacto y Redes:** número de WhatsApp (con código de país, ej. `+595981...`), correo y redes.
   - **Pagos y Envíos:** métodos de pago aceptados y zonas de entrega.
4. Presioná **Guardar** para aplicar los cambios de configuración.

### Cargar, editar o borrar productos
1. Dentro de tu tienda, andá a **Catálogo de Productos**.
2. Tocá **+ Nuevo Producto**, cargá:
   - **Nombre** del producto.
   - **Precio (Gs.):** se formatea automáticamente con puntos de miles (`100.000`).
   - **Stock:** cantidad disponible (`0` muestra el producto como **Agotado**).
   - **Categoría:** buscá una existente o escribí una nueva.
   - **Imágenes:** seleccioná fotos desde tu PC o celular (JPG, PNG o WEBP, máx. 4 MB).
3. Al presionar **Guardar Producto**, el cambio se guarda y publica **al instante** (no hace falta tocar otro botón de guardar).

### Carga masiva por Excel / CSV o conexión con POS
- **Por CSV:** descargá la **Plantilla**, completá las columnas (`Nombre;Precio;Categoría;Stock;Descripción`) y subila con **Importar CSV**.
- **Por sistema de caja (POS):** en la pestaña **Sincronización POS**, activá el modo API y entregá tu token a tu proveedor de sistema POS para que actualice precios y stock automáticamente.

### Renovar o cambiar de plan (Suscripción)
1. En el panel de tu tienda, entrá a **Suscripción**.
2. Elegí el plan deseado, realizá el pago según los datos bancarios mostrados y subí la foto de tu **comprobante**.
3. Cuando el administrador apruebe el comprobante, tu plan y fecha de vencimiento se actualizarán automáticamente.

---

## 3. Rol: Administrador del Sistema

Al iniciar sesión con una cuenta `admin`, accedés al menú de administración (`/admin/...`):

| Sección | Ruta | Qué podés gestionar |
| :--- | :--- | :--- |
| **Tiendas** | `/admin/stores` | Aprobar tiendas nuevas, marcar como **Destacada** o **Suspender** un comercio (al suspenderlo desaparece al instante de todo el sitio). |
| **Suscripciones** | `/admin/subscriptions` | Revisar comprobantes de pago privados y **Aprobar** o **Rechazar** solicitudes (al aprobar suma 30 días de vigencia automáticamente). |
| **Planes y Pagos** | `/admin/plans` y `/admin/billing` | Crear/editar planes, precios en Gs., límites de productos y cuentas bancarias/métodos de cobro. |
| **Carrusel y Banners** | `/admin/carousel` y `/admin/sidebar-banners` | Cambiar imágenes, orden y enlaces del carrusel principal y banners publicitarios (se refleja al instante en web y app). |
| **Catálogo Maestro** | `/admin/catalog` | Unificar nombres oficiales de productos para que varias tiendas compitan en el mismo comparador de precios. |
| **Categorías y Zonas** | `/admin/categories` y `/admin/zones` | Administrar rubros comerciales y barrios/ciudades de Itapúa. |
| **Cotizaciones** | `/admin/exchange-rates` | Actualizar tasas de cambio (USD, ARS, BRL respecto a PYG) para mostrar precios referenciales en el perfil de tiendas. |
| **Configuración y Páginas** | `/admin/settings` y `/admin/pages` | Editar textos de portada, WhatsApp oficial de soporte y páginas informativas (Términos, Preguntas Frecuentes). |
| **Usuarios** | `/admin/users` | Consultar usuarios registrados y gestionar roles (`customer`, `store_owner`, `admin`). |

---

## 4. Solución a Problemas Comunes

| Situación | Causa más frecuente | Cómo solucionarlo |
| :--- | :--- | :--- |
| **Una tienda nueva no aparece en la portada** | Todavía está en estado *Pendiente* o fue marcada como *Suspendida*. | El Administrador debe entrar a `/admin/stores` y cambiar su estado a **Aprobada** (y verificar que no esté suspendida). |
| **Un producto muestra "Agotado" o "Sin stock"** | El campo **Stock** está en `0`. | El dueño de la tienda debe editar el producto en su catálogo y colocar una cantidad mayor a `0`. |
| **No deja subir una foto de producto o banner** | La imagen pesa más de 3–4 MB o no es JPG/PNG/WEBP real. | Comprimí la imagen o guardala en formato JPG/PNG estándar e intentá nuevamente. |
| **No aparece el botón de WhatsApp en un producto** | La tienda no cargó su número de WhatsApp. | Ir a *Mi Tienda → Contacto y Redes*, guardar el número con prefijo `+595` y presionar **Guardar**. |
| **Un cambio del carrusel o banner no se ve en la App** | La app tenía la pantalla en caché. | Deslizá hacia abajo desde la parte superior de la pantalla (**Pull-to-Refresh**) para recargar al instante. |
| **Aparece pantalla "Error 403 — Acceso no autorizado"** | Estás intentando abrir una sección de administrador o de otra tienda con una cuenta sin permiso. | Verificá que hayas iniciado sesión con la cuenta correcta (`/login`). |
| **Aparece "Error 503 — Estamos actualizando"** | Se está realizando una actualización breve del servidor. | Esperá 30–60 segundos y tocá **Actualizar**. |
