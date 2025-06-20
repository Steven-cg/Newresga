<template>
  <div class="horizontal-layout">
    <div class="wrapper">
      <!-- Topbar con logo -->
      <Topbar
        :user="user"
        :selectedLang="selectedLang"
        :langsOptions="langsOptions"
        :cartCount="cartCount"
        :showLogo="true"
        :logo="logo"
        @changeLang="langChange"
        @cart="openCart"
        @notifications="openNotifications"
        @logout="logout"
        @profile="openProfile"
        @settings="openSettings"
        @privacy="openPrivacy"
      />

      <!-- Menú horizontal (nuevo componente optimizado) -->
      <MenuNavBarHorizontal
        :items="menu"
      />

      <!-- Contenido principal -->
      <div class="content-page">
        <router-view />
      </div>

      <LayoutFooter />
    </div>
    <FloatingConfig @menuTypeChange="onMenuTypeChange" />
  </div>
</template>

<script>
import Topbar from '@/components/core/navbars/Topbar.vue'
import MenuNavBarHorizontal from '@/components/core/navbars/MenuNavBar.vue'
import LayoutFooter from '@/layouts/Components/LayoutFooter.vue'
import FloatingConfig from '@/components/core/settings/FloatingConfig.vue'
import { mapState, mapActions, mapGetters } from 'vuex'
import logo from '@/assets/images/logoZ2.png'
import axios from 'axios'

export default {
  name: 'HorizontalLayout',
  components: {
    Topbar,
    MenuNavBarHorizontal,
    LayoutFooter,
    FloatingConfig
  },
  computed: {
    ...mapGetters({
      cartCount: 'Ecommerce/cartCountState',
      selectedLang: 'Setting/langState',
      langsOptions: 'Setting/langOptionState'
    }),
     logo() {
      return logo;
    },
    ...mapState('auth', ['menu', 'user'])
  },
  methods: {
    ...mapActions({
      langChangeState: 'Setting/setLangAction',
      rtlAdd: 'Setting/setRtlAction',
      rtlRemove: 'Setting/removeRtlAction'
    }),
    langChange(lang) {
      this.langChangeState(lang)
      this.$i18n.locale = lang.value
      if (lang.value === 'ar') {
        this.rtlAdd(lang)
      } else {
        this.rtlRemove(lang)
      }
    },
    logout() {
      axios.post('/logout')
        .then(() => {
          localStorage.clear()
          this.$router.push({ name: 'auth.sign-in1' })
        })
        .catch(error => {
          console.error('Error al cerrar sesión:', error)
        })
    },
    onMenuTypeChange(type) {
      this.$emit('menuTypeChange', type)
    },
    openPrivacy() {},
    openCart() {},
    openNotifications() {},
    openProfile() {},
    openSettings() {},
  }
}
</script>

<style scoped>
.horizontal-layout {
  display: flex;
  flex-direction: column;
  min-height: 100vh;
  background: var(--iq-body-bg, #f6f7fa);
}
.wrapper {
  flex: 1;
  display: flex;
  flex-direction: column;
}
.content-page {
  flex: 1;
  padding: 32px 40px 24px 40px;
  background: linear-gradient(180deg, #f4f3f8 0%, #e9e8f1 100%);
  min-height: calc(100vh - 140px);
}
</style>