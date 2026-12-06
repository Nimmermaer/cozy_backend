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

    // Verhindert Konflikte im Watch-Modus, da wir in Unterordner von Resources schreiben
    watch: {
      exclude: ['Resources/Public/**']
    },

    rollupOptions: {
      input: {
        'main': resolve(__dirname, 'Resources/Private/Assets/JavaScript/main.js'),
        'custom': resolve(__dirname, 'Resources/Private/Assets/JavaScript/custom.js')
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

      onwarn(warning, warn) {
        // Ignoriere Eval-Warnungen von htmx
        if (warning.code === 'EVAL' && warning.id?.includes('htmx.org')) {
          return;
        }
        warn(warning);
      },
    }
  }
});
