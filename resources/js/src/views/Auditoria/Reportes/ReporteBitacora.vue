<template>
  <div class="erp-main-content">
    <BreadCrumb />
    <div class="erp-content-card">
      <b-row class="mb-3">
        <b-col md="4" cols="12">
            <b-form-group class="row fw-bold" label-cols-sm="3" label="Fecha:">
                <VueDatePicker
                    v-model="dateRange"
                    :range="{ autoRange: 7 }"
                    :enable-time-picker="false"
                    locale="es"
                    :format="formatDate" 
                    input-class="form-control"
                    class="w-100"
                />
            </b-form-group>
        </b-col>
        <b-col>
            <div class="btn-group  flex gap-2 md:ml-4" role="group" aria-label="Basic mixed styles example">
                <button class="btn btn-outline-primary" @click="fetchBitacoras" title="Buscar">
                    <i class="ri-search-line" />
                </button>
                <button class="btn btn-outline-success" @click="exportExcel" title="Exportar a Excel">
                    <i class="ri-file-excel-2-line" />
                </button>
                <button class="btn btn-outline-danger" @click="exportPDF" title="Exportar a PDF">
                    <i class="ri-file-pdf-2-line" />
                </button>
            </div>
        </b-col>
      </b-row>
      <b-row class="mb-3">
        <vue-good-table
        :columns="columns"
        :rows="rows"
        :pagination-options="{ enabled: true, perPage: 15, position: 'bottom' }"
        :search-options="{ enabled: true, placeholder: 'Buscar en resultados...' }"
        :style-class="'table table-striped table-bordered shadow-sm rounded-lg'"
        />
      </b-row>
    </div>
  </div>
</template>

<script setup>
import BreadCrumb from '@/components/core/breadcrumbs/BreadCrumb.vue'
import { ref } from 'vue'
import VueDatePicker from '@vuepic/vue-datepicker'
import { VueGoodTable } from 'vue-good-table-next'
import 'vue-good-table-next/dist/vue-good-table-next.css'

const rows = ref([])
const columns = [
  { label: 'Id', field: 'id' },
  { label: 'Tipo Vehiculo', field: 'vehiculo_tipo' },
  { label: 'Vehiculo', field: 'vehiculo' },
  { label: 'Chofer', field: 'chofer' },
  { label: 'Ruta', field: 'ruta' },
  { label: 'Planta', field: 'planta' },
  { label: 'Guia', field: 'guias' },
   { label: 'Observaciones', field: 'observaciones' }
]

const dateRange = ref([new Date(), new Date()])

function formatDate(date) {
  
  if (Array.isArray(date)) {
    return date.map(formatSingleDate).join(' - ')
  }
  return formatSingleDate(date)
}
function formatSingleDate(date) {
  if (!date) return ''
  return date.toLocaleDateString('es-EC', {
    day: '2-digit',
    month: '2-digit',
    year: 'numeric'
  })
}
</script>

<style scoped>
.erp-main-content {
  min-height: calc(100vh - 80px);
  background: linear-gradient(180deg, #f4f3f8 0%, #e9e8f1 100%);
  display: flex;
  flex-direction: column;
  align-items: stretch;
  padding: 48px 24px 24px 24px;
}

.erp-content-card {
  background: #fff;
  border-radius: 16px;
  box-shadow: 0 2px 20px #d6daf8a8;
  padding: 28px 32px 32px 32px;
  margin-top: 12px;
  width: 100%;
  max-width: 1400px;
  align-self: center;
}

.form-select,
.form-control {
  font-size: 14px;
  border-radius: 8px;
}
</style>