import Auth from './Auth/index'
import { createStore } from 'vuex'
import Setting from './Setting/index'
import Ecommerce from './Ecommerce/index'
import Auditoria from './Auditoria/index'
import createPersistedState from "vuex-persistedstate";
import Logistica from './Logistica/index'
import Maestros from './Maestros/index'
const debug = process.env.NODE_ENV !== 'production'

const store = createStore({
  modules: {
    auth: Auth,
    auditoria: Auditoria, 
    Ecommerce,
    Logistica,
    Setting,
    Maestros
  },
  state: {},
  mutations: {},
  actions: {},
  getters: {},
  strict: debug,
  plugins: [createPersistedState({ paths: ['auth'] })]
})

export default store