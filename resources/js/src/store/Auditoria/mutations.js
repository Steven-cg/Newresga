export default {
  setGuiaSmartest(state, data) {
    state.guiaSmartest = data;
  },
  addBitacora(state, bitacora) {
    if (!state.bitacoras) state.bitacoras = []
    state.bitacoras.unshift(bitacora)
  }

}