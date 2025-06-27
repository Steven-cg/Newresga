<template>
  <b-card title="Selecciona tu empresa" class="p-3 shadow-sm rounded">
    <b-form-group
      label="Empresa"
      label-for="tenant-select"
      description="Seleccione la empresa con la que desea trabajar."
    >
      <b-form-select
        id="tenant-select"
        v-model="selected"
        :options="tenantOptions"
        :state="selected !== null"
        class="mb-3"
      />
    </b-form-group>

    <b-button
      variant="primary"
      @click="confirmSelection"
      :disabled="!selected"
    >
      Continuar
    </b-button>
  </b-card>
</template>

<script>
import { mapState } from 'vuex';

export default {
  data() {
    return {
      selected: null
    };
  },
  computed: {
    ...mapState('auth', ['tenants']),
    tenantOptions() {
        console.log(this.tenants)
      // Protegemos contra casos en que tenants aún esté undefined
      if (!Array.isArray(this.tenants)) return [];
      return [
        { value: null, text: 'Seleccione una empresa', disabled: true },
        ...this.tenants.map(t => ({
          value: t.id,
          text: t.name
        }))
      ];
    }
  },
  methods: {
   async confirmSelection() {
     
     try {
        await this.$store.dispatch('auth/setActiveTenant', this.selected)
        await this.$store.dispatch('auth/fetchMenuPermissions')
      } catch (e) {
        console.error(e)
      }
      this.$router.push({ name: 'dashboard.home' })
    }
  }
};
</script>