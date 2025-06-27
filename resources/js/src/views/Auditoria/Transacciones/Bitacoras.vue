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
        <b-col md="4" cols="12">
          <b-form-group class="row fw-bold" label-cols-sm="3" label="Viaje:">
            <p class="form-control-plaintext mb-0">{{ form.viaje }}</p>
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
        <b-col md="3" cols="12" v-if="form.vehiculo === 'Camión'">
          <!-- Camión input y consultar botón -->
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
        <b-col md="3 mb-5 d-flex align-items-end" v-if="form.vehiculo === 'Camión'">
          <b-button size="md" variant="primary" @click="consultarCamion">Consultar</b-button>
        </b-col>
        <b-col md="3" cols="12" v-if="form.vehiculo === 'Tráiler'">
          <b-form-group class="row fw-bold" label-cols-sm="3" label="Trailer:">
            <input v-model="form.camion" class="form-control" type="text" placeholder="Ingrese número de trailer" />
          </b-form-group>
        </b-col>
      </b-row>
      <b-row class="mb-3">
        <b-col md="3" cols="12">
            <b-form-group class="row fw-bold" label-cols-sm="3" label="Planta:">
          <Multiselect
            v-model="form.planta"
             :options="plantasOptions"
             :searchable="true"
             placeholder="Seleccione el Planta"
             label="label"
             valueProp="id"
             class="w-100"
             :class="{ 'is-invalid': errors.planta }"
          
          />
           <div class="invalid-feedback" v-if="errors.planta">Campo obligatorio</div>
          </b-form-group>
        </b-col>
        <b-col md="3" cols="12">
          <b-form-group class="row fw-bold" label-cols-sm="3" label="Chofer:">
            <Multiselect
                v-model="form.chofer"
                :options="choferesOptions"
                :searchable="true"
                placeholder="Seleccione el chofer"
                label="label"
                valueProp="id"
                class="w-100"
                :class="{ 'is-invalid': errors.chofer }"
              />
          
            <div class="invalid-feedback" v-if="errors.chofer">Campo obligatorio</div>
          </b-form-group>
        </b-col>
        <b-col md="3" cols="12">
          <b-form-group class="row fw-bold" label-cols-sm="3" label="Ruta:">
            <Multiselect
                v-model="form.ruta"
                :options="rutasOptions"
                placeholder="Seleccione la ruta"
                :searchable="true"
                :class="{ 'is-invalid': errors.ruta }"
                label="label"
                valueProp="id"
                class="w-100"
              />
           
            <div class="invalid-feedback" v-if="errors.ruta">Campo obligatorio</div>
          </b-form-group>
        </b-col>
        <b-col md="3" cols="12">
         <b-form-group class="row fw-bold" label-cols-sm="2" label="Guía:">
              <div class="col-sm-10">
                <div class="input-group mb-2">
                  <input
                    type="text"
                    class="form-control"
                    placeholder="Ingrese N° de guía"
                    v-model="nuevaGuia"
                    @keyup.enter="agregarGuia"
                  />
                  <button class="btn btn-primary" type="button" @click="agregarGuia">
                    <i class="ri-add-line"></i>
                  </button>
                </div>
                <div v-if="form.guias.length">
                  <span v-for="(guia, idx) in form.guias" :key="idx" class="badge bg-secondary me-1 mb-1">
                    {{ guia }}
                    <i class="ri-close-line ms-1 pointer" @click="eliminarGuia(idx)" style="cursor:pointer"/>
                  </span>
                </div>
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
import { useStore } from 'vuex'
import { onMounted, computed } from 'vue'
import { watch } from 'vue'
import Swal from 'sweetalert2'
const store = useStore()
const today= new Date();
const todayISO = today.toISOString().slice(0, 10);
const form = ref({
  tipo: '',
  vehiculo: '',
  camion: '',
  chofer: '',
  planta:'',
  fecha: todayISO, 
  ruta: '',
  guias: [],
  observaciones: '',
  viaje: 1
})

const nuevaGuia = ref('')
const errors = ref({})
// Fecha actual
const fechaHoy = new Date().toLocaleString('es-EC', {
  year: 'numeric',
  month: '2-digit',
  day: '2-digit',
  hour: '2-digit',
  minute: '2-digit',
})

