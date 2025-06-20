<template>
  <b-navbar class="topbar shadow-sm sticky-top bg-white py-0 px-2 px-md-4" style="height: 64px;">

      <div v-if="showLogo" class="d-flex align-items-center me-3">
      <img :src="logo" alt="Logo" class="topbar-logo d-none d-lg-block" height="38" />
    </div>
    <div class="flex-grow-1 d-flex align-items-center position-relative">
      <b-form-input
        v-model="search"
        class="bookmark-search"
        :placeholder="'Type here to search...'"
        @focus="showBookmarkDropdown = true"
        @input="onSearchInput"
        @keydown.esc="showBookmarkDropdown = false"
        @blur="onSearchBlur"
      />
      <button class="search-btn" @click="doSearch"><i class="bi bi-search"></i></button>

      <!-- Dropdown de resultados (rutas favoritas) -->
      <transition name="fade">
        <ul v-if="showBookmarkDropdown && filteredBookmarks.length" class="bookmark-dropdown shadow-sm">
          <li v-for="route in filteredBookmarks" :key="route.link.name" @mousedown.prevent="goTo(route)">
            <i :class="route.icon"></i>
            <span>{{ route.title || route.name }}</span>
          </li>
          <li v-if="!filteredBookmarks.length" class="text-muted px-3 py-2">No results</li>
        </ul>
      </transition>
    </div>

    <!-- ICONOS y USUARIO -->
    <div class="d-flex align-items-center ms-auto gap-2 gap-md-3">

      <!-- Idioma -->
      <b-dropdown variant="link" no-caret class="lang-dropdown" menu-class="lang-menu">
        <template #button-content>
          <img :src="selectedLang?.image" alt="" class="lang-flag" />
          <span class="d-none d-sm-inline ms-1">{{ selectedLang?.title }}</span>
        </template>
        <b-dropdown-item
          v-for="lang in langsOptions"
          :key="lang.value"
          @click="changeLang(lang)"
        >
          <img :src="lang.image" class="lang-flag me-2" />
          {{ lang.title }}
        </b-dropdown-item>
      </b-dropdown>

      <!-- Carrito -->
      <b-button variant="link" class="p-0 position-relative cart-btn" @click="$emit('cart')">
        <i class="bi bi-cart3 fs-5"></i>
        <span v-if="cartCount > 0" class="badge bg-primary position-absolute top-0 start-100 translate-middle">
          {{ cartCount }}
        </span>
      </b-button>

      <!-- Notificaciones -->
      <b-dropdown variant="link" no-caret class="notif-dropdown" menu-class="notif-menu">
        <template #button-content>
          <span class="position-relative">
            <i class="bi bi-bell fs-5"></i>
            <span class="notif-dot"></span>
          </span>
        </template>
        <b-dropdown-item v-for="notif in notifications" :key="notif.id">
          <i class="bi bi-dot me-2 text-danger"></i> {{ notif.text }}
        </b-dropdown-item>
      </b-dropdown>

      <!-- Usuario -->
      <b-dropdown variant="link" no-caret class="user-dropdown" menu-class="user-menu-dropdown" right>
        <template #button-content>
          <img :src="user?.avatar" class="user-avatar" />
          <div class="d-none d-md-flex flex-column align-items-start ms-2">
            <span class="user-name fw-semibold">{{ user?.name }}</span>
            <span class="user-status small">{{ user?.role }}</span>
          </div>
        </template>
        <div class="user-dropdown-header px-3 py-3 text-white">
          <div class="fw-bold">{{ user?.name }}</div>
          <div class="small">{{ user?.role }}</div>
          <div class="small text-success mt-1">Available</div>
        </div>
        <b-dropdown-divider />
        <b-dropdown-item @click="$emit('profile')"><i class="bi bi-person-circle me-2"></i> Profile</b-dropdown-item>
        <b-dropdown-item @click="$emit('settings')"><i class="bi bi-gear me-2"></i> Settings</b-dropdown-item>
        <b-dropdown-item @click="$emit('privacy')"><i class="bi bi-shield-lock me-2"></i> Privacy Settings</b-dropdown-item>
        <b-dropdown-divider />
        <b-dropdown-item @click="$emit('logout')" class="text-danger">
          <i class="bi bi-box-arrow-right me-2"></i> Logout
        </b-dropdown-item>
      </b-dropdown>
    </div>
  </b-navbar>
</template>

