<template>
     <div class="erp-main-content">
        <BreadCrumb />
        <div class="erp-content-card">
            <b-row class="mb-2">
                <b-col cols="12"  class="d-flex justify-content-md-end justify-content-center mb-3 mb-md-0">
                    <b-button  variant="primary" @click="openModal">
                        <i class="ri-add-fill"></i> Crear
                    </b-button>
                </b-col>
            </b-row>
             <b-row > 
                 <vue-good-table
                :columns="columns"
                :rows="vehiculos"
                :search-options="{ enabled: true }"
                :pagination-options="{ enabled: true, perPage: 10 }"
                class="mb-4"
                >
                <template #table-row="props">
                    <!-- Estado con badge -->
                    <span v-if="props.column.field === 'estado'">
                    <span :class="['badge', props.row.estado === 'Activo' ? 'bg-success' : 'bg-secondary']">
                        {{ props.row.estado }}
                    </span>
                    </span>
                    <!-- Acciones -->
                    <span v-else-if="props.column.field === 'acciones'">
                    <b-button size="sm" variant="warning" @click="editVehiculo(props.row)">
                        <i class="ri-pencil-line"></i>
                    </b-button>
                    <b-button
                        size="sm"
                        :variant="props.row.estado === 'Activo' ? 'secondary' : 'success'"
                        class="ms-1"
                        @click="toggleEstado(props.row)"
                    >
                        <i :class="props.row.estado === 'Activo' ? 'ri-eye-off-line' : 'ri-eye-line'"></i>
                    </b-button>
                    </span>
                    <!-- Default -->
                    <span v-else>
                    {{ props.formattedRow[props.column.field] }}
                    </span>
                </template>
                </vue-good-table>
             </b-row>
             <b-modal size="lg" v-model="showModal" :title="vehiculoEdit ? 'Editar Vehículo' : 'Crear Vehículo'" hide-footer>
                <b-form @submit.prevent="saveVehiculo">
                    <b-row>
                    <b-col md="6">
                        <b-form-group label="Código" label-for="codigo" label-cols-sm="4">
                        <b-form-input
                            id="codigo"
                            v-model="form.codigo"   
                            :disabled="true"
                        ></b-form-input>
                        </b-form-group>
                    </b-col>
                    <b-col md="6">
                        <b-form-group label="Placa" label-for="placa" label-cols-sm="4">
                        <b-form-input
                            id="placa"
                            v-model="form.placa"
                            required
                            maxlength="10"
                        ></b-form-input>
                        </b-form-group>
                    </b-col>
                    </b-row>
                    <b-row>
                    <b-col md="6">
                        <b-form-group label="Marca" label-for="marca" label-cols-sm="4">
                        <b-form-input
                            id="marca"
                            v-model="form.marca"
                            required
                        ></b-form-input>
                        </b-form-group>
                    </b-col>
                    <b-col md="6">
                        <b-form-group label="Modelo" label-for="modelo" label-cols-sm="4">
                        <b-form-input
                            id="modelo"
                            v-model="form.modelo"
                            required
                        ></b-form-input>
                        </b-form-group>
                    </b-col>
                    </b-row>
                    <b-row>
                    <b-col md="4">
                        <b-form-group label="Año" label-for="anio" label-cols-sm="4">
                        <b-form-input
                            id="anio"
                            v-model="form.anio"
                            type="number"
                            required
                            min="1990"
                            max="2099"
                        ></b-form-input>
                        </b-form-group>
                    </b-col>
                    <b-col md="4">
                        <b-form-group label="Tipo" label-for="tipo" label-cols-sm="4">
                        <b-form-input
                            id="tipo"
                            v-model="form.tipo"
                            required
                        ></b-form-input>
                        </b-form-group>
                    </b-col>
                    <b-col md="4">
                        <b-form-group label="Estado" label-for="estado" label-cols-sm="4">
                        <b-form-select
                            id="estado"
                            v-model="form.estado"
                            :options="['Activo', 'Inactivo']"
                            required
                        ></b-form-select>
                        </b-form-group>
                    </b-col>
                    </b-row>
                    <b-form-group label="Observaciones" label-for="observaciones" label-cols-sm="2">
                    <b-form-textarea
                        id="observaciones"
                        v-model="form.observaciones"
                        rows="2"
                    ></b-form-textarea>
                    </b-form-group>
                    <div class="d-flex justify-content-end">
                    <b-button variant="secondary" @click="closeModal">Cancelar</b-button>
                    <b-button type="submit" variant="primary" class="ms-2">Guardar</b-button>
                    </div>
                </b-form>
            </b-modal>
            
            

        </div>
        
           

       
     </div>
