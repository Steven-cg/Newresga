<template>
  <nav class="sidebar-wrapper sidebar-mini">
    <!-- Botón de toggle arriba del logo -->
    <button class="sidebar-toggle-btn" @click="$emit('toggle')">
      <i class="ri-arrow-right-s-line"></i>
    </button>
    <!-- Logo mini -->
    <div class="sidebar-logo-mini">
      <img src="../../../assets/images/logo1.png" alt="Logo" />
    </div>
    <ul class="sidebar-mini-menu">
      <li v-for="item in menu" :key="item.name">
        <router-link :to="{ name: item.link?.name || '' }">
          <i :class="item.icon"></i>
          <!-- Tooltip solo en mini sidebar -->
          <span class="sidebar-tooltip">{{ item.title }}</span>
        </router-link>
      </li>
    </ul>
  </nav>
</template>

<script>
export default {
  name: 'SmallSidebar',
  props: { menu: Array }
}
</script>

<style scoped>
.sidebar-wrapper.sidebar-mini {
  width: 60px;
  min-width: 60px;
  position: relative;
  background: #f8faff;
  border-right: 1px solid #e6eaf2;
  box-shadow: 2px 0 10px #eef1f8;
  padding-top: 0;
  min-height: 100vh;
  display: flex;
  flex-direction: column;
  align-items: stretch;
}

.sidebar-toggle-btn {
  position: absolute;
  top: 14px;
  right: 9px;
  background: #fff;
  border-radius: 50%;
  box-shadow: 0 1px 6px #eee;
  border: none;
  width: 32px;
  height: 32px;
  display: flex;
  align-items: center;
  justify-content: center;
  cursor: pointer;
  z-index: 10;
  transition: background 0.22s;
}
.sidebar-toggle-btn:hover {
  background: #f3f7ff;
}

.sidebar-logo-mini {
  margin: 60px 0 12px 0;  /* deja espacio debajo del botón */
  display: flex;
  justify-content: center;
  align-items: center;
  height: 38px;
}
.sidebar-logo-mini img {
  width: 34px;
  display: block;
}

.sidebar-mini-menu {
  list-style: none;
  padding: 0;
  margin: 0;
  flex: 1 1 auto;
}
.sidebar-mini-menu li {
  text-align: center;
  margin-bottom: 22px;
  position: relative;
}
.sidebar-mini-menu i {
  font-size: 24px;
  color: #919aa3;
  transition: color .18s;
  display: block;
  margin: 0 auto;
}
.sidebar-mini-menu .sidebar-tooltip {
  display: none;
  position: absolute;
  left: 52px;
  top: 50%;
  transform: translateY(-50%);
  background: #2c3559;
  color: #fff;
  border-radius: 4px;
  padding: 4px 10px;
  font-size: 13px;
  white-space: nowrap;
  z-index: 9;
  opacity: 0.93;
  box-shadow: 0 2px 6px #2c355980;
}
.sidebar-mini-menu li:hover .sidebar-tooltip {
  display: block;
}
.sidebar-mini-menu router-link {
  display: flex;
  align-items: center;
  justify-content: center;
  position: relative;
  height: 42px;
}
</style>