watch(
  () => form.value.vehiculo,
  (nuevoValor, anteriorValor) => {
  
    if (nuevoValor === 'Camión') {
      
    
      form.value.chofer=''
      form.value.ruta=''
      form.value.camion=''

    }
   
    if (nuevoValor === 'Tráiler') {
    
      form.value.chofer=''
      form.value.ruta=''
      form.value.camion=''
      

      form.value.guias = []
    }
   
  }
)
const choferesOptions = computed(() =>
  (store.state.Maestros.choferes || []).map(c => ({
    ...c,
    label: `${c.nombre} ${c.apellido} (${c.cedula})`,
    value: c.id
  }))
)
const rutasOptions = computed(() => 
  (store.state.Logistica.rutas || []).map(r => ({
    ...r,
    label: `${r.codigo} (${r.descripcion})`,
    value: r.id
  }))
)
const plantasOptions = computed(() => 
  (store.state.Maestros.plantas || []).map(r => ({
    ...r,
    label: `${r.id} - ${r.descripcion}`,
    value: r.id
  }))
)
onMounted(() => {
  store.dispatch('Logistica/fetchRutas'),
  store.dispatch('Maestros/fetchChoferes') 
  store.dispatch('Maestros/fetchPlantas') 
  
})

function limpiarFormulario() {
  form.value = {
    tipo: '',
    vehiculo: '',
    camion: '',
    chofer: '',
    planta: '',
    fecha: todayISO,    
    ruta: '',
    guias: [],
    observaciones: ''
  }
  nuevaGuia.value = ''
  errors.value = {}
}

function agregarGuia() {
  const value = nuevaGuia.value.trim()
  if (value && !form.value.guias.includes(value)) {
    form.value.guias.push(value)
    nuevaGuia.value = ''
  }
}
function eliminarGuia(idx) {
  form.value.guias.splice(idx, 1)
}
function validarFormulario() {
  errors.value = {}
  if (!form.value.tipo) errors.value.tipo = true
  if (!form.value.vehiculo) errors.value.vehiculo = true
  if (form.value.vehiculo === 'Camión' && !form.value.camion) errors.value.camion = true
  if (form.value.vehiculo === 'Tráiler' && !form.value.camion) errors.value.camion = true
  if (!form.value.chofer) errors.value.chofer = true
  if (!form.value.ruta) errors.value.ruta = true
  if (!form.value.guias.length) errors.value.guias = true
  return Object.keys(errors.value).length === 0
}

async function guardar() {
  if (!validarFormulario()) {
    console.log('Formulario inválido')
    return
  }
  const result = await Swal.fire({
    title: '¿Estás seguro?',
    text: '¿Deseas registrar esta bitácora?',
    icon: 'question',
    showCancelButton: true,
    confirmButtonText: 'Sí, guardar',
    cancelButtonText: 'Cancelar'
  })
  if (!result.isConfirmed) return
  try {
    await store.dispatch('auditoria/crearBitacora', form.value)
    await Swal.fire({
      icon: 'success',
      title: '¡Registrado!',
      text: 'La bitácora se guardó correctamente.',
      timer: 1800,
      showConfirmButton: false
    })
   limpiarFormulario()
  }catch (e) {
    await Swal.fire({
      icon: 'error',
      title: 'Error',
      text: 'Ocurrió un error al guardar la bitácora. Intente nuevamente.',
    })
    console.error(e)
  }

  console.log('Formulario válido:', form.value)
  
}

async function consultarCamion() {
  const fecha = fechaHoy
  const camion = form.value.camion
  try {
    const data = await store.dispatch('auditoria/fetchCamionAntiguo', { camion, fecha })
   if (data && data.proximo_viaje) {
      form.value.viaje = data.proximo_viaje
    }

    // Si es un array de resultados
    if (Array.isArray(data.guia) && data.guia.length) {
      // Tomar la ruta y chofer del primer registro (o ajusta tu lógica)
      const first = data.guia[0]

      // Ruta
      if (first.gdp_ruta) {
        const encontrada = rutasOptions.value.find(r => r.codigo === first.gdp_ruta)
        if (encontrada) {
          form.value.ruta = encontrada.id
        }
      }
      // Chofer
      if (first.CEDULA) {
        const encontrado = choferesOptions.value.find(c => c.cedula === first.CEDULA)
        if (encontrado) {
          form.value.chofer = encontrado.id
        }
      }
      data.forEach(item => {
      
        const guia = item.gdp_numguia
        if (guia && !form.value.guias.includes(guia)) {
          form.value.guias.push(guia)
        }
      })
    } else if (typeof data === 'object' && data !== null) {
      // Si el backend a veces retorna un objeto simple (no array)
      // Lógica similar, pero con data directo
      if (data.gdp_ruta) {
        const encontrada = rutasOptions.value.find(r => r.codigo === data.gdp_ruta)
        if (encontrada) {
          form.value.ruta = encontrada.id
        }
      }
      if (data.CEDULA) {
        const encontrado = choferesOptions.value.find(c => c.cedula === data.CEDULA)
        if (encontrado) {
          form.value.chofer = encontrado.id
        }
      }
      if (data.GUIA || data.gdp_guia || data.guia) {
        const guia = data.GUIA || data.gdp_guia || data.guia
        if (guia && !form.value.guias.includes(guia)) {
          form.value.guias.push(guia)
        }
      }
    }

  } catch (e) {
    console.error('Error al consultar camión:', e)
  }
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