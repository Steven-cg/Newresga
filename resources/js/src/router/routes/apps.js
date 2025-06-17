import SocialApp from '@/views/Apps/Social/SocialApp.vue'

export default function (prop) {
  return [
    {
      path: 'social',
      name: `${prop}.list`,  // El nombre dinámico de la ruta usando `prop`
      meta: {
        auth: true,  // Define si requiere autenticación o no
        name: 'Social App',  // Nombre de la vista
      },
      component: SocialApp,  // El componente a renderizar
    }
  ];
}
