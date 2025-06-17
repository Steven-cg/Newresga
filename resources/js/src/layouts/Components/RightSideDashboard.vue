<template>
  <aside class="right-dashboard shadow-sm">
    <!-- Clientes/Distribución -->
    <b-card class="mb-3 p-0 overflow-hidden" body-class="p-3 pb-1">
      <h5 class="mb-3">{{ $t('rightSide.customerDistribution') }}</h5>
      <div class="right-chart mb-1">
        <!-- Puedes poner tu gráfico aquí -->
        <b-placeholder width="100%" class="bg-light" style="height: 100px; border-radius: 10px;">
          <span class="text-muted small">[Mapa o gráfico]</span>
        </b-placeholder>
      </div>
    </b-card>

    <!-- Estadísticas de proyectos -->
    <b-card class="mb-3 p-0" body-class="p-3 pb-0">
      <h5 class="mb-3">{{ $t('rightSide.projectStatistic') }}</h5>
      <ul class="list-unstyled mb-0">
        <li v-for="(item, idx) in projectList" :key="idx" class="d-flex align-items-center mb-3">
          <span class="right-project-icon d-flex align-items-center justify-content-center me-2" :class="`bg-${item.color}`">
            {{ item.code }}
          </span>
          <div class="flex-fill">
            <div class="fw-semibold">{{ item.title }}</div>
            <div class="text-muted small">{{ item.subtitle }}</div>
          </div>
          <b-dropdown size="sm" variant="link" no-caret class="ms-2">
            <template #button-content>
              <i class="bi bi-three-dots-vertical text-primary"></i>
            </template>
            <b-dropdown-item><i class="bi bi-person-dash me-2"></i> {{ $t('dropdown.unfollow') }}</b-dropdown-item>
            <b-dropdown-item><i class="bi bi-person-plus me-2"></i> {{ $t('dropdown.follow') }}</b-dropdown-item>
            <b-dropdown-item><i class="bi bi-shield-lock me-2"></i> {{ $t('dropdown.block') }}</b-dropdown-item>
          </b-dropdown>
        </li>
      </ul>
    </b-card>

    <!-- Países y barras de progreso -->
    <b-card class="mb-2 p-0" body-class="p-3 pb-2">
      <h5 class="mb-3">{{ $t('rightSide.countries') }}</h5>
      <div v-for="(c, i) in country" :key="i" class="mb-3">
        <div class="d-flex justify-content-between mb-1">
          <span class="fw-semibold">{{ c.title }}</span>
          <span class="text-primary">{{ c.percentage }}%</span>
        </div>
        <b-progress :value="c.percentage" :variant="c.color" height="8px" :max="100" />
      </div>
    </b-card>
  </aside>
</template>

<script>
export default {
  name: "RightSideDashboard",
  data() {
    return {
      projectList: [
        { title: 'Adding Item', subtitle: 'Development', color: 'danger', code: 'G' },
        { title: 'Admin Panel', subtitle: 'Development', color: 'warning', code: 'B' },
      ],
      country: [
        { title: 'USA', percentage: 95, color: 'primary' },
        { title: 'India', percentage: 75, color: 'success' },
        { title: 'Australia', percentage: 55, color: 'warning' }
      ]
    }
  }
}
</script>

<style scoped>
.right-dashboard {
  width: 320px;
  min-width: 280px;
  padding: 10px 0 0 0;
  background: var(--iq-card-bg, #fff);
  box-shadow: -2px 0 12px var(--iq-shadow-color, #e6eaf24a);
  border-left: 1px solid var(--iq-border-color, #e6eaf2);
  z-index: 11;
  transition: all 0.25s;
}
@media (max-width: 1100px) {
  .right-dashboard { display: none; }
}

.right-chart {
  display: flex;
  align-items: center;
  justify-content: center;
  height: 100px;
  background: var(--iq-right-chart-bg, #f5f8fa);
  border-radius: 10px;
}
.right-project-icon {
  width: 36px;
  height: 36px;
  font-size: 1.1rem;
  border-radius: 100px;
  background: var(--iq-right-project-bg, #f3f3fa);
  color: #fff;
  font-weight: 700;
  margin-right: 10px;
}
.bg-danger { background: var(--iq-danger, #f35d6a) !important; }
.bg-warning { background: var(--iq-warning, #f3ae3b) !important; }
.bg-primary { background: var(--iq-primary, #4d7cff) !important; }
.bg-success { background: var(--iq-success, #37cf7f) !important; }
</style>