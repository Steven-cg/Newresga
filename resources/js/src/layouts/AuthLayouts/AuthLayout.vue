<template>
  <div>
    <Loader />

    <section class="sign-in-page">
      <div class="container bg-white mt-5 p-0">
        <div class="row g-0">
          <!-- Login Form -->
          <div class="col-sm-6 align-self-center">
            <div class="sign-in-from p-4">
              <router-view></router-view>
            </div>
          </div>

          <!-- Carousel -->
          <div class="col-sm-6 text-center text-white d-flex align-items-center justify-content-center" 
               :style="'background: url(' + bgImageURL + ') no-repeat center center; background-size: cover;'">

            <div class="w-100 p-4">
              <a class="sign-in-logo mb-4 d-block" href="#">
                <img :src="logo" class="img-fluid" alt="logo" />
              </a>

              <div id="loginCarousel" class="carousel slide" data-bs-ride="carousel">
                <div class="carousel-inner">
                  <div class="carousel-item active">
                    <img :src="loginImage" class="img-fluid mb-4" alt="slide-1" />
                    <h4 class="mb-1">Bienvenido a tu nuevo ERP ZestERP </h4>
                    <p>Control total de tus operaciones, desde un solo lugar.</p>
                  </div>
                  <div class="carousel-item">
                    <img :src="loginImage" class="img-fluid mb-4" alt="slide-2" />
                    <h4 class="mb-1">Información en tiempo real</h4>
                    <p>Reportes dinámicos, indicadores clave y monitoreo inteligente.</p>
                  </div>
                  <div class="carousel-item">
                    <img :src="loginImage" class="img-fluid mb-4" alt="slide-3" />
                    <h4 class="mb-1">Seguridad y control</h4>
                    <p>Accesos por roles, historial de actividad y respaldo constante.</p>
                  </div>
                </div>

                <!-- Carousel controls -->
                <button class="carousel-control-prev" type="button" data-bs-target="#loginCarousel" data-bs-slide="prev">
                  <span class="carousel-control-prev-icon" aria-hidden="true"></span>
                  <span class="visually-hidden">Previous</span>
                </button>
                <button class="carousel-control-next" type="button" data-bs-target="#loginCarousel" data-bs-slide="next">
                  <span class="carousel-control-next-icon" aria-hidden="true"></span>
                  <span class="visually-hidden">Next</span>
                </button>
              </div>
            </div>

          </div>
        </div>
      </div>
    </section>
  </div>
</template>
<script >
import Loader from '@/components/core/loader/Loader.vue'
import logo from '@/assets/images/logo-white6.png'
import loginImage from '@/assets/images/login/login-2.png'
import bgImage from '@/assets/images/login/login-3.jpg'
import { core } from '@/config/pluginInit'
export default {
  name: 'AuthLayout',
  components: {
    Loader
  },
  mounted () {
    core.index() // si tienes lógica inicial
  },
  data () {
    return {
      logo,
      loginImage,
      bgImageURL: bgImage
    }
  }
}
</script>
