import { defineConfig } from 'vite';
import react from '@vitejs/plugin-react';

// Laravel's `php artisan serve` listens on 127.0.0.1:8000.
// Vite forwards /api and /storage requests there, so React can simply call "/api/..."
// (no CORS problems, and no localhost-vs-127.0.0.1 issues on Windows).
const BACKEND = 'http://127.0.0.1:8000';

export default defineConfig({
  plugins: [react()],
  server: {
    port: 5173,
    proxy: {
      '/api': { target: BACKEND, changeOrigin: true },
      '/storage': { target: BACKEND, changeOrigin: true },
    },
  },
  preview: {
    proxy: {
      '/api': { target: BACKEND, changeOrigin: true },
      '/storage': { target: BACKEND, changeOrigin: true },
    },
  },
});
