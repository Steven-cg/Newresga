export default {
  async fetchChoferes({ commit }) {
    const { data } = await axios.get('/api/maestros/choferes')
    commit('setChoferes', data)
    return data
  },
  async fetchPlantas({ commit }) {
    const { data } = await axios.get('/api/maestros/plantas')
    commit('setPlantas', data)
    return data
  }
}