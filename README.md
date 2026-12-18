# ZonaCompras — README Técnico

Plataforma web, API REST y aplicación móvil Android para **directorio comercial y comparador de precios en tiempo real** (Encarnación / Itapúa, Paraguay), operando en **Guaraníes (PYG, sin decimales)**.

---

## 1. Stack Tecnológico y Requisitos del Entorno

### Backend & Web
- **PHP:** `>= 8.1` (recomendado `8.3`) con extensiones `pdo_mysql` / `pdo_pgsql`, `mbstring`, `openssl`, `gd`, `fileinfo`, `xml`, `curl`, `zip`.
- **Framework:** Laravel `10.x` + Livewire `3.x` + Jetstream `4.x` + Sanctum `3.x`.
- **Base de datos:** MySQL `8.0+` o PostgreSQL `14+` (consultas y migraciones compatibles con ambos motores).
- **Frontend:** Tailwind CSS + Alpine.js + Vite `5.x` (`Node.js >= 18` y `npm >= 9`).
- **Servidor web recomendado:** Nginx + PHP-FPM (Linux / aaPanel / Contabo VPS).

### App Móvil Android (`zonacompras-app/`)
- **Contenedor:** Capacitor `7.x` (Android 16 / `compileSdkVersion = 36`, `targetSdkVersion = 36`, `minSdkVersion = 24`).
- **Compilación local:** JDK `17` + Android SDK (Platform 36 + Build-Tools 36.0.0).

---

## 2. Instalación desde Cero (Entorno Local o VPS)

```bash
# 1. Clonar el repositorio
git clone https://github.com/MarioFernadez/zc_version_Mario.git zonacompras
cd zonacompras

# 2. Instalar dependencias de PHP y Node
composer install --optimize-autoloader
npm install

# 3. Configurar archivo de entorno
cp .env.example .env
php artisan key:generate

# 4. Editar .env con los datos de tu base de datos y dominio (ver sección 3)

# 5. Ejecutar migraciones y datos base
php artisan migrate --force
php artisan db:seed --class=StoreMetaDataSeeder --force
php artisan db:seed --class=PlanSeeder --force

# 6. Enlazar almacenamiento público y publicar assets estáticos de Livewire
php artisan storage:link
php artisan livewire:publish --assets

# 7. Compilar estilos y scripts para producción
npm run build

# 8. Cachear configuración, rutas y vistas (en producción)
php artisan config:cache
php artisan route:cache
php artisan view:cache
```

### Permisos en VPS Linux (aaPanel / Nginx)
```bash
chown -R www:www storage bootstrap/cache public/storage
chmod -R 775 storage bootstrap/cache
```

---

## 3. Variables de Entorno Clave (`.env`)

```dotenv
APP_NAME="ZonaCompras"
APP_ENV=production
APP_KEY=base64:GENERADO_CON_KEY_GENERATE
APP_DEBUG=false
APP_URL=https://zc.soteweb.com

# Logging con rotación diaria (evita llenar disco en VPS)
LOG_CHANNEL=daily
LOG_LEVEL=error

# Base de datos (mysql o pgsql)
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=zonacompras_prod
DB_USERNAME=usuario_bd
DB_PASSWORD=contrasena_segura

# Caché, sesiones y colas
CACHE_DRIVER=file
FILESYSTEM_DISK=local
QUEUE_CONNECTION=sync
SESSION_DRIVER=database
SESSION_LIFETIME=43200
SESSION_SECURE_COOKIE=true

# Seguridad API Móvil / Sanctum / CORS
SANCTUM_STATEFUL_DOMAINS=zc.soteweb.com
SANCTUM_EXPIRATION=43200
SANCTUM_TOKEN_PREFIX=zc_
CORS_ALLOWED_ORIGINS=https://zc.soteweb.com,capacitor://localhost,ionic://localhost
```

> [!IMPORTANT]
> En producción (`zc.soteweb.com`), mantener siempre `APP_DEBUG=false`, `LOG_CHANNEL=daily` y `SESSION_SECURE_COOKIE=true`.

---

## 4. Estructura Principal de Carpetas

