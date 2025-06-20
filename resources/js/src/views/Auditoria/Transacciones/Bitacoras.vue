<template>
  <div class="erp-main-content">
    <BreadCrumb />
    <div class="erp-content-card">
      <b-row class="mb-3">
        <b-col md="4" cols="12">
          <b-form-group class="row fw-bold" label-cols-sm="3" label="Fecha:">
            <p class="form-control-plaintext mb-0">{{ fechaHoy }}</p>
          </b-form-group>
        </b-col>
        <b-col md="4"cols="12">
          <b-form-group class="row fw-bold" label-cols-sm="3" label="Viaje:">
            <p class="form-control-plaintext mb-0"></p>
          </b-form-group>
        </b-col>
      </b-row>

      <b-row class="mb-3">
        <b-col md="3" cols="12">
          <b-form-group class="row fw-bold" label-cols-sm="3" label="Tipo:">
            <select v-model="form.tipo" class="form-select" :class="{ 'is-invalid': errors.tipo }">
              <option value="">Seleccione el tipo</option>
              <option value="I">Entrada</option>
              <option value="S">Salida</option>
            </select>
            <div class="invalid-feedback" v-if="errors.tipo">Campo obligatorio</div>
          </b-form-group>
        </b-col>
        <b-col md="3" cols="12">
          <b-form-group class="row fw-bold" label-cols-sm="3" label="Vehiculo:">
            <select v-model="form.vehiculo" class="form-select" :class="{ 'is-invalid': errors.vehiculo }">
              <option value="">Seleccione tipo Vehiculo</option>
              <option value="Camión">Camión</option>
              <option value="Tráiler">Tráiler</option>
            </select>
            <div class="invalid-feedback" v-if="errors.vehiculo">Campo obligatorio</div>
          </b-form-group>
        </b-col>
        <b-col md="3" cols="12">
          <b-form-group class="row fw-bold" label-cols-sm="3" label="Camion:">
            <input
              v-model="form.camion"
              class="form-control"
              type="text"
              placeholder="Ingrese Camion"
              :class="{ 'is-invalid': errors.camion }"
            />
            <div class="invalid-feedback" v-if="errors.camion">Campo obligatorio</div>
          </b-form-group>
        </b-col>
        <b-col md="3 mb-5" class="d-flex align-items-end">
          <b-button size="md" variant="primary" >Consultar</b-button>
        </b-col>
      </b-row>

      <b-row class="mb-3">
        <b-col md="3" cols="12">
          <b-form-group class="row fw-bold" label-cols-sm="3" label="Chofer:">
            <select v-model="form.chofer" class="form-select" :class="{ 'is-invalid': errors.chofer }">
              <option value="">Seleccione el Chofer</option>
              <option value="chofer1">Chofer 1</option>
              <option value="chofer2">Chofer 2</option>
            </select>
            <div class="invalid-feedback" v-if="errors.chofer">Campo obligatorio</div>
          </b-form-group>
        </b-col>
        <b-col md="3" cols="12">
          <b-form-group class="row fw-bold" label-cols-sm="3" label="Ruta:">
            <select v-model="form.ruta" class="form-select" :class="{ 'is-invalid': errors.ruta }">
              <option value="">Seleccione la ruta</option>
              <option value="ruta1">Ruta 1</option>
              <option value="ruta2">Ruta 2</option>
            </select>
            <div class="invalid-feedback" v-if="errors.ruta">Campo obligatorio</div>
          </b-form-group>
        </b-col>
        <b-col md="6"cols="12">
          <b-form-group class="row fw-bold" label-cols-sm="2" label="Guía:">
            <div class="col-sm-10">
              <Multiselect
                v-model="form.guias"
                :options="options"
                placeholder="Selecciona Guías"
                mode="tags"
                label="label"
                valueProp="value"
                class="w-100"
                :class="{ 'is-invalid': errors.guias }"
              />
              <div class="invalid-feedback d-block" v-if="errors.guias">Campo obligatorio</div>
            </div>
          </b-form-group>
        </b-col>
      </b-row>

      <b-row class="mb-3">
        <b-col cols="12">
          <b-form-group label="Observaciones:" label-cols-sm="2" class="row fw-bold">
            <div cols="12">
              <textarea v-model="form.observaciones" class="form-control" rows="3" placeholder="Escribe observaciones..."></textarea>
            </div>
          </b-form-group>
        </b-col>
      </b-row>

     
       <b-row>
        <b-col cols="12" class="d-flex justify-content-end">
          <b-button variant="success" class="btn-guardar" @click="guardar">Guardar</b-button>
        </b-col>
      </b-row>
    </div>
  </div>
</template>

<script setup>
import BreadCrumb from '@/components/core/breadcrumbs/BreadCrumb.vue'
import { ref } from 'vue'
import Multiselect from '@vueform/multiselect'
import '@vueform/multiselect/themes/default.css'

// Fecha actual
const fechaHoy = new Date().toLocaleString('es-EC', {
  year: 'numeric',
  month: '2-digit',
  day: '2-digit',
  hour: '2-digit',
  minute: '2-digit',
})

// Formulario
const form = ref({
  tipo: '',
  vehiculo: '',
  camion: '',
  chofer: '',
  ruta: '',
  guias: [],
  observaciones: '',
})

const errors = ref({})

const options = [
  { label: 'Guía 1', value: 'camion_1' },
  { label: 'Guía 2', value: 'camion_2' },
  { label: 'Guía 3', value: 'camion_3' },
  { label: 'Guía 4', value: 'camion_4' },
]

function validarFormulario() {
  errors.value = {}
  if (!form.value.tipo) errors.value.tipo = true
  if (!form.value.vehiculo) errors.value.vehiculo = true
  if (!form.value.camion) errors.value.camion = true
  if (!form.value.chofer) errors.value.chofer = true
  if (!form.value.ruta) errors.value.ruta = true
  if (!form.value.guias.length) errors.value.guias = true
  return Object.keys(errors.value).length === 0
}

function guardar() {
  if (!validarFormulario()) {
    console.log('Formulario inválido')
    return
  }

  console.log('Formulario válido:', form.value)
  // Aquí puedes hacer tu POST con Axios al backend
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