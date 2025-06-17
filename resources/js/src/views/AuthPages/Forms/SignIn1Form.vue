<template>
  <form class="mt-4" novalidate @submit.prevent="onSubmit">
    <!-- Email -->
    <div class="form-group">
      <label for="emailInput">Correo Electrónico</label>
      <input
        type="email"
        id="emailInput"
        class="form-control mb-0"
        v-model="email"
        :class="{ 'is-invalid': emailMeta.touched && emailError }"
        placeholder="Ingrese su correo"
      />
      <div class="invalid-feedback" v-if="emailMeta.touched && emailError">
        {{ emailError }}
      </div>
    </div>

    <!-- Contraseña -->
    <div class="form-group">
      <label for="passwordInput">Contraseña</label>
      <router-link to="/auth/recoveryPassword" class="float-right">¿Olvidaste tu contraseña?</router-link>
      <div class="position-relative">
        <input
          :type="isVisible ? 'text' : 'password'"
          id="passwordInput"
          class="form-control mb-0"
          v-model="password"
          :class="{ 'is-invalid': passwordMeta.touched && passwordError }"
          placeholder="Contraseña"
        />
        <span class="toggle-visibility" @click="toggleVisibility">
          <i :class="isVisible ? 'fas fa-eye-slash' : 'fas fa-eye'"></i>
        </span>
        <div class="invalid-feedback d-block" v-if="passwordMeta.touched && passwordError">
          {{ passwordError }}
        </div>
      </div>
    </div>

    <!-- Recordar y botón -->
    <div class="d-inline-block w-100">
      <div class="custom-control custom-checkbox d-inline-block mt-2 pt-1">
        <input type="checkbox" class="custom-control-input" id="rememberMe" />
        <label class="custom-control-label" for="rememberMe">Recordar contraseña</label>
      </div>
      <button type="submit" class="btn btn-primary float-right">Ingresar</button>
    </div>

    <!-- Registro -->
    <div class="sign-info">
      <span class="dark-color d-inline-block line-height-2">
        ¿Aún no tienes cuenta?
        <router-link
          to="/dark/auth/register"
          class="iq-waves-effect pr-4"
          v-if="$route.meta.dark"
        >Registrarse</router-link>
        <router-link to="/auth/register" class="iq-waves-effect pr-4" v-else>Registrarse</router-link>
      </span>
    </div>
  </form>
</template>

<script setup>
import { ref } from 'vue'
import { useForm, useField } from 'vee-validate'
import * as yup from 'yup'
import { useStore } from 'vuex'
import { useRouter } from 'vue-router'
import axios from 'axios'

const router = useRouter()
const store = useStore()

// Validación
const schema = yup.object({
  email: yup.string().email('Correo inválido').required('El correo es obligatorio'),
  password: yup.string().required('La contraseña es obligatoria'),
})

const { handleSubmit } = useForm({ validationSchema: schema })

const {
  value: email,
  errorMessage: emailError,
  meta: emailMeta
} = useField('email')

const {
  value: password,
  errorMessage: passwordError,
  meta: passwordMeta
} = useField('password')

const isVisible = ref(false)
const toggleVisibility = () => {
  isVisible.value = !isVisible.value
}

const onSubmit = handleSubmit(async (values) => {
  try {
    await axios.get('/sanctum/csrf-cookie')
    await axios.post('/login', {
      email: values.email.trim().toLowerCase(),
      password: values.password
    })

    // 3. Obtener usuario y empresas
    const user = await store.dispatch('auth/fetchUser')
    console.log(user)
    const tenants = user.tenants || []

    if (Array.isArray(tenants)) {
      if (tenants.length === 1) {
        await store.dispatch('auth/setActiveTenant', tenants[0])
        router.push({ name: 'dashboard.home' })
      } else if (tenants.length > 1) {
        router.push('/auth/seleccionarEmpresa')
      } else {
        alert('No tienes empresas asociadas.')
      }
    } else {
      alert('No se recibieron empresas asociadas.')
    }

  } catch (error) {
    console.error('Error al iniciar sesión:', error)
    alert('Credenciales inválidas o error en el servidor.')
  }
});
</script>

<style scoped>
.toggle-visibility {
  position: absolute;
  right: 10px;
  top: 50%;
  transform: translateY(-50%);
  cursor: pointer;
}
.toggle-visibility i {
  font-size: 1rem;
  color: #6c757d;
}
</style>