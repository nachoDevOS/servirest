<template>
  <div v-if="links && links.length > 3" class="pagination-wrapper">
    <nav class="pagination-nav">
      <template v-for="link in links" :key="link.label">
        <button
          v-if="link.url"
          class="pagination-btn"
          :class="{ 'pagination-btn--active': link.active }"
          @click="navigate(link.url)"
          v-html="link.label"
        />
        <span
          v-else
          class="pagination-btn pagination-btn--disabled"
          v-html="link.label"
        />
      </template>
    </nav>
  </div>
</template>

<script setup>
import { router } from '@inertiajs/vue3'

defineProps({
  links: {
    type: Array,
    default: () => [],
  },
})

function navigate(url) {
  router.visit(url, { preserveScroll: true })
}
</script>

<style scoped>
.pagination-wrapper {
  display: flex;
  justify-content: center;
  margin-top: 1.5rem;
}

.pagination-nav {
  display: flex;
  gap: 0.25rem;
  flex-wrap: wrap;
  align-items: center;
}

.pagination-btn {
  padding: 0.4rem 0.75rem;
  border: 1px solid #d1d5db;
  background: #fff;
  color: #374151;
  border-radius: 6px;
  cursor: pointer;
  font-size: 0.875rem;
  transition: background 0.15s, color 0.15s;
  line-height: 1.4;
}

.pagination-btn:hover:not(.pagination-btn--disabled):not(.pagination-btn--active) {
  background: #f3f4f6;
}

.pagination-btn--active {
  background: #2563eb;
  color: #fff;
  border-color: #2563eb;
  font-weight: 600;
}

.pagination-btn--disabled {
  color: #9ca3af;
  cursor: default;
  background: #f9fafb;
}
</style>
