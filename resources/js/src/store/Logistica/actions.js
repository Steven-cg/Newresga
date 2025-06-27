export default {
    async fetchRutas({ commit }) {
        const { data } = await axios.get('/api/logistica/rutas')
        commit('setRutas', data)
    }

}