<script>
import { mapGetters } from 'vuex'
export default {
  name: "Topbar",
  props: {
    user: { type: Object, default: () => ({ name: 'Usuario', avatar: '/avatar.jpg', role: 'Rol' }) },
    selectedLang: { type: Object, default: () => ({ title: 'Español', image: '', value: 'es' }) },
    langsOptions: { type: Array, default: () => [] },
    cartCount: { type: Number, default: 0 },
    showLogo: { type: Boolean, default: false }, 
    logo: { type: String, default: '../../../assets/images/logoZ2.png' }  
  },
  data() {
    return {
      search: '',
      showBookmarkDropdown: false,
      notifications: [
        { id: 1, text: "Nueva notificación" }
        // Puedes mapear esto a tu store/notificaciones reales
      ]
    }
  },
  computed: {
    ...mapGetters({ bookmarks: 'Setting/bookmarkState' }),
    filteredBookmarks() {
      if (!this.search) return this.bookmarks || []
      return (this.bookmarks || []).filter(route =>
        route.title?.toLowerCase().includes(this.search.toLowerCase()) ||
        route.name?.toLowerCase().includes(this.search.toLowerCase())
      )
    }
  },
  methods: {
    changeLang(lang) {
      this.$emit('changeLang', lang)
    },
    doSearch() {
      if (this.filteredBookmarks.length) {
        this.goTo(this.filteredBookmarks[0])
      }
    },
    goTo(route) {
      // Redirige a la ruta seleccionada
      this.showBookmarkDropdown = false
      this.$router.push(route.link)
    },
    onSearchInput() {
      this.showBookmarkDropdown = !!this.search
    },
    onSearchBlur() {
      // Retardo para permitir click en item antes de ocultar
      setTimeout(() => { this.showBookmarkDropdown = false }, 150)
    }
  }
}
</script>

<style scoped>
.topbar { min-height: 64px; 
  box-shadow: 0 2px 8px var(--iq-shadow-color, #e6eaf236); 
  background: var(--iq-topbar-bg, #fff);}
.topbar-logo { height: 38px; margin-right: 10px; }
.bookmark-search {
  max-width: 430px; 
  background: var(--iq-topbar-search-bg, #f6f8fb);
  border-radius: 12px; border: none;
  font-size: 16px; padding: 12px 44px 12px 18px;
  color: var(--iq-topbar-search-color, #252549);
  width: 100%;
}
.search-btn {
  position: absolute; right: 10px; top: 50%; transform: translateY(-50%);

  background: transparent; border: none; font-size: 20px; color: #b0bacf;
}
.bookmark-dropdown {
  position: absolute; left: 0; top: 42px; 
  width: 100%; 
  background: var(--iq-topbar-dropdown-bg, #fff);
  border-radius: 10px; border: 1px solid #eee; z-index: 99;
  box-shadow: 0 4px 12px #c3c6d5a1; max-height: 260px; overflow-y: auto; padding: 0; margin: 0;
}
.bookmark-dropdown li:hover { background: var(--iq-topbar-dropdown-hover, #f4f6fe); }
.bookmark-dropdown li {
  list-style: none; cursor: pointer; display: flex; align-items: center;
  padding: 10px 16px; gap: 10px;
  font-size: 15px;
  transition: background .14s;
}

.lang-flag { width: 24px; height: 24px; border-radius: 99px; }
.user-avatar { width: 38px; height: 38px; border-radius: 100px; object-fit: cover; }
.user-name { font-size: 15px; }
.user-status { color: var(--iq-topbar-user-status, #7e8c9a); font-size: 13px; }
.user-dropdown-header {
  background: linear-gradient(80deg, var(--iq-primary-dark, #7c5df9) 70%, var(--iq-primary, #4361ee) 100%);
  border-radius: 12px 12px 0 0;
  color: #fff; text-shadow: 0 1px 8px #272f5825;
}
.cart-btn .badge { font-size: 12px; min-width: 17px; }
.notif-dot {
  position: absolute; top: 2px; right: 1px;
  width: 9px; height: 9px; background: #ff4b4b; border-radius: 100px; border: 2px solid #fff; z-index: 1;
}
.fade-enter-active, .fade-leave-active { transition: opacity .12s }
.fade-enter-from, .fade-leave-to { opacity: 0 }
@media (max-width: 991px) {
  .bookmark-search { max-width: 170px; font-size: 14px; padding: 10px 38px 10px 12px; }
  .user-avatar { width: 30px; height: 30px; }
}
@media (max-width: 575px) {
  .topbar { padding-left: 6px !important; padding-right: 6px !important; min-height: 50px; }
  .bookmark-search { max-width: 100px; }
  .user-avatar { width: 24px; height: 24px; }
  .user-dropdown .dropdown-toggle > .d-md-flex { display: none !important; }
}
</style>