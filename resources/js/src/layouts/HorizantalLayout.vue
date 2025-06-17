<template>
  <div class="horizontal-layout">
    <Topbar :user="user" @logout="logout" />
    <div class="main-content">
      <BreadCrumb />
      <router-view />
    </div>
    <LayoutFooter />
    <FloatingConfig @menuTypeChange="onMenuTypeChange" />
  </div>
</template>

<script>
import Topbar from '@/components/core/navbars/Topbar.vue'
import LayoutFooter from '@/layouts/Components/LayoutFooter.vue'
import FloatingConfig from '@/components/core/settings/FloatingConfig.vue'
import BreadCrumb from '@/components/core/breadcrumbs/BreadCrumb.vue'
import { mapState } from 'vuex'

export default {
  name: 'HorizontalLayout',
  components: {
    Topbar,
    LayoutFooter,
    FloatingConfig,
    BreadCrumb
  },
  computed: {
    ...mapState('auth', ['user'])
  },
  methods: {
    logout() {
      this.$axios.post('/logout')
        .then(() => {
          localStorage.clear()
          this.$router.push({ name: 'login' })
        })
        .catch(error => {
          console.error('Error al cerrar sesión:', error)
        })
    },
    onMenuTypeChange(type) {
      if (['horizontal', 'vertical'].includes(type)) {
        this.$emit('menuTypeChange', type)
      }
    }
  }
}
</script>

<style scoped>
.horizontal-layout {
  display: flex;
  flex-direction: column;
  min-height: 100vh;
  background: linear-gradient(180deg, #f5f5fa 0%, #eaeaf1 100%);
}
.main-content {
  flex: 1;
  padding: 32px 40px;
  display: flex;
  flex-direction: column;
  align-items: stretch;
}
</style>