```text
├── app/
│   ├── Exceptions/Handler.php              # Respuestas JSON uniformes en /api/*
│   ├── Http/
│   │   ├── Controllers/
│   │   │   ├── AccountDeletionController.php   # Eliminación de cuenta (Google Play)
│   │   │   ├── AppDownloadController.php       # Página y descarga de APK
│   │   │   ├── LegalController.php             # /privacidad y /eliminar-cuenta
│   │   │   ├── SubscriptionProofController.php # Comprobantes privados (anti-IDOR)
│   │   │   ├── Admin/UploadController.php      # Subida segura con validación binaria
│   │   │   └── Api/
│   │   │       ├── StoreSyncController.php     # Sincronización POS vía X-API-TOKEN
│   │   │       └── V1/                         # AuthController, DeviceTokenController, BaseApiController
│   │   └── Middleware/                         # IsAdmin, TrustProxies
│   ├── Livewire/
│   │   ├── Home.php, PublicStoreList.php, PublicStoreView.php, ProductComparison.php, WishlistPage.php
│   │   ├── StoreManager/                       # StoreList, StoreEditor, SubscriptionSettings
│   │   └── Admin/                              # StoreManager, SubscriptionManager, CarouselManager, SettingsManager...
│   ├── Models/                                 # Store (scopeActive), Product, StoreContact (whatsapp_clean), Wishlist, DeviceToken...
│   └── Services/
│       ├── ProductSyncService.php              # Sincronización transaccional sin duplicados
│       └── WishlistService.php                 # Favoritos híbridos (BD autenticado / sesión invitado)
├── database/
│   ├── migrations/                             # Esquema + índices compuestos MySQL/PostgreSQL
│   └── seeders/                                # StoreMetaDataSeeder, PlanSeeder, PruebaDemoSeeder, MuestraTiendasSeeder
├── resources/views/
│   ├── errors/                                 # Vistas autónomas 403, 404, 500, 503
│   ├── legal/                                  # privacy.blade.php, account-deletion.blade.php
│   ├── livewire/                               # Vistas públicas, panel de tiendas y admin
│   └── components/                             # mobile-bottom-nav, app-install-banner, toast-notifications
├── routes/
│   ├── web.php                                 # Rutas públicas (español) y backoffice (inglés)
│   └── api.php                                 # Endpoints versionados bajo /api/v1/*
├── tests/Feature/DestructiveSecurityTest.php   # Suite automatizada de 12 pruebas de seguridad/QA
└── zonacompras-app/                            # Proyecto contenedor Capacitor Android (API 36)
```

---

## 5. Endpoints API v1 (`/api/v1`)

| Método | Ruta | Autenticación | Propósito |
| :--- | :--- | :--- | :--- |
| `GET` | `/api/v1/health` | Pública | Healthcheck para monitoreo externo (UptimeRobot). |
| `POST` | `/api/v1/auth/register` | Pública (`throttle:10,1`) | Registro de usuario y emisión de Bearer Token. |
| `POST` | `/api/v1/auth/login` | Pública (`throttle:10,1`) | Inicio de sesión móvil con Sanctum. |
| `POST` | `/api/v1/auth/forgot-password` | Pública (`throttle:10,1`) | Solicitud de recuperación de contraseña. |
| `POST` | `/api/v1/auth/reset-password` | Pública (`throttle:10,1`) | Restablecimiento de contraseña. |
| `GET` | `/api/v1/auth/me` | `Bearer Token` | Perfil del usuario autenticado. |
| `POST` | `/api/v1/auth/logout` | `Bearer Token` | Revoca el token del dispositivo actual. |
| `POST` | `/api/v1/auth/logout-all` | `Bearer Token` | Cierra sesión en todos los dispositivos. |
| `POST` / `DELETE` | `/api/v1/devices/fcm-token` | `Bearer Token` | Registro/baja de token Push (FCM). |
| `POST` | `/api/v1/sync/catalog` | Header `X-API-TOKEN` | Sincronización masiva de catálogo/stock desde POS. |

---

## 6. Comandos Principales de Operación y Despliegue

### Despliegue seguro en producción
```bash
php artisan down --retry=60
git pull origin main
composer install --no-dev --optimize-autoloader
npm ci && npm run build
php artisan migrate --force
php artisan optimize:clear
php artisan config:cache && php artisan route:cache && php artisan view:cache
php artisan up
```

### Pruebas automatizadas (QA y Seguridad)
```bash
# Ejecutar suite destructiva y de seguridad (SQLite en memoria, no altera tu BD)
php artisan test --filter=DestructiveSecurityTest
```

### Compilar App Android (Capacitor)
```bash
cd zonacompras-app
# 1. Verificar server.url en capacitor.config.ts (https://zc.soteweb.com para producción)
npx cap sync android
cd android
# APK de prueba:
./gradlew :app:assembleDebug --no-daemon
# AAB firmado para Google Play Console:
./gradlew :app:bundleRelease --no-daemon
```

### Datos de demostración (solo entorno de pruebas)
```bash
# Cargar 5 tiendas de muestra (Ropa, Instrumentos, Celulares, Hogar, Deportes)
php artisan db:seed --class=MuestraTiendasSeeder --force
```
