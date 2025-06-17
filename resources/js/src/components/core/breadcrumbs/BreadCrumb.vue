<template>
  <b-row class="align-items-center mb-3 mt-2">
    <!-- Título con icono -->
    <b-col>
      <div class="d-flex align-items-center gap-2">
        <i
          v-if="breadcrumbs.length && breadcrumbs[breadcrumbs.length - 1].icon"
          :class="[breadcrumbs[breadcrumbs.length - 1].icon, 'mr-2', 'text-primary']"
          style="font-size:1.4rem;"
        ></i>
        <h4 class="mb-0">{{ $t(currentPageTitle) }}</h4>
      </div>
      <b-breadcrumb
        v-if="breadcrumbs.length > 1"
        :items="breadcrumbs"
        class="bg-transparent mt-2"
      >
        <template #item="{ item }">
          <span>
            <i v-if="item.icon" :class="[item.icon, 'mr-1', 'text-secondary']"></i>
            {{ item.text }}
          </span>
        </template>
      </b-breadcrumb>
    </b-col>
    <!-- Bookmark -->
    <b-col cols="auto">
      <b-button
        variant="none"
        class="text-warning"
        @click="toggleBookmark"
      >
        <i :class="selectedBookmark ? 'ri-star-fill' : 'ri-star-line'" style="font-size: 24px;"></i>
      </b-button>
    </b-col>
  </b-row>
</template>

<script>
import { mapGetters, mapActions } from 'vuex';

export default {
  name: 'BreadCrumb',
  data() {
    return {
      selectedBookmark: false,
    }
  },
  computed: {
    ...mapGetters({ bookmark: 'Setting/bookmarkState' }),
    breadcrumbs() {
  // "Inicio" SIEMPRE al inicio
  const base = [{
    text: this.$t("sidebar.inicio") || "Inicio",
    icon: "ri-home-4-line",
    to: { path: "/" }
  }];
  // Solo los matched con meta.breadcrumb como string
  const crumbs = this.$route.matched
    .filter(r => typeof r.meta?.breadcrumb === 'string')
    .map((r, idx, arr) => ({
      text: this.$t(r.meta.breadcrumb),
      icon: r.meta.icon,
      to: idx !== arr.length - 1 ? { path: r.path } : null,
    }));
  return base.concat(crumbs);
},
currentPageTitle() {
  // Toma el último con meta.breadcrumb (string)
  const last = this.$route.matched
    .filter(r => typeof r.meta?.breadcrumb === 'string')
    .slice(-1)[0];
  return last && last.meta.breadcrumb ? last.meta.breadcrumb : 'sidebar.inicio';
},
    bookmarkKey() {
      return this.$route.name;
    },
  },
  watch: {
    '$route.name': {
      immediate: true,
      handler() {
        this.selectedBookmark = !!this.bookmark.find(b => b.link?.name === this.bookmarkKey);
      }
    }
  },
  methods: {
    ...mapActions({
      addToBookmarkState: 'Setting/addBookmarkAction',
      removeToBookmarkState: 'Setting/removeBookmarkAction'
    }),
    toggleBookmark() {
      if (this.selectedBookmark) {
        this.removeToBookmarkState({ link: { name: this.bookmarkKey } });
        this.selectedBookmark = false;
      } else {
        this.addToBookmarkState({
          title: this.currentPageTitle,
          link: { name: this.bookmarkKey },
          is_icon_class: false,
          icon: this.breadcrumbs.length ? this.breadcrumbs[this.breadcrumbs.length - 1].icon : '',
        });
        this.selectedBookmark = true;
      }
    },
  }
}
</script>

<style scoped>
.b-breadcrumb {
  background: transparent;
  padding: 0;
  font-size: 0.95rem;
}
</style>