<template>
  <div>
    <h1 class="mb-3">Restablecer contraseña</h1>
    <p>
      Ingrese su dirección de correo electrónico y le enviaremos instrucciones para restablecer su contraseña.
    </p>

    <form class="mt-4" @submit.prevent="enviarCorreo">
      <div class="form-group">
        <label for="email">Dirección de correo electrónico</label>
        <input
          type="email"
          class="form-control"
          id="email"
          v-model="email"
          placeholder="Correo electrónico"
          required
        />
      </div>

      <div v-if="message" class="alert alert-success mt-3">
        {{ message }}
      </div>
      <div v-if="error" class="alert alert-danger mt-3">
        {{ error }}
      </div>

      <div class="d-inline-block w-100 mt-3">
        <button type="submit" class="btn btn-primary float-right" :disabled="loading">
          {{ loading ? 'Enviando...' : 'Enviar enlace' }}
        </button>
      </div>
    </form>
  </div>
</template>
<script setup>
import { ref } from 'vue'
import axios from 'axios'

const email = ref('')
const message = ref('')
const error = ref('')
const loading = ref(false)

const enviarCorreo = async () => {
  message.value = ''
  error.value = ''
  loading.value = true

  try {
    await axios.post('/forgot-password', { email: email.value })
    message.value = 'Se ha enviado un enlace de recuperación a tu correo.'
  } catch (err) {
    error.value = err.response?.data?.message || 'Error al enviar el correo.'
  } finally {
    loading.value = false
  }
}
</script>