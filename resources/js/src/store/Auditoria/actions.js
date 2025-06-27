export default {

   async fetchCamionAntiguo({ commit }, { camion, fecha }) {
        try {
            const { data } = await axios.get('/api/auditoria/buscar-guia-smartest', {
            params: { camion, fecha }
            });
            commit('setGuiaSmartest', data); 
            return data; 
        } catch (error) {
            console.error('Error en fetchCamionAntiguo:', error);
            throw error;
        }
    },
    async crearBitacora({ commit }, payload) {
        try {
             const { data } = await axios.post('/api/auditoria/bitacoras', payload)
             commit('addBitacora', data)
              return data
        }
        catch (error) {
            throw error
        }

    }

  
}