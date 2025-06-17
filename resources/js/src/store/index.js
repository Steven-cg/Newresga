import Auth from './Auth/index'
import { createStore } from 'vuex'
import Setting from './Setting/index'
import Ecommerce from './Ecommerce/index'
import createPersistedState from "vuex-persistedstate";

const debug = process.env.NODE_ENV !== 'production'

const store = createStore({
  modules: {
    auth: Auth,
    Ecommerce,
    Setting,
  },
  state: {},
  mutations: {},
  actions: {},
  getters: {},
  strict: debug,
  plugins: [createPersistedState({ paths: ['auth'] })]
})

export default store