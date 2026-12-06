import {defineConfig} from 'vite';
import {resolve} from 'path';
import {execSync} from 'child_process';

console.log('Generating Design Tokens...');
execSync('node config.js', {stdio: 'inherit'});

export default defineConfig({
  build: {
    // Basis-Ordner für alle generierten Dateien
    outDir: 'Resources/Public',
    emptyOutDir: false,

    // Watch-Modus nur mit "vite build --watch" (npm run watch). Ein festes
    // watch-Objekt würde auch "npm run build" in den Watch-Modus schicken,
    // der Build endet dann nie (z. B. in der CI).
    // Ausschluss verhindert Konflikte, da wir in Unterordner von Resources schreiben.
    watch: process.argv.includes('--watch') ? {
      exclude: ['Resources/Public/**']
    } : null,

    rollupOptions: {
      input: {
        'main': resolve(__dirname, 'Resources/Private/Assets/JavaScript/main.js'),
      },

      output: {
        entryFileNames: 'Assets/JavaScript/[name].js',

        assetFileNames: (assetInfo) => {
          const assetName = assetInfo.names ? assetInfo.names[0] : (assetInfo.name || '');

          if (assetName.endsWith('.css')) {
            // Standard Backend CSS
            return 'Assets/Css/[name][extname]';
          }

          // Fallback für Bilder/Fonts
          return 'Assets/[name][extname]';
        }
      },
    }
  }
});
