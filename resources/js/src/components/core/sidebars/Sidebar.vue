<template>
  <nav class="sidebar-wrapper">
    <button
      class="sidebar-pin-btn"
      :class="{ pinned: isPinned }"
      @click="$emit('togglePin')"
      :title="isPinned ? 'Desanclar sidebar' : 'Fijar sidebar'"
    >
      <i :class="isPinned ? 'ri-pushpin-fill' : 'ri-pushpin-line'"></i>
    </button>
    <div class="sidebar-header">
      <img src="../../../assets/images/logo1.png" alt="Logo" class="sidebar-logo" />
      <span class="sidebar-brand">ZestERP</span>
    </div>
    <div class="sidebar-user">
      <img src="../../../assets/images/user/user-01.jpg" class="sidebar-avatar"/>
      <div>
        <div class="sidebar-username">{{ userName }}</div>
        <div class="sidebar-userrole">{{ userRole }}</div>
      </div>
    </div>
    <CollapseMenu v-if="menu && menu.length" :items="menu" />
  </nav>
</template>

<script>
import CollapseMenu from '../menus/CollapseMenu.vue'
import { mapState } from 'vuex'

export default {
  name: 'Sidebar',
  props: {
    menu: Array,
    isPinned: Boolean
  },
  components: { CollapseMenu },
  computed: {
    ...mapState('auth', ['user']),
    userName() {
      return this.user?.name || 'Usuario';
    },
    userRole() {
      return this.user?.role?.name || 'Administrador';
    }
  }
}
</script>
<style scoped>
.sidebar-wrapper {
  width: 240px;
  min-height: 100vh;
  background: var(--iq-body-bg, #f8faff); 
  display: flex;
  flex-direction: column;
  border-right: 1px solid var(--iq-border-color, #e6eaf2);
  box-shadow: 2px 0 10px var(--iq-shadow-color, #eef1f8);
  overflow-y: auto;
  position: relative;
  transition: width 0.22s cubic-bezier(0.7, 0, 0.3, 1);
}

/* Pin button */
.sidebar-pin-btn {
  position: absolute;
  top: 15px;
  right: 10px;
  background: var(--iq-sidebar-pin-bg, #fff);
  border: none;
  border-radius: 50%;
  box-shadow: 0 1px 6px var(--iq-shadow-color, #eee);
  width: 32px;
  height: 32px;
  display: flex;
  align-items: center;
  justify-content: center;
  cursor: pointer;
  transition: background 0.18s;
  z-index: 12;
}
.sidebar-pin-btn.pinned {
  background: var(--iq-sidebar-pin-pinned-bg, #e0e7ff);
  color: var(--iq-sidebar-pin-pinned-color, #3b5de7);
}
.sidebar-pin-btn i {
  font-size: 20px;
}

/* Logo y sistema */
.sidebar-header {
  display: flex;
  align-items: center;
  gap: 10px;
  padding: 26px 20px 12px 20px;
  background: var(--iq-sidebar-header-bg, #f8faff);
  border-bottom: 1px solid var(--iq-border-color, #e6eaf2);
}
.sidebar-logo {
  width: 38px;
  height: 38px;
  border-radius: 8px;
  object-fit: contain;
  box-shadow: 0 1px 4px var(--iq-border-color, #e6eaf2);
}
.sidebar-brand {
  font-weight: bold;
  font-size: 18px;
  color: var(--iq-sidebar-brand, #2c3559);
  letter-spacing: 1px;
}

/* Usuario */
.sidebar-user {
  display: flex;
  align-items: center;
  gap: 10px;
  padding: 14px 20px 16px 20px;
  background: var(--iq-sidebar-header-bg, #f8faff);
  border-bottom: 1px solid var(--iq-border-color, #e6eaf2);
}
.sidebar-avatar {
  width: 38px;
  height: 38px;
  border-radius: 100px;
  object-fit: cover;
  border: 2px solid var(--iq-border-color, #e6eaf2);
}
.sidebar-username {
  font-weight: 600;
  color: var(--iq-sidebar-username, #283046);
  font-size: 15px;
}
.sidebar-userrole {
  font-size: 13px;
  color: var(--iq-sidebar-userrole, #8492a6);
}

/* Para integrar perfectamente con tu CollapseMenu */
.custom-sidebar {
  flex: 1 1 0%;
}

</style>