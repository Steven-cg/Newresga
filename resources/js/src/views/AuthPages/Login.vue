<template>
  <div>
    <h1 class="mb-0">Ingreso</h1>
    <p>Ingresa con tus credenciales al Sistema Administrativo de Resgasa.</p>

  
    <sign-in1-form  />
  </div>
</template>
<script setup>
import { onMounted } from 'vue'
import { useRouter } from 'vue-router'

import SignIn1Form from './Forms/SignIn1Form.vue'



const router = useRouter()


onMounted(() => {
 
 
})


</script>