import { createRouter, createWebHistory } from 'vue-router'
import axios from 'axios'

import authRoutes from './routes/auth'
import dashboardRoutes from './routes/dashboard'
import appsRoutes from './routes/apps'
import auditoriaRoutes from './routes/auditoria'

const routes = [
   {
    path: '/',
    //component: () => import('@/layouts/VerticleLayout.vue'),
    component: () => import('@/layouts/AuthLayouts/AuthenticatedLayout.vue'),
    meta: { auth: true },
    children: [
      {
        path: '',
        redirect: '/dashboard' 
      },
      ...dashboardRoutes,
      ...appsRoutes('social'),
      ...auditoriaRoutes,
    
    ]
  },
  {
    path: '/auth',
    component: () => import('@/layouts/AuthLayouts/AuthLayout.vue'),
    children: authRoutes
  },
  {
    path: '/:pathMatch(.*)*',
    redirect: '/auth/login'
  }
]

const router = createRouter({
  history: createWebHistory(import.meta.env.BASE_URL),
  routes
})

// Axios configuración global
axios.defaults.withCredentials = true
axios.defaults.baseURL = import.meta.env.VITE_API_URL || 'http://localhost:8000'

// Middleware global para rutas protegidas
router.beforeEach(async (to, from, next) => {
  const authRequired = to.meta.auth !== false

  if (!authRequired) return next()

  try {
    const response = await axios.get('/api/user') 
    const user = response.data

    // Validar si tiene empresa seleccionada
    if (!user.current_tenant_id && to.path !== '/auth/seleccionarEmpresa') {
      return next('/auth/seleccionarEmpresa')
    }

    next()
  } catch (error) {
    return next('/auth/login')
  }
})

export default router