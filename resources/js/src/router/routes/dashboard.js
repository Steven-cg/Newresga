
export default [
  {
    path: 'dashboard',
    name: 'dashboard.home',
    
    component: () => import('@/views/Dashboards/Dashboard1.vue'),
    meta: {
      requiresAuth: true,
      title: 'Dashboard',
      breadcrumb: [{ label: 'Inicio', to: '/' }]
    }
  }
]