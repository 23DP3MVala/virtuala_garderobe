import { createRouter, createWebHistory } from 'vue-router'

import HomeView from '../views/HomeView.vue'
import WardrobeView from '../views/WardrobeView.vue'
import AdminView from '../views/AdminView.vue'

const routes = [
  {
    path: '/',
    name: 'home',
    component: HomeView
  },
  {
    path: '/wardrobe',
    name: 'wardrobe',
    component: WardrobeView
  },
  {
    path: '/admin',
    name: 'admin',
    component: AdminView
}
]

const router = createRouter({
  history: createWebHistory(),
  routes
})

router.beforeEach((to, from, next) => {
  const token = localStorage.getItem('token')

  if (to.name === 'wardrobe' && !token) {
    next('/')
  } else {
    next()
  }
})

export default router