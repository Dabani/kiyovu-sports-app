import { defineConfig } from 'vite';
import react from '@vitejs/plugin-react';
import { VitePWA } from 'vite-plugin-pwa';

// https://vitejs.dev/config/
export default defineConfig({
  plugins: [
    react(),
    VitePWA({
      registerType: 'autoUpdate',
      includeAssets: ['favicon.ico', 'favicon.png', 'crest-192.png', 'crest-512.png'],
      manifest: {
        name: 'Kiyovu Sports',
        short_name: 'Kiyovu Sports',
        description: 'Kiyovu Sports Operations Application',
        theme_color: '#006400',
        background_color: '#ffffff',
        display: 'standalone',
        start_url: '/',
        icons: [
          { src: '/crest-192.png', sizes: '192x192', type: 'image/png' },
          { src: '/crest-512.png', sizes: '512x512', type: 'image/png' },
          { src: '/crest-512.png', sizes: '512x512', type: 'image/png', purpose: 'maskable' },
        ],
      },
      workbox: {
        globPatterns: ['**/*.{js,css,html,ico,png,svg,woff2}'],
      },
    }),
  ],
  server: {
    port: 5173,
    proxy: {
      '/api': {
        target: 'http://backend.kiyovu-sports-app.test',
        changeOrigin: true,
      },
    },
  },
});
