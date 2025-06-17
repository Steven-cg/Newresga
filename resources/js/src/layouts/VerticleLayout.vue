<template>
  <div class="vertical-layout">
    <div class="sidebar-area"
      :class="{ collapsed: !isSidebarExpanded }"
      @mouseenter="onSidebarHover"
      @mouseleave="onSidebarLeave"
    >
      <Sidebar
        v-if="isSidebarExpanded"
        :menu="menu"
        :isPinned="isSidebarPinned"
        @togglePin="toggleSidebarPin"
      />
      <SmallSidebar v-else :menu="menu" />
    </div>
    <!-- Aplica el padding-left dinámico aquí -->
    <div
      class="content-area"
      
    >
    <div class="topbar-area">
      <Topbar
        :user="user"
        :selectedLang="selectedLang"
        :langsOptions="langsOptions"
        :cartCount="cartCount"
        @changeLang="langChange"
        @cart="openCart"
        @notifications="openNotifications"
        @logout="logout"
        @profile="openProfile"
        @settings="openSettings"
        @privacy="openPrivacy"
      />

    </div>
      
      <div class="main-content">
        
        <router-view/>
      </div>
      <LayoutFooter />
    </div>
    <FloatingConfig @menuTypeChange="onMenuTypeChange" />
  </div>
</template>



<script>
import Sidebar from '@/components/core/sidebars/Sidebar.vue'
import SmallSidebar from '@/components/core/sidebars/SmallSidebar.vue'
import LayoutFooter from '@/layouts/Components/LayoutFooter.vue'
import FloatingConfig from '@/components/core/settings/FloatingConfig.vue'
import BreadCrumb from '@/components/core/breadcrumbs/BreadCrumb.vue';
import RightSideDashboard from '@/layouts/Components/RightSideDashboard.vue'
import Topbar from '@/components/core/navbars/Topbar.vue'
import { mapState, mapActions ,mapGetters} from 'vuex'
import axios from 'axios'
export default {
  name: 'VerticleLayout',
  components: { 
    Sidebar, 
    SmallSidebar, 
    Topbar , 
    RightSideDashboard,
    LayoutFooter,
    FloatingConfig,
    BreadCrumb
   },
  data() {
    return {
      isSidebarPinned: false,
      isSidebarHovered: false
    }
  },
  computed: {
    ...mapGetters({
      cartCount: 'Ecommerce/cartCountState',
      cartItems: 'Ecommerce/cartState',
      selectedLang: 'Setting/langState',
      langsOptions: 'Setting/langOptionState',
      darkMode: 'Setting/darkModeState',
      rtlMode: 'Setting/rtlModeState',
      colors: 'Setting/colorState'
    }),
    ...mapState('auth', ['menu', 'user']),
    ...mapState('Setting', {
        selectedLang: state => state.lang,
        langsOptions: state => state.langOption
      }),
    ...mapState('Ecommerce', ['cartCount']),
    isSidebarExpanded() {
      return this.isSidebarPinned || this.isSidebarHovered
    },
    // Nuevo: Computed para el ancho dinámico del sidebar
    sidebarCurrentWidth() {
      // Ajusta estos valores según el ancho real de tus sidebars
      return this.isSidebarExpanded ? '240px' : '60px';
    }
  },
  methods: {
     ...mapActions({
      langChangeState: 'Setting/setLangAction',
      rtlAdd: 'Setting/setRtlAction',
      rtlRemove: 'Setting/removeRtlAction',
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
   onMenuTypeChange(type) {
      this.$emit('menuTypeChange', type)
    },
    onSidebarHover() { this.isSidebarHovered = true },
    onSidebarLeave() { this.isSidebarHovered = false },
    toggleSidebarPin() { this.isSidebarPinned = !this.isSidebarPinned },
    openPrivacy() { alert('Privacidad (modal futura)'); },
    openCart() { },
    openNotifications() { },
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
    openProfile() { },
    openSettings() { },
    doSearch(query) { }
  }
}
</script>

<style scoped>
.vertical-layout {
  display: flex;
  min-height: 100vh;
  background: var(--iq-body-bg, #f6f7fa);
}
.sidebar-area {
  width: 240px;
  background: #fff;
  border-right: 1px solid #ececec;
  transition: width 0.3s cubic-bezier(.4,0,.2,1);
  z-index: 100;
}
.sidebar-area.collapsed {
  width: 60px;
}
.content-area {
  flex: 1 1 0%;
  display: flex;
  flex-direction: column;
  min-width: 0;
  min-height: 100vh;
  background: linear-gradient(180deg, #aeacbb 0%, #9c96b1 100%);
}
.topbar-area {
  width: 100%;
  padding: 24px 40px 0 40px;
  box-sizing: border-box;
  box-shadow: 0 2px 8px rgba(80,60,180,0.03);
}
.main-content {
  flex: 1 1 0%;
  padding: 32px 40px 40px 40px;
  display: flex;
  flex-direction: column;
  align-items: stretch;
}
</style>