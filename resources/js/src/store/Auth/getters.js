export default {
  isAuthenticated: (state) => !!state.user,
  getUser: (state) => state.user,
  getTenant: (state) => state.tenant,
  menu: (state) => state.menu,
  permissions: (state) => state.permissions,
}