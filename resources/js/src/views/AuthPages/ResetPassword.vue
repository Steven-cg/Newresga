<template>
  <b-container class="py-5">
    <b-row class="justify-content-center">
      <b-col cols="12" md="6" lg="5">
        <h1 class="mb-4 text-center">Restablecer Contraseña</h1>

        <b-form @submit.prevent="resetPassword">
          <!-- Campo oculto con el token -->
          <input type="hidden" :value="token" name="token" />

          <!-- Campo de correo -->
          <b-form-group label="Correo electrónico" label-for="email">
            <b-form-input
              id="email"
              v-model="localEmail"
              type="email"
              required
              placeholder="Ingresa tu correo"
            ></b-form-input>
          </b-form-group>

          <!-- Campo de nueva contraseña -->
          <b-form-group label="Nueva contraseña" label-for="password">
            <b-form-input
              id="password"
              v-model="password"
              type="password"
              required
              placeholder="Nueva contraseña"
            ></b-form-input>
          </b-form-group>

          <!-- Campo de confirmación -->
          <b-form-group label="Confirmar contraseña" label-for="password_confirmation">
            <b-form-input
              id="password_confirmation"
              v-model="password_confirmation"
              type="password"
              required
              placeholder="Confirmar contraseña"
            ></b-form-input>
          </b-form-group>

          <b-button type="submit" variant="primary" block>
            Restablecer Contraseña
          </b-button>

          <!-- Mensajes de respuesta -->
          <b-alert
            v-if="message"
            variant="success"
            dismissible
            class="mt-3"
          >
            {{ message }}
          </b-alert>

          <b-alert
            v-if="error"
            variant="danger"
            dismissible
            class="mt-3"
          >
            {{ error }}
          </b-alert>
        </b-form>
      </b-col>
    </b-row>
  </b-container>
</template>

<script setup>
import { ref } from 'vue'
import { useRouter } from 'vue-router'
import axios from 'axios'

// Props que vienen desde la ruta
const props = defineProps({
  token: String,
  email: String
})

// Variables locales reactivas
const localEmail = ref(props.email)
const password = ref('')
const password_confirmation = ref('')
const message = ref('')
const error = ref('')

const router = useRouter()

const resetPassword = async () => {
  try {
    const response = await axios.post('/reset-password', {
      email: localEmail.value,
      password: password.value,
      password_confirmation: password_confirmation.value,
      token: props.token,
    })

    message.value = response.data.status
    error.value = ''
    setTimeout(() => router.push('/auth/login'), 2000)
  } catch (e) {
    message.value = ''
    error.value = e.response?.data?.error || 'No se pudo restablecer la contraseña'
  }
}
</script>