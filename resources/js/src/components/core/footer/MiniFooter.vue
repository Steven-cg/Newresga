<template>
  <footer class="mini-footer">
    <div class="container-fluid">
      <div class="row align-items-center">
        <div class="col-lg-6">
          <ul class="list-inline mb-0">
            <slot name="left"></slot>
          </ul>
        </div>
        <div class="col-lg-6 text-right">
          <slot name="right"></slot>
        </div>
      </div>
    </div>
  </footer>
</template>

<script>
export default {
  name: 'MiniFooter'
}
</script>