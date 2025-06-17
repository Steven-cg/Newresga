<template>
  <ul :class="className">
    <li
      v-for="(item, idx) in items"
      :key="idx"
      :class="[
        'sidebar-item',
        { 'has-children': item.children && item.children.length, open: isOpen(idx) },
        { active: isActive(item) }
      ]"
    >
      <div v-if="item.is_heading" class="menu-heading">
        <i class="ri-subtract-line" />
        <span>{{ item.title }}</span>
      </div>
      <div v-else>
        <!-- Si el item tiene hijos, lo pintamos como nodo colapsable, NO como link -->
        <div
          v-if="item.children && item.children.length"
          class="sidebar-link clickable"
          @click="toggle(idx)"
          :class="{ open: isOpen(idx) }"
        >
          <i v-if="item.is_icon_class" :class="[item.icon, 'sidebar-icon']" />
          

          <span class="sidebar-title">{{ item.title }}</span>
          <span class="arrow">
            <i :class="isOpen(idx) ? 'ri-arrow-down-s-line' : 'ri-arrow-right-s-line'" />
          </span>
        </div>
        <!-- Si el item NO tiene hijos, lo pintamos como link -->
        <router-link
          v-else
          :to="{ name: item.link.name }"
          class="sidebar-link real-link"
          :class="{ active: isActive(item) }"
        >
          <i v-if="item.is_icon_class" :class="['sidebar-icon', item.icon]" />
          <span class="sidebar-title">{{ item.title }}</span>
        </router-link>
        <!-- Submenú recursivo solo si tiene hijos y está abierto -->
        <CollapseMenu
          v-if="item.children && item.children.length && isOpen(idx)"
          :items="item.children"
          :className="'sidebar-submenu'"
        />
      </div>
    </li>
  </ul>
</template>

<script>
export default {
  name: 'CollapseMenu',
  props: {
    items: {
      type: Array,
      required: true
    },
    className: {
      type: String,
      default: 'custom-sidebar' // Sidebar base
    }
  },
  data() {
    return {
      openIndexes: [0] // Primer grupo abierto por defecto
    }
  },
  methods: {
    toggle(idx) {
      if (this.openIndexes.includes(idx)) {
        this.openIndexes = this.openIndexes.filter(i => i !== idx)
      } else {
        this.openIndexes.push(idx)
      }
    },
    isOpen(idx) {
      return this.openIndexes.includes(idx)
    },
    isActive(item) {
      if (this.$route.name === item.link?.name) return true
      if (item.children) {
        return item.children.some(this.isActive)
      }
      return false
    }
  }
}
</script>

<style scoped>
/* Sidebar base */
.custom-sidebar {
  list-style: none;
  padding: 0;
  margin: 0;
  background: var(--iq-body-bg); 
  width: 240px;
  min-height: 100vh;
  font-family: 'Inter', Arial, sans-serif;
  border-right: 1px solid var(--iq-border-color, #e6eaf2);
  box-shadow: 2px 0 10px var(--iq-shadow-color, #eef1f8);
  overflow-y: auto;
}
.sidebar-submenu {
  background: var(--iq-sidebar-submenu-bg, #f1f5fa);
  margin-left: 10px;
  border-left: 2px solid var(--iq-border-color, #e0e4ee);
}

/* List item */
.sidebar-item {
  margin: 4px 0;
  border-radius: 8px;
  transition: background .2s;
  overflow: visible;
}
.iq-sidebar-menu .iq-menu li a {

  color: var(--iq-sidebar-link);
  /* ... */
}

.sidebar-link {
  display: flex;
  align-items: center;
  padding: 10px 18px;
  color: var(--iq-sidebar-link, #495057);
  font-size: 15px;
  cursor: pointer;
  user-select: none;
  background: transparent;
  transition: background .2s, color .2s;
  border: none;
  outline: none;
}
.sidebar-link:hover,
.sidebar-link.clickable:hover {
  background: var(--iq-sidebar-link-hover-bg, #e0e7ff);
  color: var(--iq-sidebar-link-hover, #0f172a);
}
.sidebar-link.real-link {
  text-decoration: none;
}
.sidebar-link.active,
.real-link.active {
  background: var(--iq-primary, #4361ee);
  color: #fff;
  font-weight: bold;
}
.sidebar-item.active > .sidebar-link {
  background: var(--iq-primary, #4361ee);
  color: #fff;
  font-weight: bold;
}

/* Iconos */
.sidebar-icon {
  margin-right: 12px;
  font-size: 19px;
  min-width: 22px;
  text-align: center;
  color: var(--iq-sidebar-link, #495057);
}

/* Flecha */
.arrow {
  margin-left: auto;
  font-size: 18px;
  color: #868e96;
}

.sidebar-title {
  flex: 1;
}

/* Submenu abierto */
.has-children.open > .sidebar-link {
  background: var(--iq-sidebar-submenu-open-bg, #edf4ff);
  color: var(--iq-sidebar-link, #495057);
  font-weight: 500;
}

/* Heading */
.menu-heading {
  padding: 12px 22px 4px 22px;
  color: var(--iq-sidebar-heading, #909090);
  font-size: 12px;
  font-weight: 500;
  letter-spacing: 1px;
  text-transform: uppercase;
}

/* Custom scrollbar para el sidebar */
.custom-sidebar::-webkit-scrollbar {
  width: 6px;
  background: var(--iq-scrollbar-bg, #f4f6fc);
}
.custom-sidebar::-webkit-scrollbar-thumb {
   background: var(--iq-scrollbar-thumb, #e6eaf2);
  border-radius: 4px;
}
.sidebar-link.active .sidebar-icon,
.sidebar-link:hover .sidebar-icon {
  color: #fff; /* o el color que quieras */
}

/* Responsive fix */
@media (max-width: 600px) {
  .custom-sidebar {
    width: 100vw;
    min-height: unset;
  }
}
</style>