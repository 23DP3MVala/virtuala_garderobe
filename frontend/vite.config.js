import { fileURLToPath, URL } from 'node:url'

import { defineConfig } from 'vite'
import vue from '@vitejs/plugin-vue'
import vueDevTools from 'vite-plugin-vue-devtools'
import { VitePWA } from 'vite-plugin-pwa'

// https://vite.dev/config/
export default defineConfig({
  plugins: [
    vue(),
    VitePWA({
      registerType: 'autoUpdate',
      manifest: {
        name: 'Virtuālā Garderobe',
        short_name: 'Garderobe',
        description: 'Organizē savu apģērbu un plāno savus tērpus.',
        theme_color: '#a8c0cc',
        background_color: '#a8c0cc',
        display: 'standalone',
        start_url: '/',
        scope: '/',
        icons: [
          {
            src: 'src/assets/icon192x192.jpg',
            sizes: '192x192',
            type: 'image/png'
          },
          {
            src: 'src/assets/icon512x512.jpg',
            sizes: '512x512',
            type: 'image/png'
          }
        ]
      },
      workbox: {
        navigateFallback: 'index.html',
        globPatterns: ['**/*.{js,css,html,png,jpg,svg,webp}'],
      },
    }),
    vueDevTools(),
  ],
  resolve: {
    alias: {
      '@': fileURLToPath(new URL('./src', import.meta.url))
    },
  },
})
