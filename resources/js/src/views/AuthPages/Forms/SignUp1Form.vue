<template>
  <div class="container mt-5">
    <Form :validation-schema="schema" @submit="onSubmit" v-slot="{ meta }">
      <div class="row g-3">
        <!-- Nombre -->
        <div class="col-md-6">
          <div class="mb-3">
            <label for="name" class="form-label">Nombre completo</label>
            <Field
              name="name"
              id="name"
              class="form-control"
              :class="fieldClasses(nameMeta)"
            />
            <ErrorMessage name="name" class="invalid-feedback d-block" />
          </div>
        </div>

        <!-- Correo -->
        <div class="col-md-6">
          <div class="mb-3">
            <label for="email" class="form-label">Correo electrónico</label>
            <Field
              name="email"
              id="email"
              type="email"
              class="form-control"
              :class="fieldClasses(emailMeta)"
            />
            <ErrorMessage name="email" class="invalid-feedback d-block" />
          </div>
        </div>

        <!-- Contraseña -->
        <div class="col-md-6">
          <div class="mb-3">
            <label for="password" class="form-label">Contraseña</label>
            <Field
              name="password"
              id="password"
              type="password"
              class="form-control"
              :class="fieldClasses(passwordMeta)"
            />
            <ErrorMessage name="password" class="invalid-feedback d-block" />
          </div>
        </div>

        <!-- Confirmar Contraseña -->
        <div class="col-md-6">
          <div class="mb-3">
            <label for="confirmPassword" class="form-label">Confirmar Contraseña</label>
            <Field
              name="confirmPassword"
              id="confirmPassword"
              type="password"
              class="form-control"
              :class="fieldClasses(confirmPasswordMeta)"
            />
            <ErrorMessage name="confirmPassword" class="invalid-feedback d-block" />
          </div>
        </div>

        <!-- Términos y condiciones -->
        <div class="col-12">
          <div class="mb-3 form-check">
            <Field
              name="terms"
              type="checkbox"
              id="terms"
              class="form-check-input"
              :class="fieldClasses(termsMeta)"
              aria-describedby="termsHelp"
            />
            <label for="terms" class="form-check-label">
              Acepto los <a href="#">términos y condiciones</a>
            </label>
            <ErrorMessage name="terms" class="invalid-feedback d-block" id="termsHelp" />
          </div>
        </div>

        <!-- Botón -->
        <div class="col-12">
          <button type="submit" class="btn btn-primary float-end" :disabled="!meta.valid">
            Registrar
          </button>
        </div>
      </div>
    </Form>

    <!-- Enlace para Login -->
    <div class="col-12 text-center mt-3">
      <span class="dark-color">
        ¿Ya tienes una cuenta? <router-link to="/auth/login">Ingresa aquí</router-link>
      </span>
    </div>
  </div>
</template>

<script setup>
import { Form, Field, ErrorMessage, useField } from 'vee-validate'
import * as yup from 'yup'
import { useToast } from 'vue-toastification'
import { useStore } from 'vuex'
import { useRouter } from 'vue-router'

const store = useStore()
const router = useRouter()

// Validaciones
const schema = yup.object({
  name: yup.string().required('El nombre es obligatorio'),
  email: yup.string().email('Correo no válido').required('El email es obligatorio'),
  password: yup.string().min(6, 'Mínimo 6 caracteres').required('La contraseña es obligatoria'),
  confirmPassword: yup
    .string()
    .required('Confirma la contraseña')
    .oneOf([yup.ref('password')], 'Las contraseñas no coinciden'),
  terms: yup.boolean().oneOf([true], 'Debes aceptar los términos y condiciones'),
})

// Toast
const toast = useToast()

// Campos
const { meta: nameMeta } = useField('name')
const { meta: emailMeta } = useField('email')
const { meta: passwordMeta } = useField('password')
const { meta: confirmPasswordMeta } = useField('confirmPassword')
const { meta: termsMeta } = useField('terms')

// Función para clases dinámicas
const fieldClasses = (meta) => ({
  'is-valid': meta.touched && meta.valid,
  'is-invalid': meta.touched && !meta.valid,
})

// Envío
const onSubmit = async (values) => {
     console.log(values)
 try {
   await axios.get('/sanctum/csrf-cookie') 
   await store.dispatch('auth/register', {
    name: values.name,
    email: values.email,
    password: values.password,
    password_confirmation: values.confirmPassword
    });
    console.log("aqui")
        
    // Si el registro es exitoso, se muestra un mensaje y redirige al login
    toast.success('¡Registro exitoso! Ahora puedes iniciar sesión.')
    router.push('/auth/login')  // Redirige al login después de registrar
    
  } catch (error) {
    if (error.response?.status === 422) {
      const errores = error.response.data.errors;
      const mensajes = Object.values(errores).flat();
      toast.error(mensajes.join('\n'));
    } else {
      toast.error('Hubo un error al registrar el usuario.');
    }
  }
}
</script>

<style scoped>
/* Puedes personalizar si lo deseas */
</style>