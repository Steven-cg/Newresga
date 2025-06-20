import './bootstrap';

import { createApp } from 'vue'
import App from './src/App.vue' 
import router from './src/router'
import store from './src/store'
import { createI18n } from 'vue-i18n'
import en from './src/locales/en.json'
import es from './src/locales/es.json'
import 'bootstrap';
import 'bootstrap/dist/css/bootstrap.min.css'
import 'bootstrap-vue-3/dist/bootstrap-vue-3.css'
import './src/assets/scss/style.scss'
import '@fortawesome/fontawesome-free/css/all.css'
import 'animate.css/animate.min.css'
import Toast, { POSITION } from 'vue-toastification'
import 'vue-toastification/dist/index.css'
import navToggleDirective from './src/directives/nav-toggle';
import VueDatePicker from '@vuepic/vue-datepicker';
import '@vuepic/vue-datepicker/dist/main.css'
import BootstrapVue3 from 'bootstrap-vue-3'
import Multiselect from '@vueform/multiselect'
import '@vueform/multiselect/themes/default.css'


const i18n = createI18n({
    legacy: false, 
    locale: 'es',
    messages: {
      en, 
      es,
    },
  });

const app = createApp(App)
app.use(BootstrapVue3)
app.use(store)
app.directive('nav-toggle', navToggleDirective)
app.use(router)
app.use(i18n)
app.component('VueDatePicker', VueDatePicker)
app.component('Multiselect', Multiselect)


app.use(Toast, {
  position: POSITION.TOP_RIGHT,
  timeout: 5000,
})
app.mount('#app')