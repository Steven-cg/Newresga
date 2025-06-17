<template>
  <component :is="layoutComponent" @menuTypeChange="updateLayout" />
</template>


<script setup>
import { ref, watchEffect } from 'vue'
import VerticleLayout from '@/layouts/VerticleLayout.vue'
import HorizantalLayout from '@/layouts/HorizantalLayout.vue'

const layoutType = ref(localStorage.getItem('layoutType') || 'vertical')

const layoutComponent = ref(
  layoutType.value === 'horizontal' ? HorizantalLayout : VerticleLayout
)

function updateLayout(type) {
  localStorage.setItem('layoutType', type)
  layoutType.value = type
  layoutComponent.value = type === 'horizontal' ? HorizantalLayout : VerticleLayout
}
</script>