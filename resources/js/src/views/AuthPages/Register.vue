<template>
  <div>
    <h1 class="mb-0">Registro</h1>
    <p>Ingresa con tus credenciales al Sistema Administrativo de Resgasa.</p>
     <sign-up1-form ></sign-up1-form>

  </div>
</template>
<script>
import SignUp1Form from './Forms/SignUp1Form.vue'
export default {
  name: 'SignUp1',
  components: { 
    SignUp1Form
   
  },
  data: () => ({}),
  mounted () {
  
  },
  methods: {
  
  }
  }
</script>

