<template>
  <component :is="layoutComponent" @menuTypeChange="updateLayout" />
</template>

<script setup>
import { shallowRef } from 'vue'
import VerticleLayout from '@/layouts/VerticleLayout.vue'
import HorizontalLayout from '@/layouts/HorizantalLayout.vue'

const layoutComponent = shallowRef(null)

const layoutType = localStorage.getItem('layoutType') || 'vertical'

if (layoutType === 'horizontal') {
  layoutComponent.value = HorizontalLayout
} else {
  layoutComponent.value = VerticleLayout
}

function updateLayout(type) {
  localStorage.setItem('layoutType', type)
  layoutComponent.value = type === 'horizontal' ? HorizontalLayout : VerticleLayout
}
</script>