</template>
<script setup>
import { ref } from 'vue'
import BreadCrumb from '@/components/core/breadcrumbs/BreadCrumb.vue'
import { VueGoodTable } from 'vue-good-table-next'
import 'vue-good-table-next/dist/vue-good-table-next.css'
const vehiculos = ref([
  { codigo: 'CAM001', placa: 'AAA1234', marca: 'Hino', modelo: '300', anio: 2022, tipo: 'Camión', estado: 'Activo', observaciones: '' },
  { codigo: 'CAM002', placa: 'BBB5678', marca: 'Hyundai', modelo: 'HD65', anio: 2021, tipo: 'Camión', estado: 'Inactivo', observaciones: 'Falla motor' },
])

const columns = [
  { label: 'Código', field: 'codigo' },
  { label: 'Placa', field: 'placa' },
  { label: 'Marca', field: 'marca' },
  { label: 'Modelo', field: 'modelo' },
  { label: 'Año', field: 'anio', type: 'number' },
  { label: 'Tipo', field: 'tipo' },
  { label: 'Estado', field: 'estado' },
  { label: 'Acciones', field: 'acciones' }
]

const showModal = ref(false)
const vehiculoEdit = ref(null)
const form = ref(getEmptyForm())

function getEmptyForm() {
  return {
    codigo: generarCodigo(),
    placa: '',
    marca: '',
    modelo: '',
    anio: '',
    tipo: '',
    estado: 'Activo',
    observaciones: ''
  }
}

function openModal() {
  vehiculoEdit.value = null
  form.value = getEmptyForm()
  showModal.value = true
}
function closeModal() {
  showModal.value = false
}

function saveVehiculo() {
  if (vehiculoEdit.value) {
    // Edición
    Object.assign(vehiculoEdit.value, { ...form.value })
  } else {
    // Crear
    vehiculos.value.push({ ...form.value })
  }
  closeModal()
}

function editVehiculo(vehiculo) {
  vehiculoEdit.value = vehiculo
  form.value = { ...vehiculo }
  showModal.value = true
}

function toggleEstado(vehiculo) {
  vehiculo.estado = vehiculo.estado === 'Activo' ? 'Inactivo' : 'Activo'
}

function generarCodigo() {
  // Genera código CAM001, CAM002, etc. (sin guión ni guion bajo)
  const prefix = 'CAM'
  const next = (vehiculos.value.length + 1).toString().padStart(3, '0')
  let codigo = prefix + next
  // Validar unicidad (opcional si hay borrado)
  while (vehiculos.value.some(v => v.codigo === codigo)) {
    codigo = prefix + (parseInt(next) + 1).toString().padStart(3, '0')
  }
  return codigo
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

/* Ajusta padding y margen para pantallas pequeñas */
@media (max-width: 767px) {
  .erp-main-content {
    padding: 24px 8px 8px 8px;
  }
  .erp-content-card {
    padding: 18px 8px 16px 8px;
    border-radius: 10px;
  }
}

/* Ajusta tamaño de los controles para móviles */
.form-select,
.form-control {
  font-size: 14px;
  border-radius: 8px;
}
</style>