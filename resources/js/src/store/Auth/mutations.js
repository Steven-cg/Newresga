export default {
  setUser(state, user) {
  state.user = user;
    if (user.current_tenant_id) {
      state.activeTenant = user.current_tenant_id
    }
  },

  setTenants(state, tenants) {
    state.tenants = tenants;
  },

  setPermissions(state, permissions) {
    state.permissions = permissions;
  },

  setMenu(state, menu) {
    console.log('setMenu mutation llamada', menu);
    state.menu = menu;
  },
  setCurrentTenant(state, tenantId) {
    state.activeTenant = tenantId
  },
   RESET_STATE(state) {
    Object.assign(state, getDefaultState())
  }
}