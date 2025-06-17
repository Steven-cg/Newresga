export default {
  async login({ dispatch }, credentials) {
    await axios.get('/sanctum/csrf-cookie'); // muy importante
    await axios.post('/login', credentials, { withCredentials: true });
    await dispatch('fetchUser');
  },

  async fetchUser({ commit }) {
    const { data } = await axios.get('/api/user', { withCredentials: true });
    commit('setUser', data);
    commit('setTenants', data.tenants);
    return data;
  },
  async fetchMenuPermissions({ commit }) {
    const { data } = await axios.get('/api/user/menu-permiso')
    commit('setMenu', data.menu)
    commit('setPermissions', data.permissions)
  },

  async setActiveTenant({ commit }, tenantId) {
  const response = await axios.post('/api/set-tenant', { tenant_id: tenantId })
    commit('setCurrentTenant', tenantId)
    const { data } = await axios.get('/api/user')
    commit('setUser', data)
  },

  async logout({ commit }) {
    await axios.post('/logout', {}, { withCredentials: true });
   
    commit('setUser', null);
    commit('setTenants', null);
     commit('RESET_STATE');
  },

  async register({ dispatch }, payload) {
    try {
      await axios.get('/sanctum/csrf-cookie'); // buena práctica aquí también
      await axios.post('/register', {
        name: payload.name,
        email: payload.email,
        password: payload.password,
        password_confirmation: payload.password_confirmation,
      }, { withCredentials: true });

      await dispatch('fetchUser');

    } catch (error) {
      throw error.response?.data || error;
    }
  }
};