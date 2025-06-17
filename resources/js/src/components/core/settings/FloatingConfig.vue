<template>
  <div>
    <!-- FAB principal -->
    <transition name="fab-fade">
      <button
        v-if="!expanded"
        class="fab-main"
        @click="expanded = true"
        title="Abrir configuración"
        aria-label="Open settings"
      >
        <i class="ri-menu-line"></i>
      </button>
    </transition>

    <!-- Acciones expandidas -->
    <transition-group name="fab-action" tag="div">
      <div v-if="expanded" class="fab-actions" key="actions">
        <button class="fab-action-btn fab-action-danger" @click="toggleDark" title="Modo Oscuro/Claro">
          <i :class="darkMode ? 'ri-sun-line' : 'ri-moon-line'"></i>
        </button>
        <button class="fab-action-btn fab-action-warning" @click="showColor = !showColor" title="Colores">
          <i class="ri-palette-line"></i>
        </button>
        <button class="fab-action-btn fab-action-primary" @click="showMenuTypes = !showMenuTypes" title="Tipo de Menú">
          <i class="ri-menu-2-line"></i>
        </button>
        <button class="fab-action-btn fab-action-violet" @click="expanded = false" title="Cerrar">
          <i class="ri-close-line"></i>
        </button>
      </div>
    </transition-group>

    <!-- Paleta de colores -->
    <transition name="fade">
      <div v-if="showColor && expanded" class="fab-palette shadow">
        <div
          v-for="(color, idx) in colors"
          :key="idx"
          :style="{ background: color.primary, borderColor: 'var(--fab-palette-border)' }"
          class="palette-dot"
          @click="changeColor(color)"
        ></div>
      </div>
    </transition>

    <!-- Tipos de menú -->
    <transition name="fade">
      <div v-if="showMenuTypes && expanded" class="fab-menu-types shadow">
        <button class="menu-type-btn" @click="changeMenu('vertical')">
          <i class="ri-layout-column-line"></i> Vertical
        </button>
        <button class="menu-type-btn" @click="changeMenu('horizontal')">
          <i class="ri-layout-row-line"></i> Horizontal
        </button>
        <button class="menu-type-btn" @click="changeMenu('two-slider')">
          <i class="ri-layout-grid-line"></i> Two Slider
        </button>
        <button class="menu-type-btn" @click="changeMenu('horizontal-top')">
          <i class="ri-layout-top-line"></i> Horizontal Top
        </button>
      </div>
    </transition>
  </div>
</template>

<script>
import { mapState, mapActions } from 'vuex'
export default {
  name: 'FloatingConfig',
  data() {
    return {
      expanded: false,
      showColor: false,
      showMenuTypes: false
    }
  },
  computed: {
    ...mapState('Setting', ['colors', 'darkMode'])
  },
  methods: {
    ...mapActions({
      setColorMode: 'Setting/layoutModeAction'
    }),
    toggleDark() {
      this.setColorMode({ dark: !this.darkMode, rtl: false })
    },
    changeColor(color) {
      this.setColorMode({ ...color, dark: this.darkMode, rtl: false })
      this.showColor = false
    },
    changeMenu(type) {
      this.$emit('menuTypeChange', type)
      this.showMenuTypes = false
      this.expanded = false
    }
  }
}
</script>

<style scoped>
.fab-main {
  position: fixed;
  bottom: 32px;
  right: 32px;
  z-index: 1500;
  background: var(--fab-bg);
  color: #fff;
  border-radius: 50%;
  border: none;
  width: 58px;
  height: 58px;
  box-shadow: var(--fab-shadow);
  font-size: 2rem;
  display: flex;
  align-items: center;
  justify-content: center;
  transition: background .2s, box-shadow .2s;
}
.fab-main:hover {
  background: var(--fab-bg-hover);
  box-shadow: 0 8px 32px #b8b8ff90;
}
.fab-actions {
  position: fixed;
  bottom: 32px;
  right: 32px;
  z-index: 1600;
  display: flex;
  flex-direction: column;
  gap: 17px;
  align-items: flex-end;
  animation: fadeInUp .2s;
}
.fab-action-btn {
  border: none;
  border-radius: 50%;
  width: 48px;
  height: 48px;
  font-size: 1.6rem;
  color: #fff;
  margin-bottom: 2px;
  display: flex;
  align-items: center;
  justify-content: center;
  box-shadow: var(--fab-action-shadow);
  transition: box-shadow .17s, background .17s;
}
.fab-action-danger { background: var(--fab-action-danger) !important; }
.fab-action-warning { background: var(--fab-action-warning) !important; color: #6d4601; }
.fab-action-primary { background: var(--fab-action-primary) !important; }
.fab-action-violet { background: var(--fab-action-violet) !important; }
.fab-action-btn:hover { filter: brightness(1.15); }

.fab-palette {
  position: fixed;
  bottom: 180px;
  right: 90px;
  display: flex;
  gap: 12px;
  background: var(--fab-menu-bg);
  padding: 10px 18px;
  border-radius: var(--fab-menu-radius);
  z-index: 1800;
  border: 1px solid var(--fab-palette-border);
}
.palette-dot {
  width: var(--fab-palette-dot-size);
  height: var(--fab-palette-dot-size);
  border-radius: 50%;
  box-shadow: 0 2px 8px #bebeff38;
  border: 2.5px solid var(--fab-palette-border);
  cursor: pointer;
  transition: border .18s;
}
.palette-dot:hover {
  border-color: var(--fab-action-primary);
}

.fab-menu-types {
  position: fixed;
  bottom: 230px;
  right: 100px;
  background: var(--fab-menu-bg);
  border-radius: 14px;
  box-shadow: 0 6px 24px #9f97ff22;
  padding: 10px 18px;
  z-index: 1800;
  display: flex;
  flex-direction: column;
  gap: 7px;
}
.menu-type-btn {
  border: none;
  background: none;
  font-size: 15px;
  color: var(--fab-action-primary);
  display: flex;
  align-items: center;
  gap: 10px;
  padding: 8px 6px;
  border-radius: 8px;
  transition: background .15s;
}
.menu-type-btn:hover {
  background: var(--fab-menu-hover);
}
.fab-fade-enter-active,
.fab-fade-leave-active { transition: opacity .2s; }
.fab-fade-enter, .fab-fade-leave-to { opacity: 0; }
@keyframes fadeInUp {
  0% { opacity: 0; transform: translateY(40px);}
  100% { opacity: 1; transform: none; }
}
@media (max-width: 600px) {
  .fab-main, .fab-actions {
    margin-bottom: 68px !important; 
    right: 12px !important;
    bottom: 12px !important;
  }
  .fab-palette {
    bottom: 130px;
    right: 16px;
    flex-wrap: wrap;
  }
  .fab-menu-types {
    bottom: 180px;
    right: 22px;
    width: 95vw;
    min-width: 220px;
  }
}
</style>