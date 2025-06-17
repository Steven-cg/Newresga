export default [
  {
    path: 'auditoria',
    name: 'auditoria',
    meta: { breadcrumb: 'sidebar.auditoria', icon: 'ri-search-eye-line' },
    children: [
      {
        path: 'bitacoras',
        name: 'auditoria.bitacoras',
        meta: { breadcrumb: 'auditoria.bitacoras', icon: 'ri-book-line' },
        component: () => import('@/views/Auditoria/Transacciones/Bitacoras.vue')
      },
       {
        path: 'vehiculo',
        name: 'auditoria.vehiculo',
        meta: { breadcrumb: 'auditoria.vehiculo', icon: 'ri-roadster-line' },
        component: () => import('@/views/Auditoria/Mantenimiento/Vehiculos.vue')
      }
    ]
  }
]