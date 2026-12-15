import type { CapacitorConfig } from '@capacitor/cli';

const config: CapacitorConfig = {
  appId: 'com.soteweb.zonacompras',
  appName: 'ZonaCompras',
  webDir: 'www',

  server: {
    // Entorno de pruebas actual (cambiar a 'https://zc.soteweb.com' al pasar a producción/Play Store)
    url: 'https://prueba.soteweb.com',
    // Muestra www/index.html en lugar del error genérico de Chrome si no hay internet
    errorPath: 'index.html',
    cleartext: false,
    androidScheme: 'https',
    // Solo navega dentro del WebView en dominios propios; enlaces externos (WhatsApp, Maps, bancos) salen al navegador/app nativa
    allowNavigation: [
      'prueba.soteweb.com',
      'zc.soteweb.com',
      '*.soteweb.com',
    ],
  },

  android: {
    allowMixedContent: false,
    captureInput: true,
    webContentsDebuggingEnabled: false,
    backgroundColor: '#FFFFFF',
  },

  plugins: {
    SplashScreen: {
      launchShowDuration: 1800,
      launchAutoHide: true,
      launchFadeOutDuration: 300,
      backgroundColor: '#111827',
      androidSplashResourceName: 'splash',
      androidScaleType: 'CENTER_CROP',
      showSpinner: false,
      splashFullScreen: true,
      splashImmersive: false,
    },
    StatusBar: {
      // Compatible con Edge-to-Edge en Android 16 (API 36) junto a env(safe-area-inset-top)
      overlaysWebView: false,
      style: 'DARK',
      backgroundColor: '#111827',
    },
  },
};

export default config;
