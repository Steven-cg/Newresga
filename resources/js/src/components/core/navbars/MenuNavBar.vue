<template>
  <nav class="iq-horizontal-menu">
    <ul class="menu-list">
      <li
        v-for="item in items"
        :key="item.name"
        class="menu-item"
        :class="{ 'has-children': item.children, open: open === item.name }"
        @mouseenter="open = item.name"
        @mouseleave="onItemLeave(item.name)"
      >
        <router-link
          :to="item.link && item.link.name ? { name: item.link.name } : '#'"
          class="menu-link"
          @click.prevent="item.children ? (open = open === item.name ? null : item.name) : null"
        >
          <i v-if="item.is_icon_class" :class="['menu-icon', item.icon]" />
          <span>{{ item.title }}</span>
          <i v-if="item.children" class="ri-arrow-down-s-line submenu-arrow" />
        </router-link>
        <ul
          v-if="item.children && open === item.name"
          class="submenu"
          @mouseenter="open = item.name"
          @mouseleave="onItemLeave(item.name)"
        >
          <li
            v-for="child in item.children"
            :key="child.name"
            class="submenu-item"
            :class="{ 'has-children': child.children, subopen: subopen === child.name }"
            @mouseenter="subopen = child.name"
            @mouseleave="subopen = null"
          >
            <router-link
              :to="child.link && child.link.name ? { name: child.link.name } : '#'"
              class="submenu-link"
              @click.prevent="child.children ? (subopen = subopen === child.name ? null : child.name) : null"
            >
              <i v-if="child.is_icon_class" :class="['menu-icon', child.icon]" />
              <span>{{ child.title }}</span>
              <i v-if="child.children" class="ri-arrow-right-s-line submenu-arrow" />
            </router-link>
            <ul
              v-if="child.children && subopen === child.name"
              class="submenu submenu-right"
              @mouseenter="subopen = child.name"
              @mouseleave="subopen = null"
            >
              <li v-for="sub in child.children" :key="sub.name">
                <router-link
                  :to="sub.link && sub.link.name ? { name: sub.link.name } : '#'"
                  class="submenu-link"
                >
                  <i v-if="sub.is_icon_class" :class="['menu-icon', sub.icon]" />
                  <span>{{ sub.title }}</span>
                </router-link>
              </li>
            </ul>
          </li>
        </ul>
      </li>
    </ul>
  </nav>
</template>

<script>
export default {
  name: 'MenuNavBarHorizontal',
  props: {
    items: { type: Array, required: true }
  },
  data() {
    return {
      open: null,
      subopen: null
    }
  },
  methods: {
    onItemLeave(name) {
      setTimeout(() => {
        if (this.open === name) this.open = null;
      }, 150);
    }
  }
}
</script>

<style scoped>
.iq-horizontal-menu {
  background: var(--iq-primary, #0cc39f);
  padding: 0 48px;
  min-height: 56px;
  display: flex;
  align-items: center;
}
.menu-list {
  display: flex;
  list-style: none;
  margin: 0;
  padding: 0;
  width: 100%;
}
.menu-item {
  position: relative;
  margin-right: 36px;
  font-size: 17px;
}
.menu-item:last-child { margin-right: 0; }
.menu-link {
  color: #fff;
  text-decoration: none;
  display: flex;
  align-items: center;
  padding: 0 10px;
  height: 56px;
  font-weight: 500;
}
.menu-link:hover {
  background: rgba(255,255,255,0.08);
  border-radius: 5px;
}
.menu-icon {
  margin-right: 7px;
  font-size: 18px;
}
.submenu {
  position: absolute;
  top: 100%;
  left: 0;
  background: white;
  color: #333;
  min-width: 200px;
  box-shadow: 0 6px 32px #9d9be433;
  border-radius: 10px;
  z-index: 999;
  padding: 10px 0;
  transition: all .15s;
}
.submenu-right {
  left: 100%;
  top: 0;
  min-width: 190px;
  margin-left: 3px;
}
.submenu-item {
  padding: 3px 22px 3px 18px;
  white-space: nowrap;
  position: relative;
}
.submenu-link {
  color: #222;
  text-decoration: none;
  display: flex;
  align-items: center;
  border-radius: 3px;
  font-weight: 400;
  font-size: 16px;
  padding: 7px 0 7px 3px;
  transition: background .18s;
}
.submenu-link:hover {
  background: #f7f7fc;
  color: var(--iq-primary, #0cc39f);
}
.submenu-arrow {
  margin-left: 6px;
  font-size: 13px;
}
@media (max-width: 1100px) {
  .iq-horizontal-menu, .menu-list {
    flex-wrap: wrap;
    overflow-x: auto;
    min-width: 0;
  }
}
</style>