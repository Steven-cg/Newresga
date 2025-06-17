export default [
  {
    path: 'login',
    name: 'auth.sign-in1',
    meta: { auth: false },
    component: () => import('@/views/AuthPages/Login.vue')
  },
  {
    path: 'register',
    name: 'auth.sign-up1',
    meta: { auth: false },
    component: () => import('@/views/AuthPages/Register.vue')
  },
  {
    path: 'recoveryPassword',
    name: 'auth.recovery-password',
    meta: { auth: false },
    component: () => import('@/views/AuthPages/RecoveryPassword.vue')
  },
  {
    path: 'resetPassword/:token',
    name: 'auth.reset-password',
    meta: { auth: false },
    component: () => import('@/views/AuthPages/ResetPassword.vue'),
    props: route => ({
      token: route.params.token,
      email: route.query.email
    })
  },
  {
    path: 'seleccionarEmpresa',
    name: 'auth.seleccionar-empresa',
    meta: { auth: true },
    component: () => import('@/views/AuthPages/SelectTenant.vue')
  }
  
]