export default {
  beforeMount(el, binding) {
    let isOpen = false;

    // Función para cerrar el toggle
    const doClose = (e) => {
      if (!isOpen) return;
      isOpen = false;
      el.classList.remove('iq-show');
      document.removeEventListener('click', onClose, false);
    }

    // Función para manejar el cierre cuando se hace click fuera del elemento
    const onClose = (e) => {
      if (e && el.contains(e.target)) return; // No cerrar si el click fue dentro del el
      doClose();
    }

    // Función para abrir el toggle
    const onOpen = (_e) => {
      if (isOpen) return;
      isOpen = true;
      el.classList.add('iq-show');
      document.addEventListener('click', onClose, false);
    }

    // Función para alternar entre abrir y cerrar
    const onToggle = (_e) => {
      isOpen ? onClose() : onOpen();
    }

    const toggle = el.querySelector('.search-toggle');
    const { value } = binding;
    const { click = 'toggle' } = value || {};

    // Almacenamos las funciones en el propio elemento
    el._onToggle = onToggle;
    el._onClose = onClose;

    if (click === 'toggle') {
      if (toggle !== null) {
        toggle.addEventListener('click', onToggle, false);
      }
    } else if (click === 'open') {
      if (toggle !== null) {
        toggle.addEventListener('click', onOpen, false);
      }
    }
  },
  unmounted(el) {
    // Limpiar los event listeners cuando el componente es desmontado
    const toggle = el.querySelector('.search-toggle');
    if (toggle && el._onToggle) {
      toggle.removeEventListener('click', el._onToggle, false);
    }
    if (el._onClose) {
      document.removeEventListener('click', el._onClose, false);
    }

    // Limpiar las funciones almacenadas
    delete el._onToggle;
    delete el._onClose;
  }
}